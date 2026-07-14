<?php

namespace App\Http\Controllers\Backend;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Compliance;
use App\Models\CompliancesDoc;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Storage;

class ComplianceController extends Controller
{
    public function business_registration(Request $request)
    {
        $business_registration = Compliance::with('compliancefiles')->where('key', 'business_registration')->first();
        return view('backend.compliance.business-registration', compact('business_registration'));
    }
    
    public function storeBusinessRegistration(Request $request)
    {
        $request->validate([
            'business_registration' => 'nullable|string',
            'documents' => 'nullable|array',
            'documents.*.title' => 'nullable|string',
            'documents.*.file' => 'nullable|mimes:pdf,jpg,jpeg,png,webp|max:10240',
        ]);

        $compliance = Compliance::updateOrCreate(
            ['key' => 'business_registration'],
            ['value' => $request->business_registration]
        );

        if ($request->has('documents')) {
            foreach ($request->documents as $document) {
                if (!empty($document['file']) && !empty($document['title'])) {
                    $filename = Helpers::upload_file(dir: 'backend/compliances/', file: $document['file']);

                    CompliancesDoc::create([
                        'compliance_id' => $compliance->id,
                        'title' => $document['title'],
                        'filename' => $filename,
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Business Registration Details updated successfully!');
    }
    
    public function medical_certifications(Request $request)
    {
        $medical_certifications = Compliance::with('compliancefiles')->where('key', 'medical_certifications')->first();
        return view('backend.compliance.medical-certifications', compact('medical_certifications'));
    }
    
    public function storeMedicalCertifications(Request $request)
    {
        $request->validate([
            'medical_certifications' => 'nullable|string',
            'certifications' => 'nullable|array',
            'certifications.*.title' => 'nullable|string',
            'certifications.*.file' => 'nullable|mimes:pdf,jpg,jpeg,png,webp|max:10240',
        ]);

        $compliance = Compliance::updateOrCreate(
            ['key' => 'medical_certifications'],
            ['value' => $request->medical_certifications]
        );

        if ($request->has('certifications')) {
            foreach ($request->certifications as $certification) {
                if (!empty($certification['file']) && !empty($certification['title'])) {
                    $filename = Helpers::upload_file(dir: 'backend/compliances/', file: $certification['file']);

                    CompliancesDoc::create([
                        'compliance_id' => $compliance->id,
                        'title' => $certification['title'],
                        'filename' => $filename,
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Medical Certifications updated successfully!');
    }
    
    public function deleteComplianceDoc($id)
    {
        $compliance = CompliancesDoc::findOrFail($id);
        Helpers::check_and_delete_file(
                    dir: 'backend/compliances/',
                    old_file: $compliance->filename
                );
        $compliance->delete();

        return back()->with('success', 'Doc deleted successfully.');
    }
    
    public function return_refund_policy(Request $request)
    {
        $return_refund_policy = Compliance::where('key', 'return_refund_policy')->first();
        return view('backend.compliance.return-refund-policy', compact('return_refund_policy'));
    }
    
    public function storeReturnRefundPolicy(Request $request)
    {
        $request->validate([
            'return_refund_policy' => 'required|string'
        ]);

        Compliance::updateOrCreate(
            ['key' => 'return_refund_policy'],
            ['value' => $request->return_refund_policy]
        );

        return redirect()->back()->with('success', 'Return Refund Policy updated successfully!');
    }
    
    public function privacy_policy(Request $request)
    {
        $privacy_policy = Compliance::where('key', 'privacy_policy')->first();
        return view('backend.compliance.privacy-policy', compact('privacy_policy'));
    }
    
    public function storePrivacyPolicy(Request $request)
    {
        $request->validate([
            'privacy_policy' => 'required|string'
        ]);

        Compliance::updateOrCreate(
            ['key' => 'privacy_policy'],
            ['value' => $request->privacy_policy]
        );

        return redirect()->back()->with('success', 'Privacy Policy updated successfully!');
    }
    
    public function about_company(Request $request)
    {
        $about_company = Compliance::where('key', 'about_company')->first();
        return view('backend.compliance.about-company', compact('about_company'));
    }
    
    public function storeAboutCompany(Request $request)
    {
        $request->validate([
            'about_company' => 'required|string'
        ]);

        Compliance::updateOrCreate(
            ['key' => 'about_company'],
            ['value' => $request->about_company]
        );

        return redirect()->back()->with('success', 'Company Information updated successfully!');
    }
 
    public function about_us_page(Request $request)
    {
        $about = Compliance::whereIn('key', [
            'introduction_video',
            'about_us_title',
            'youtube_video',
            'about_us',
            'story_title',
            'stories'
        ])->get()->keyBy('key');

        $introVideoUrl = $about['introduction_video']
            ? Helpers::get_full_url('backend/about', $about['introduction_video']->value, 'public')
            : null;

        // decode stories JSON
        $stories = [];
        if (isset($about['stories'])) {
            $stories = json_decode($about['stories']->value, true);
            foreach ($stories as $k => $story) {
                if (!empty($story['image'])) {
                    $stories[$k]['image_url'] = Helpers::get_full_url('backend/about', $story['image'], 'public');
                }
            }
        }

        return view('backend.compliance.about-us', compact('about', 'introVideoUrl', 'stories'));
    }

    public function storeAboutUsPage(Request $request)
    {
        $request->validate([
            'about_us_page' => 'required|string',
        ]);

        // about us page text
        Compliance::updateOrCreate(
            ['key' => 'about_us'],
            ['value' => $request->about_us_page]
        );

        // intro video
        Compliance::updateOrCreate(
            ['key' => 'introduction_video'],
            ['value' => Helpers::update_file(
                dir: 'backend/about/',
                old_file: $request->old_introduction_video,
                file: $request->introduction_video
            )]
        );

        // title
        Compliance::updateOrCreate(
            ['key' => 'about_us_title'],
            ['value' => $request->about_us_title]
        );

        // youtube link
        Compliance::updateOrCreate(
            ['key' => 'youtube_video'],
            ['value' => $request->youtube_video]
        );

        // story title (section heading)
        Compliance::updateOrCreate(
            ['key' => 'story_title'],
            ['value' => $request->story_title]
        );

        // multiple stories save
        $storiesData = [];
        if ($request->has('stories')) {
            foreach ($request->stories as $story) {
                $storiesData[] = [
                    'image' => isset($story['image'])
                        ? Helpers::update_file(
                            dir: 'backend/about/',
                            old_file: $story['old_image'] ?? null,
                            file: $story['image']
                        )
                        : ($story['old_image'] ?? null),
                    'name' => $story['name'] ?? null,
                    'designation' => $story['designation'] ?? null,
                    'description' => $story['description'] ?? null,
                ];
            }
        }

        Compliance::updateOrCreate(
            ['key' => 'stories'],
            ['value' => json_encode($storiesData)]
        );

        return redirect()->back()->with('success', 'About Us Page updated successfully!');
    }
    
   public function deleteStory(Request $request, $index)
{
    $compliance = Compliance::where('key', 'stories')->first();
    if (!$compliance) {
        return response()->json(['success' => false, 'message' => 'Stories not found'], 404);
    }

    $stories = json_decode($compliance->value, true) ?: [];
    if (!isset($stories[$index])) {
        return response()->json(['success' => false, 'message' => 'Story not found'], 404);
    }

    // Delete image if exists
    if (!empty($stories[$index]['image'])) {
        $path = 'backend/about/' . ltrim($stories[$index]['image'], '/');
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    // Remove story and reindex
    unset($stories[$index]);
    $stories = array_values($stories);

    $compliance->value = json_encode($stories);
    $compliance->save();

    return response()->json(['success' => true]);
}



    public function terms_conditions(Request $request)
    {
        $terms_conditions = Compliance::where('key', 'terms_conditions')->first();
        return view('backend.compliance.terms-conditions', compact('terms_conditions'));
    }
    
    public function storeTermsConditions(Request $request)
    {
        $request->validate([
            'terms_conditions' => 'required|string'
        ]);

        Compliance::updateOrCreate(
            ['key' => 'terms_conditions'],
            ['value' => $request->terms_conditions]
        );

        return redirect()->back()->with('success', 'Terms & Conditions updated successfully!');
    }

}
