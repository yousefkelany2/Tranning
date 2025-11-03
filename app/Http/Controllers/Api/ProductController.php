<?php

namespace App\Http\Controllers\Api;


use App\Models\Product;
use Illuminate\Http\Request;
use App\Mail\ProductAddedMail;
use App\Jobs\AddProductColorJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductActive;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ProductActiveRequest;
use App\Http\Requests\ProductDefaultRequest;
use App\Http\Resources\ProductActiveResource;
use App\Http\Resources\ProductDefaultResource;


class ProductController extends Controller
{
    protected $guard;

    public function __construct()
    {
        $this->guard = 'api';
    }

    public function index()
    {

        $Product = Product::all();
        return response()->json([

            "All Products" => ProductResource::collection($Product)
        ], 202);
    }






    public function show($id)
    {
        $Product = Product::with('colors')->find($id);
        if (!$Product) {
            return response()->json([
                'message' => 'Product Not Found',

            ], 404);
        }


        return response()->json([
            "Message" => "Product retrieved successfully",
            "Product" => new ProductResource($Product)
        ], 200);
    }




 public function store(ProductRequest $request)
{
    $user = auth($this->guard)->user();

    try {
        DB::beginTransaction();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('Products', 'public');
        }

        $Product = Product::create([
            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
            'active' => $request->active,
            'isdefault' => $request->isdefault,
            'image' => $imagePath,
        ]);

        if ($request->isdefault) {
            Product::where('id', '!=', $Product->id)
                ->update(['isdefault' => false]);
        }


        if ($request->has('colors') && is_array($request->colors)) {

            $batch = Bus::batch([
                new AddProductColorJob($Product->id, $request->colors)
            ])
            ->then(function ($batch) use ($Product) {
                Log::info("Batch {$batch->id} for product {$Product->id} completed successfully.");
            })
            ->catch(function ($batch, $e) use ($Product) {
                Log::error("Batch {$batch->id} for product {$Product->id} failed: " . $e->getMessage());
            })
            ->finally(function ($batch) use ($Product) {
                Log::info("Batch {$batch->id} for product {$Product->id} finished .");
            })
            ->dispatch();


            $Product->update(['batch_id' => $batch->id]);
        }

        DB::commit();

        return response()->json([
            'Message' => 'Product stored successfully',
            'Product' => new ProductResource($Product),
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();

        Log::error('Error while storing product: ' . $e->getMessage());

        return response()->json([
            'Message' => 'Something went wrong',
            'Error' => $e->getMessage(),
        ], 500);
    }
}






    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'Message' => 'Product Not Found',

            ], 404);
        }

        $data = $request->except('image');


        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('Products', 'public');
        }


        if ($request->boolean('isdefault')) {
            Product::where('id', '!=', $product->id)->update(['isdefault' => false]);
        }

        $product->update($data);

        return response()->json([

            'Message' => 'Product Updated successfully',
            'Product' =>  new ProductResource($product)
        ], 202);
    }




    public function softDelete($id)
    {
        $Product = Product::find($id);
        if (!$Product) {
            return response()->json([
                'Message' => 'Product Not Found',

            ], 404);
        }

        if ($Product->image && Storage::disk('public')->exists($Product->image)) {
            Storage::disk('public')->delete($Product->image);
        }


        $Product->delete();


        return response()->json([
            'Message' => 'Product its  deleted',

        ], 202);
    }


    public function hardDelete($id)
    {
        $product = Product::withTrashed()->find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }


        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->forceDelete();
        return response()->json(['message' => 'Product permanently deleted'], 200);
    }


    public function getAllProducts()
    {
        $products = Product::withTrashed()->get();
        return response()->json($products);
    }




    public function updateActive(ProductActiveRequest $request, $id)
    {
        $Product = Product::find($id);
        if (!$Product) {
            return response()->json([
                'Message' => 'Product Not Found',

            ], 404);
        }



        $Product->update(['active' => $request->active]);

        return response()->json([
            'Message' => 'Product active status updated successfully',
            'Product' => new ProductActiveResource($Product)
        ]);
    }

    public function updateDefault(ProductDefaultRequest $request, $id)
    {
        $Product = Product::find($id);
        if (!$Product) {
            return response()->json([
                'Message' => 'Product Not Found',

            ], 404);
        }

        if ($request->boolean('isdefault')) {
            Product::where('id', '!=', $Product->id)->update(['isdefault' => false]);
        }
        $Product->update(['isdefault' => $request->isdefault]);

        return response()->json([
            'Message' => 'Product active status updated successfully',
            'Product' => new ProductDefaultResource($Product)
        ]);
    }
}
