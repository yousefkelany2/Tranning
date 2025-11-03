<?php

namespace App\Observers;

use App\Models\Product;
use App\Mail\ProductAddedMail;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Product $product): void
    {
        $user = auth()->user();

        if (!$user) {
            Log::warning('No authenticated user found when product was created.');
            return;
        }

        if (!empty($user->email) && filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            Mail::to($user->email)
                ->locale(App::getLocale())
                ->queue(new ProductAddedMail($product, $user->name));

            Log::info("Product email queued for user: {$user->name}");
        } else {
            Log::warning("Invalid or missing email for user: {$user->name}");
        }

    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(Product $product): void
    {
        //
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(Product $product): void
    {
        //
    }
}
