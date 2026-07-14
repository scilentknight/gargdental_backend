<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Reviews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
     public function addReview(Request $request)
{
    $validator = Validator::make($request->all(), [
        'rating' => 'required|integer|min:1|max:5',
        'review_detail' => 'required|string',
        'product_code' => 'required|string',
        'order_id' => [
            'required',
            'integer',
            Rule::exists('orders', 'order_id')->where(function ($query) {
                $query->where('order_status', 'delivered');
            }),
        ],
        'image_path' => 'nullable', // base64 image(s)
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation errors',
            'errors' => $validator->errors()
        ], 422);
    }

    $customer = Auth::user();

    try {
        $review = new Reviews();
        $review->customer_id = $customer->id;
        $review->product_code = $request->product_code;
        $review->order_id = $request->order_id;
        $review->name = $customer->full_name;
        $review->email = $customer->email;
        $review->review_detail = $request->review_detail;
        $review->rating = $request->rating;

        // ✅ Handle multiple base64 images
        if ($request->has('image_path') && !empty($request->image_path)) {
            $folder = 'reviews/' . $request->product_code;
            $savedImages = [];

            // log the input data
            Log::info('Incoming image_path:', ['data' => $request->image_path]);

            // अगर एक ही image भेजा गया हो तो उसे array में बदल दो
            $images = is_array($request->image_path) ? $request->image_path : [$request->image_path];
            Log::info('Processed images array:', ['images' => $images]);
            foreach ($images as $imageData) {
                // अगर base64 में prefix है तो हटाएँ
                if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                    $imageData = substr($imageData, strpos($imageData, ',') + 1);
                    Log::info('Stripped image data:', ['data' => $imageData]);
                    $extension = strtolower($type[1]); // png, jpg, jpeg, gif
                } else {
                    $extension = 'png'; // fallback
                }

                $image = base64_decode($imageData);
                Log::info('Decoded image data length:', ['length' => strlen($image)]);

                if ($image === false) {
                    throw new \Exception('Base64 decode failed');
                }

                $imageName = uniqid() . '.' . $extension;
                $path = storage_path("app/public/{$folder}");

                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }

                file_put_contents($path . '/' . $imageName, $image);

                // save relative path
                $savedImages[] = $folder . '/' . $imageName;
                Log::info('Saved image:', ['path' => $folder . '/' . $imageName]);  
            }

            // log saved images
            Log::info('Saved Images Paths:', ['paths' => $savedImages]);

            // multiple images JSON में save करें
            $review->image_path = json_encode($savedImages);
        }

        $review->save();

        // mark order item as reviewed
        DB::table('order_items')
            ->where('order_id', $request->order_id)
            ->where('product_code', $request->product_code)
            ->update(['reviewed' => 1]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your review!',
            'data' => $review
        ], 201);

    } catch (\Exception $e) {
        Log::error('Review Insert Error', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Failed to give review.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

    public function get_my_reviews()
    {
        $customer = Auth::user();
        $customerId = $customer->id;

        try {
            $reviews = Reviews::with('product')->where('customer_id', $customerId)->get();

            return response()->json(['success' => true, 'message' => 'Reviews fetched successfully.', 'reviews' => $reviews], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching reviews', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get reviews',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}