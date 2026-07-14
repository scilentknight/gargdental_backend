<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Promotion;
use App\CentralLogics\Helpers;
use Illuminate\Support\Facades\Validator;

class PromotionController extends Controller
{
    /* =========================
        PROMOTION LIST
    ========================== */
    public function promotion_data()
    {
        $products = Product::all();
        $promotionData = Promotion::get();

        if (!$promotionData) {
            $promotionData = new Promotion();
        }

        return view('backend.website.promotion', compact('promotionData', 'products'));
    }

    /* =========================
        ADD PROMOTION
    ========================== */
    public function promotion_add(Request $request)
    {
        $request->validate([
            'product_code'      => 'required',
            'file_path'         => 'nullable|file|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'mobile_file_path'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $promotion = new Promotion();
        $promotion->product_code = $request->product_code;
        $promotion->status = 1;

        if ($request->hasFile('file_path')) {
            $promotion->file_path = Helpers::upload_file(
                dir: 'backend/promotion_files/',
                file: $request->file('file_path')
            );
        }

        if ($request->hasFile('mobile_file_path')) {
            $promotion->mobile_file_path = Helpers::upload_file(
                dir: 'backend/promotion_files/',
                file: $request->file('mobile_file_path')
            );
        }

        $promotion->save();

        return redirect()
            ->route('backend.website.promotion')
            ->with('success', 'Promotion image added successfully!');
    }

    /* =========================
        VIEW PROMOTION
    ========================== */
    public function promotion_view(Request $request)
    {
        $promotion = Promotion::findOrFail($request->id);
        return view('backend.website.promotion.view', compact('promotion'));
    }

    /* =========================
        EDIT PROMOTION
    ========================== */
    public function promotion_edit($id)
    {
        $products = Product::all();
        $promotion = Promotion::findOrFail($id);

        return view('backend.website.promotion.edit', compact('promotion', 'products'));
    }

    /* =========================
        UPDATE PROMOTION
    ========================== */
    public function promotion_update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'product_code'     => 'required',
            'file_path'        => 'nullable|file|mimes:jpeg,png,jpg,gif,webp',
            'mobile_file_path' => 'nullable|image|mimes:png,jpg,jpeg',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $promotion = Promotion::findOrFail($id);
        $promotion->product_code = $request->product_code;

        if ($request->hasFile('file_path')) {
            $promotion->file_path = Helpers::update_file(
                dir: 'backend/promotion_files/',
                old_file: $promotion->file_path,
                file: $request->file('file_path')
            );
        }

        if ($request->hasFile('mobile_file_path')) {
            $promotion->mobile_file_path = Helpers::update_file(
                dir: 'backend/promotion_files/',
                old_file: $promotion->mobile_file_path,
                file: $request->file('mobile_file_path')
            );
        }

        $promotion->save();

        return redirect()
            ->route('backend.website.promotion')
            ->with('success', 'Promotion updated successfully.');
    }

    /* =========================
        UPDATE STATUS
    ========================== */
    public function promotion_status(Request $request)
    {
        $promotion = Promotion::findOrFail($request->id);
        $promotion->status = $request->status;
        $promotion->save();

        return back()->with('success', 'Promotion status updated.');
    }

    /* =========================
        UPDATE OFFER
    ========================== */
    public function promotion_offer(Request $request)
    {
        $promotion = Promotion::findOrFail($request->id);
        $promotion->is_offer = $request->is_offer;
        $promotion->save();

        return back()->with('success', 'Promotion offer updated.');
    }

    /* =========================
        DELETE PROMOTION
    ========================== */
    public function promotion_delete($id)
    {
        $promotion = Promotion::findOrFail($id);

        Helpers::check_and_delete_file(
            dir: 'backend/promotion_files/',
            old_file: $promotion->file_path
        );

        Helpers::check_and_delete_file(
            dir: 'backend/promotion_files/',
            old_file: $promotion->mobile_file_path
        );

        $promotion->storage()->delete();
        $promotion->delete();

        return back()->with('success', 'Promotion deleted successfully.');
    }
}
