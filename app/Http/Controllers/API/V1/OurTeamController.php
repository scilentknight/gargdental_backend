<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\OurTeam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OurTeamController extends Controller
{
    /**
     * Get all team members
     */
    public function get_teams()
    {
        try {
            $teams = OurTeam::all();

            return response()->json([
                'success' => true,
                'message' => 'Team members fetched successfully.',
                'teams' => $teams
            ], 200);

        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching team members', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get team members',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get only active team members
     */
    public function get_active_teams()
    {
        try {
            $teams = OurTeam::where('status', 1)->get();

            return response()->json([
                'success' => true,
                'message' => 'Active team members fetched successfully.',
                'teams' => $teams
            ], 200);

        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching active team members', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get active team members',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
