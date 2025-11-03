<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Resources\UserRoleResource;
use App\Http\Resources\AllUserRoleResource;




class UserController extends Controller
{
    protected $guard;

    public function __construct()
    {
        $this->guard = 'api';
    }


    public function register(UserRequest $request)
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
            ]);

            if (User::count() === 1) {
                $user->assignRole('admin');
            } else {
                $user->assignRole('user');
            }

            $token = auth($this->guard)->login($user);

            return $this->respondWithToken($token);
        } catch (\Exception $e) {
            return response()->json([
                'Message' => 'Registration failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function login()
    {
        try {
            $credentials = request(['email', 'password']);

            if (! $token =  auth($this->guard)->attempt($credentials)) {
                return response()->json(['message' => 'Invalid email or password.'], 401);
            }

            return $this->respondWithToken($token);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Login failed.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function me()
    {
        return response()->json([
            'User' =>  new UserResource(auth($this->guard)->user()),
        ]);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */

    public function updateProfile(Request $request)
    {
        $user = auth($this->guard)->user();

        if (!$user) {
            return response()->json([
                'message' => 'Your session has expired. Please log in again.',
            ], 401);
        }

        $data = $request->only(['name', 'email', 'password']);

        if ($request->filled('password')) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return response()->json([
            'message' => 'Profile updated successfully.',
            'data' =>  new UserResource(auth($this->guard)->user()),
        ]);
    }


    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth($this->guard)->logout();
        return response()->json(['message' => 'Successfully logged out']);
    }



    public function changeRole(Request $request)
    {
        try {
            $user = auth($this->guard)->user();

            if (!$user->hasRole('admin')) {
                return response()->json([
                    'message' => 'Only admins can change roles.'
                ], 403);
            }

            if ($user->hasRole('admin') && $request->role === 'user') {
                $adminCount = User::role('admin')->count();
                if ($adminCount <= 1) {
                    return response()->json([
                        'message' => 'Cannot change role. At least one admin must remain.'
                    ], 400);
                }
            }

            $user->syncRoles($request->role);

            return response()->json([
                'message' => 'Role updated successfully.',
                'role' => new UserRoleResource($user)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update role.',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    public function getUsersWithRoles()
    {
        $currentUser = auth($this->guard)->user();

        if (!$currentUser->hasRole('admin')) {
            return response()->json([
                'message' => 'Only admins can view users.'
            ], 403);
        }

        $users = User::with('roles')->get();


        return  response()->json([
            'Message' => 'User Retrieved Successfully',
            'Users' =>   AllUserRoleResource::collection($users)

        ], 202);
    }








    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        $newToken = auth($this->guard)->refresh();
        auth($this->guard)->setToken($newToken);

        return $this->respondWithToken($newToken);
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'Access Token' => $token,
            'Token Type' => 'bearer',
            'Expires In' => auth($this->guard)->factory()->getTTL() * 60,
            'User' => new UserResource(auth($this->guard)->user()),

        ]);
    }
}
