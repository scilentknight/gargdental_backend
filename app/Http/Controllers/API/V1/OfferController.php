<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Support\Facades\Log;

class OfferController extends Controller
{
    /**
     * Fetch all active offers
     */
    public function get_offers()
    {
        try {
            $offers = Offer::where('is_active', 1)->get();

            return response()->json([
                'success' => true,
                'message' => 'Offers fetched successfully.',
                'offers'  => $offers
            ], 200);

        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching offers', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch offers',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

}
