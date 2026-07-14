<?php

namespace App\Http\Controllers\API\V1;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Models\ClinicSetupRequest;
use App\Models\Compliance;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClinicController extends Controller
{
    /**
     * Fetch clinic setup details
     */
    public function get_clinic_setup()
    {
        try {
            $clinic = Compliance::whereIn('key', [
                'clinic_cover_image',
                'clinic_video_title',
                'clinic_video_link',
                'clinic_video_description'
            ])->get()->keyBy('key');

            // Add full URL for clinic cover image if exists
            if (isset($clinic['clinic_cover_image']) && $clinic['clinic_cover_image']->value) {
                $clinic['clinic_cover_image']->value = Helpers::get_full_url('backend/clinic', $clinic['clinic_cover_image']->value, 'public');
            }

            return response()->json([
                'success' => true,
                'message' => 'Clinic setup fetched successfully.',
                'clinic' => $clinic
            ], 200);

        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching clinic setup', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get clinic setup',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fetch About page details
     */
    public function getAboutPageDetails()
    {
        try {
            $keys = [
                'introduction_video', 'about_us_title', 'youtube_video', 'about_us',
                'story_title',
                'story_1_image', 'story_1_name', 'story_1_designation', 'story_1_description',
                'story_2_image', 'story_2_name', 'story_2_designation', 'story_2_description',
                'stories'
            ];

            $about = Compliance::whereIn('key', $keys)->get()->keyBy('key');

            // Build URLs for images and video
            $introVideoUrl = isset($about['introduction_video']) && $about['introduction_video']->value
                ? Helpers::get_full_url('backend/about', $about['introduction_video']->value, 'public')
                : null;

            // Decode stories JSON and add full URLs
            $stories = [];
            if (isset($about['stories']) && $about['stories']->value) {
                $decoded = json_decode($about['stories']->value, true);
                if (is_array($decoded)) {
                    $stories = array_map(function ($story) {
                        return [
                            'image'       => isset($story['image']) ? Helpers::get_full_url('backend/about', $story['image'], 'public') : null,
                            'name'        => $story['name'] ?? null,
                            'designation' => $story['designation'] ?? null,
                            'description' => $story['description'] ?? null,
                        ];
                    }, $decoded);
                }
            }

            $responseData = [
                'introduction_video_url' => $introVideoUrl,
                'about_us_title'         => $about['about_us_title']->value ?? null,
                'youtube_video'          => $about['youtube_video']->value ?? null,
                'about_us'               => $about['about_us']->value ?? null,
                'story_title'            => $about['story_title']->value ?? null,
                'stories'                => $stories

            ];

            return response()->json([
                'success' => true,
                'message' => 'About page details fetched successfully.',
                'data'    => $responseData
            ], 200);

        } catch (\Exception $e) {
            Log::error('Exception while fetching about page details', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get about page details.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store clinic setup request
     */
    public function clinic_setup_store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'phone'     => 'required|string|max:20'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors'  => Helpers::error_processor($validator)
            ], 422);
        }

        try {
            $clinic = new ClinicSetupRequest();
            $clinic->full_name = $request->full_name;
            $clinic->email     = $request->email;
            $clinic->phone     = $request->phone;
            $clinic->city      = $request->city;
            $clinic->budget    = $request->budget;
            $clinic->remarks   = $request->remarks;

            $clinic->save();

            return response()->json([
                'success' => true,
                'message' => 'Thank you for requesting clinic setup. We will contact you soon.'
            ], 201);

        } catch (\Exception $e) {
            Log::error('Exception occurred while requesting clinic setup', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to request clinic setup.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
