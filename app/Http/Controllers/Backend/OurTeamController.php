<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\OurTeam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class OurTeamController extends Controller
{
    // Index
   public function index(Request $request)
{
    if ($request->ajax()) {
        $query = OurTeam::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return DataTables::eloquent($query)
            ->addIndexColumn()
            ->addColumn('team_image', function ($row) {
                return view('backend.compliance.our-team.partials.image', compact('row'))->render();
            })
            ->addColumn('status', function ($row) {
                $status = route('backend.compliance.our-team.status', [$row->id, $row->status ? 0 : 1]);
                return view('backend.compliance.our-team.partials.status', compact('row', 'status'))->render();
            })
            ->addColumn('action', function ($row) {
                $edit = route('backend.compliance.our-team.edit', $row->id);
                $delete = route('backend.compliance.our-team.destroy', $row->id);
                return view('backend.compliance.our-team.partials.actions', compact('row', 'edit', 'delete'))->render();
            })
            ->rawColumns(['team_image', 'status', 'action'])
            ->make(true);
    }

    return view('backend.compliance.our-team.index');
}

public function status(Request $request)
{
    $team = OurTeam::findOrFail($request->id);
    $team->status = $request->status;
    $team->save();

    return back()->with('success', 'Our Team status updated.');
}



    // Create form
    public function create()
    {
        return view('backend.compliance.our-team.create');
    }

    // Store
    public function store(Request $request)
    {
        $request->validate([
            'team_name' => 'required|string|max:255',
            'team_role' => 'required|string|max:255',
            'team_image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'team_linkedin' => 'nullable|url',
            'team_email' => 'nullable|email',
            'status' => 'required|boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('team_image')) {
            $data['team_image'] = $request->file('team_image')->store('backend/our-team', 'public');
        }

        OurTeam::create($data);

        return redirect()->route('backend.compliance.our-team.index')->with('success', 'Team member added successfully.');
    }

    // Edit form
    public function edit(OurTeam $ourTeam)
    {
        return view('backend.compliance.our-team.edit', compact('ourTeam'));
    }

    // Update
    public function update(Request $request, OurTeam $ourTeam)
    {
        $request->validate([
            'team_name' => 'required|string|max:255',
            'team_role' => 'required|string|max:255',
            'team_image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'team_linkedin' => 'nullable|url',
            'team_email' => 'nullable|email',
            'status' => 'required|boolean',
        ]);

        $data = $request->all();

        if ($request->hasFile('team_image')) {
            if ($ourTeam->team_image) {
                Storage::disk('public')->delete($ourTeam->team_image);
            }
            $data['team_image'] = $request->file('team_image')->store('backend/our-team', 'public');
        }

        $ourTeam->update($data);

        return redirect()->route('backend.compliance.our-team.index')->with('success', 'Team member updated successfully.');
    }

    // Delete
    public function destroy(OurTeam $ourTeam)
    {
        if ($ourTeam->team_image) {
            Storage::disk('public')->delete($ourTeam->team_image);
        }

        $ourTeam->delete();

        return redirect()->route('backend.compliance.our-team.index')->with('success', 'Team member deleted successfully.');
    }


}
