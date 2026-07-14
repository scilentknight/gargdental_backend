<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Auth\CustomUserProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Observers\OrderObserver;
use App\Observers\ActivityObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
public function boot(): void
{
    // List of all models identified from your file manager screenshots
    $models = [
        \App\Models\AddressZone::class,
        \App\Models\Admin::class,
        \App\Models\AdminRole::class,
        \App\Models\Brand::class,
        \App\Models\Carousel::class,
        \App\Models\Cart::class,
        \App\Models\CartItem::class,
        \App\Models\Category::class,
        \App\Models\ClinicSetupRequest::class,
        \App\Models\Compliance::class,
        \App\Models\CompliancesDoc::class,
        \App\Models\ConnectIPSTransaction::class,
        \App\Models\Contact::class,
        \App\Models\Coupon::class,
        \App\Models\CustomerAddressBook::class,
        \App\Models\DeliveryInformation::class,
        \App\Models\Grievance::class,
        \App\Models\Inquiry::class,
        \App\Models\Newsletter::class,
        \App\Models\Order::class,
        \App\Models\OrderCancelReasons::class,
        \App\Models\OrderDelivered::class,
        \App\Models\OrderItem::class,
        \App\Models\OrderItemCancel::class,
        \App\Models\OrderPayment::class,
        \App\Models\OrderReturn::class,
        \App\Models\OrderShipped::class,
        \App\Models\OurTeam::class,
        \App\Models\PosterCard::class,
        \App\Models\Product::class,
        \App\Models\ProductImages::class,
        \App\Models\ProductTemplate::class,
        \App\Models\ProductVariation::class,
        \App\Models\Province::class,
        \App\Models\RecommendedProduct::class,
        \App\Models\Reviews::class,
        \App\Models\SetAPI::class,
        \App\Models\Shipping::class,
        \App\Models\ShippingCarrier::class,
        \App\Models\Storage::class,
        \App\Models\SystemSetting::class,
        \App\Models\User::class,
        \App\Models\WebsiteData::class,
        \App\Models\Wishlist::class,
    ];

    foreach ($models as $model) {
        if (class_exists($model)) {
            $model::observe(\App\Observers\ActivityObserver::class);
        }
    }
}
}
