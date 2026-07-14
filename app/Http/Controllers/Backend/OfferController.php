<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;
use App\CentralLogics\Helpers;

class OfferController extends Controller
{
    /**
     * Edit the single offer
     */
    public function edit()
    {
        // Fetch the first (and only) offer
        $offer = Offer::first();

        // If no offer exists, create a default one
        if (!$offer) {
            $offer = Offer::create([
                'title'       => 'Default Offer',
                'offer_image' => null,
                'start_date'  => null,
                'end_date'    => null,
                'is_active'   => 1,
            ]);
        }

        return view('backend.offer.edit', compact('offer'));
    }

    /**
     * Update the offer
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|string|max:150',
            'offer_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date',
            'is_active'   => 'nullable|boolean',
        ]);

        $offer = Offer::findOrFail($id);

        $offer->title      = $request->title;
        $offer->start_date = $request->start_date;
        $offer->end_date   = $request->end_date;

        if ($request->hasFile('offer_image')) {
            $offer->offer_image = Helpers::update_file(
                dir: 'backend/offer_images/',
                old_file: $offer->offer_image,
                file: $request->file('offer_image')
            );
        }

        if ($request->has('is_active')) {
            $offer->is_active = $request->is_active;
        }

        $offer->save();

        return redirect()->route('backend.offer.edit')
            ->with('success', 'Offer updated successfully.');
    }

    /**
     * Toggle offer status
     */
    public function status(Request $request)
    {
        $offer = Offer::findOrFail($request->id);
        $offer->is_active = $request->is_active;
        $offer->save();

        return back()->with('success', 'Offer status updated.');
    }
}
