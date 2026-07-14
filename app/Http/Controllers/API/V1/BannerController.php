<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use App\Models\PosterCard;
use App\Models\Promotion;
use Illuminate\Support\Facades\Log;

class BannerController extends Controller
{
    public function get_banners()
    {
        $banners = Carousel::active()->with('product')->get();
        
        try {
            return response()->json(['success' => true, 'message' => 'Banners fetched successfully.', 'banners' => $banners], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching banners', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get banners',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    public function get_mobile_banners()
{
    try {
        $banners = Carousel::active()
            ->whereNotNull('mobile_file_path')
            ->with('product')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Mobile banners fetched successfully.',
            'banners' => $banners
        ], 200);

    } catch (\Exception $e) {
        Log::error('Exception occurred while fetching banners', ['error' => $e->getMessage()]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to get banners',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function get_promotions()
{
    try {
        // Get all active promotions with related product
        $promotions = Promotion::where('status', 1)->with('product')->get();

        return response()->json([
            'success' => true,
            'message' => 'Promotions fetched successfully.',
            'promotions' => $promotions
        ], 200);

    } catch (\Exception $e) {
        Log::error('Exception occurred while fetching promotions', ['error' => $e->getMessage()]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to get promotions',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function get_mobile_promotions()
{
    try {
        // Get active promotions with mobile image
        $promotions = Promotion::where('status', 1)
            ->whereNotNull('mobile_file_path')
            ->with('product')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Mobile promotions fetched successfully.',
            'promotions' => $promotions
        ], 200);

    } catch (\Exception $e) {
        Log::error('Exception occurred while fetching mobile promotions', ['error' => $e->getMessage()]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to get mobile promotions',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function get_cards()
    {
        $poster_cards = PosterCard::get();
        
        try {
            return response()->json(['success' => true, 'message' => 'Poster Cards fetched successfully.', 'poster_cards' => $poster_cards], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching poster_cards', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get poster_cards',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}