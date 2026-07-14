<?php
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\QueueController;
use App\Http\Controllers\Backend\InquiryController;
use App\Http\Controllers\Backend\GrievanceController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\ClinicController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\WebsiteController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CarrierController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\CouponController;
use App\Http\Controllers\Backend\ComplianceController;
use App\Http\Controllers\Backend\CustomerController;
use App\Http\Controllers\Backend\LoadProductsAPIController;
use App\Http\Controllers\Backend\OrderController;
use App\Http\Controllers\Backend\ReviewRatingController;
use App\Http\Controllers\Backend\NewsletterController;
use App\Http\Controllers\Backend\SetAPIController;
use App\Http\Controllers\Backend\ShippingController;
use App\Http\Controllers\Backend\ProvinceController;
use App\Http\Controllers\Backend\ProductImagesController;
use App\Http\Controllers\Backend\OrderCancelController;
use App\Http\Controllers\Backend\AddressZoneController;
use App\Http\Controllers\Backend\OptimizationController;
use App\Http\Controllers\Backend\AdminDashboardController;
use App\Http\Controllers\Backend\ImageFolderController;
use App\Http\Controllers\Backend\OurTeamController;
use App\Http\Controllers\Backend\CustomRoleController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\OfferController;
use App\Http\Controllers\Backend\PromotionController;
use App\Http\Controllers\Backend\AuditLogController;
use App\Mail\TestMail;


// cron job tasks
Route::get('/optimize-clear-cron', [OptimizationController::class, 'optimizeClearCron']);
Route::get('/jobs-queue-cron', [QueueController::class, 'jobsqueueCron']);

Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('backend.dashboard');
    
    //Optimization clear
    Route::get('/optimize-clear', [OptimizationController::class, 'optimizeClear'])->name('backend.optimization');
    
    //Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('backend.profile.profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('backend.profile.update');
    Route::post('/profile/change-password', [ProfileController::class, 'changepassword'])->name('backend.profile.change-password');

    //SET API
    Route::get('/set-api', [SetAPIController::class, 'index'])->name('backend.setapi.index');
    Route::get('/set-api/add', [SetAPIController::class, 'add'])->name('backend.setapi.add');
    Route::post('/set-api', [SetAPIController::class, 'store'])->name('backend.setapi.store');
    Route::post('/set-api/edit', [SetAPIController::class, 'edit'])->name('backend.setapi.edit');
    Route::post('/set-api/{id}', [SetAPIController::class, 'update'])->name('backend.setapi.update');
    Route::delete('/set-api/{id}', [SetAPIController::class, 'delete'])->name('backend.setapi.delete');

     //Products
    Route::post('/products/toggle-status', [ProductController::class, 'toggleStatus'])->name('backend.products.toggle-status')->middleware(['module:product-status']);
    Route::post('/products/bulk-toggle-status', [ProductController::class, 'bulkToggleStatus'])->name('backend.products.bulk-toggle-status')->middleware(['module:product-edit']);
    Route::get('/products', [ProductController::class, 'index'])->name('backend.products.index')->middleware(['module:product-view']);
    Route::get('/products/new', [ProductController::class, 'new'])->name('backend.products.new')->middleware(['module:product-add']);
    Route::post('/products/store', [ProductController::class, 'store'])->name('backend.products.store')->middleware(['module:product-add']);
    Route::get('/products/view', [ProductController::class, 'view'])->name('backend.products.view')->middleware(['module:product-view']);
    Route::get('/products/edit', [ProductController::class, 'edit'])->name('backend.products.edit')->middleware(['module:product-edit']);
    Route::post('/products/files/{product_code}', [ProductController::class, 'update'])->name('backend.products.uploadFiles')->middleware(['module:product-edit']);
    Route::get('/products/delete-variation/{product_code}', [ProductController::class, 'deleteVariation'])->name('backend.products.variationdelete');
    Route::get('/products/{id}/{status}', [ProductController::class, 'status'])->name('backend.products.status')->middleware(['module:product-edit']);
    Route::post('/products/upload-images', [ProductController::class, 'upload_images'])->name('backend.products.uploadimages')->middleware(['module:product-edit']);
    Route::delete('/products/delete-image/{id}/{product_code}', [ProductController::class, 'deleteImage'])->name('backend.products.imagedelete');

    //Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('backend.categories.index')->middleware(['module:categories-view']);
    Route::get('/categories/subcategories/{id}', [CategoryController::class, 'getSubcategories'])->middleware(['module:categories-view']);
    Route::get('/categories/new', [CategoryController::class, 'new'])->name('backend.categories.new')->middleware(['module:categories-add']);
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('backend.categories.store')->middleware(['module:categories-add']);
    Route::post('/categories/view', [CategoryController::class, 'view'])->name('backend.categories.view')->middleware(['module:categories-view']);
    Route::get('/categories/edit', [CategoryController::class, 'edit'])->name('backend.categories.edit')->middleware(['module:categories-edit']);
    Route::post('/categories/update/{id}', [CategoryController::class, 'update'])->name('backend.categories.update')->middleware(['module:categories-edit']);
    Route::get('/categories/{id}/{status}', [CategoryController::class, 'status'])->name('backend.categories.status')->middleware(['module:categories-edit']);
    Route::get('/set-top-categories/{id}/{top}', [CategoryController::class, 'top'])->name('backend.categories.top')->middleware(['module:categories-edit']);
    
    //Carriers
    Route::get('/carriers', [CarrierController::class, 'index'])->name('backend.carriers.index');
    Route::get('/carriers/new', [CarrierController::class, 'new'])->name('backend.carriers.new');
    Route::post('/carriers/store', [CarrierController::class, 'store'])->name('backend.carriers.store');
    Route::post('/carriers/view', [CarrierController::class, 'view'])->name('backend.carriers.view');
    Route::get('/carriers/edit', [CarrierController::class, 'edit'])->name('backend.carriers.edit');
    Route::post('/carriers/update/{id}', [CarrierController::class, 'update'])->name('backend.carriers.update');
    Route::get('/carriers/{id}/{status}', [CarrierController::class, 'status'])->name('backend.carriers.status');

    //Brands
    Route::get('/brands', [BrandController::class, 'index'])->name('backend.brands.index')->middleware(['module:brands-view']);
    Route::get('/brands/new', [BrandController::class, 'new'])->name('backend.brands.new')->middleware(['module:brands-add']);
    Route::post('/brands/store', [BrandController::class, 'store'])->name('backend.brands.store')->middleware(['module:brands-add']);
    Route::post('/brands/view', [BrandController::class, 'view'])->name('backend.brands.view')->middleware(['module:brands-view']);
    Route::get('/brands/edit', [BrandController::class, 'edit'])->name('backend.brands.edit')->middleware(['module:brands-edit']);
    Route::post('/brands/update/{id}', [BrandController::class, 'update'])->name('backend.brands.update')->middleware(['module:brands-edit']);
    Route::get('/brands/{id}/{status}', [BrandController::class, 'status'])->name('backend.brands.status')->middleware(['module:brands-status']);
    Route::get('/set-top-brands/{id}/{top}', [BrandController::class, 'top'])->name('backend.brands.top')->middleware(['module:brands-top']);
    
    //Coupons
    Route::get('/coupons', [CouponController::class, 'index'])->name('backend.coupons.index')->middleware(['module:coupons-view']);
    Route::get('/coupons/new', [CouponController::class, 'new'])->name('backend.coupons.new')->middleware(['module:coupons-add']);
    Route::post('/coupons/store', [CouponController::class, 'store'])->name('backend.coupons.store')->middleware(['module:coupons-add']);
    Route::post('/coupons/view', [CouponController::class, 'view'])->name('backend.coupons.view')->middleware(['module:coupons-view']);
    Route::get('/coupons/edit', [CouponController::class, 'edit'])->name('backend.coupons.edit')->middleware(['module:coupons-edit']);
    Route::post('/coupons/update/{id}', [CouponController::class, 'update'])->name('backend.coupons.update')->middleware(['module:coupons-edit']);
    Route::get('/coupons/{id}/{status}', [CouponController::class, 'status'])->name('backend.coupons.status')->middleware(['module:coupons-status']);

    //Customers
    Route::get('/customers', [CustomerController::class, 'index'])->name('backend.customers.index')->middleware(['module:customer-view']);
    Route::post('/customers/view', [CustomerController::class, 'view'])->name('backend.customers.view')->middleware(['module:customer-view']);
    Route::delete('/customers/delete',[CustomerController::class, 'delete'])->name('backend.customers.delete');


    //Orders
    Route::get('/orders/{status}', [OrderController::class, 'byStatus'])->name('backend.orders.byStatus')->middleware(['module:order-view']);
    Route::get('/order/{id}', [OrderController::class, 'show'])->name('backend.orders.view')->middleware(['module:order-view']);
    Route::post('/order', [OrderController::class, 'changestatus'])->name('backend.orders.changestatus')->middleware(['module:order-view']);
    Route::post('/order/clear-dues', [OrderController::class, 'cleardues'])->name('backend.orders.cleardues')->middleware(['module:order-view']);

   

    //Order Cancel
    Route::get('/set-cancel-reasons', [OrderCancelController::class, 'index'])->name('backend.cancelreasons.index');
    Route::get('/set-cancel-reasons/add', [OrderCancelController::class, 'add'])->name('backend.cancelreasons.add');
    Route::post('/set-cancel-reasons', [OrderCancelController::class, 'store'])->name('backend.cancelreasons.store');
    Route::delete('/set-cancel-reasons/{id}', [OrderCancelController::class, 'delete'])->name('backend.cancelreasons.delete');
    Route::post('/set-cancel-reasons/edit', [OrderCancelController::class, 'edit'])->name('backend.cancelreasons.edit');
    Route::post('/set-cancel-reasons/{id}', [OrderCancelController::class, 'update'])->name('backend.cancelreasons.update');
    Route::get('/set-cancel-reasons/{id}/{status}', [OrderCancelController::class, 'status'])->name('backend.cancelreasons.status');

    //Reviews and Ratings
    Route::get('/reviews-ratings', [ReviewRatingController::class, 'index'])->name('backend.ratings.index');
    Route::delete('/reviews-ratings/{id}', [ReviewRatingController::class, 'delete'])->name('backend.ratings.delete');

    //Set Shipping
    Route::get('/set-shipping', [ShippingController::class, 'index'])->name('backend.setshipping.index');
    Route::post('/set-shipping/view', [ShippingController::class, 'view'])->name('backend.setshipping.view');
    Route::get('/set-shipping/add', [ShippingController::class, 'add'])->name('backend.setshipping.add');
    Route::post('/set-shipping', [ShippingController::class, 'store'])->name('backend.setshipping.store');
    Route::post('/set-shipping/edit', [ShippingController::class, 'edit'])->name('backend.setshipping.edit');
    Route::post('/set-shipping/{id}', [ShippingController::class, 'update'])->name('backend.setshipping.update');
    Route::delete('/set-shipping/{id}', [ShippingController::class, 'delete'])->name('backend.setshipping.delete');
    Route::get('/apply/shipping-cost/{id}/{set_shipping}', [ShippingController::class, 'apply_shipping'])->name('backend.setshipping.apply-shipping');

    //Set Address City Zone
    Route::get('/address-zone', [AddressZoneController::class, 'index'])->name('backend.addresszone.index');
    Route::post('/address-zone', [AddressZoneController::class, 'store'])->name('backend.addresszone.store');
    Route::post('/address-zone/view', [AddressZoneController::class, 'view'])->name('backend.addresszone.view');
    Route::post('/address-zone/edit', [AddressZoneController::class, 'edit'])->name('backend.addresszone.edit');
    Route::post('/address-zone/{id}', [AddressZoneController::class, 'update'])->name('backend.addresszone.update');
    Route::delete('/address-zone/{id}', [AddressZoneController::class, 'delete'])->name('backend.addresszone.delete');

    //Load Products from OMS API
    Route::get('/load-products-api', [LoadProductsAPIController::class, 'index'])->name('backend.loadproductsapi.index');

    //Upload product image from local system or url
    Route::get('/upload-product-images', [ProductImagesController::class, 'index'])->name('backend.uploadproductimages.index');
    Route::post('/upload-now', [ProductImagesController::class, 'import_image'])->name('backend.uploadnow.index');
    Route::get('/download-template/images/{category_id}', [ProductImagesController::class, 'downloadTemplate'])->name('backend.downloadTemplate');
    Route::get('/download-product-template', [ProductImagesController::class, 'downloadProductTemplate'])->name('backend.downloadProductTemplate');
    Route::post('/upload-products', [ProductImagesController::class, 'upload_products'])->name('backend.uploadnow.products');
    Route::get('/download-categories-template', [ProductImagesController::class, 'downloadCategoriesTemplate'])->name('backend.downloadCategoriesTemplate');
    Route::get('/download-brands-template', [ProductImagesController::class, 'downloadBrandsTemplate'])->name('backend.downloadBrandsTemplate');

    //Upload Image Folder
    Route::get('/upload-image-folder', [ImageFolderController::class, 'index'])->name('backend.uploadimagefolder.index');
    Route::post('/upload-image-folder/upload', [ImageFolderController::class, 'upload'])->name('backend.uploadimagefolder.upload');
    
    //Inquiries
    Route::get('/inquiries', [InquiryController::class, 'index'])->name('backend.inquiries.index');
    Route::post('/inquiries/view', [InquiryController::class, 'view'])->name('backend.inquiries.view');
    Route::delete('/inquiries/{id}', [InquiryController::class, 'delete'])->name('backend.inquiries.delete');
    
    //Grievances
    Route::get('/grievances', [GrievanceController::class, 'index'])->name('backend.grievances.index');
    Route::post('/grievances/view', [GrievanceController::class, 'view'])->name('backend.grievances.view');
    Route::delete('/grievances/{id}', [GrievanceController::class, 'delete'])->name('backend.grievances.delete');

    //Newsletter Subscribers
    Route::get('/newsletter-subscribers', [NewsletterController::class, 'index'])->name('backend.newsletters.index');
    Route::post('/newsletter-subscriber/view', [NewsletterController::class, 'view'])->name('backend.newsletters.view');
    Route::delete('/newsletter-subscriber/{id}', [NewsletterController::class, 'delete'])->name('backend.newsletters.delete');

    //Provinces
    Route::get('/provinces', [ProvinceController::class, 'index'])->name('backend.provinces.index');
    Route::get('/provinces/add', [ProvinceController::class, 'add'])->name('backend.provinces.add');
    Route::post('/provinces', [ProvinceController::class, 'store'])->name('backend.provinces.store');
    Route::post('/provinces/view', [ProvinceController::class, 'view'])->name('backend.provinces.view');
    Route::post('/provinces/edit', [ProvinceController::class, 'edit'])->name('backend.provinces.edit');
    Route::post('/provinces/{id}', [ProvinceController::class, 'update'])->name('backend.provinces.update');
    Route::delete('/provinces/{id}', [ProvinceController::class, 'delete'])->name('backend.provinces.delete');
    
    //Clinic Setup
    Route::get('/clinic/requests', [ClinicController::class, 'index'])->name('backend.clinic.requests')->middleware(['module:view-setup-request-list']);
    Route::get('/clinic/setup', [ClinicController::class, 'setup'])->name('backend.clinic.setup')->middleware(['module:view-setup-page']);
    Route::post('/clinic/setup/add/cover', [ClinicController::class, 'store_cover'])->name('backend.clinic.store-cover')->middleware(['module:view-setup-page']);
    Route::post('/clinic/setup/add/video', [ClinicController::class, 'store_video'])->name('backend.clinic.store-video')->middleware(['module:view-setup-page']);

    //Compliance & Legitimacy
    Route::get('/compliance/business-registration', [ComplianceController::class, 'business_registration'])->name('backend.compliance.business-registration');
    Route::post('/compliance/business-registration/store', [ComplianceController::class, 'storeBusinessRegistration'])->name('backend.compliance.business-registration-store');
    Route::get('/compliance/medical-certifications', [ComplianceController::class, 'medical_certifications'])->name('backend.compliance.medical-certifications');
    Route::post('/compliance/medical-certifications/store', [ComplianceController::class, 'storeMedicalCertifications'])->name('backend.compliance.medical-certifications-store');
    Route::get('/compliance/return-refund-policy', [ComplianceController::class, 'return_refund_policy'])->name('backend.compliance.return-refund-policy');
    Route::post('/compliance/return-refund-policy/store', [ComplianceController::class, 'storeReturnRefundPolicy'])->name('backend.compliance.return-refund-policy-store');
    Route::get('/compliance/privacy-policy', [ComplianceController::class, 'privacy_policy'])->name('backend.compliance.privacy-policy');
    Route::post('/compliance/privacy-policy/store', [ComplianceController::class, 'storePrivacyPolicy'])->name('backend.compliance.privacy-policy-store');
    Route::get('/compliance/compliance-doc/delete/{id}', [ComplianceController::class, 'deleteComplianceDoc'])->name('backend.compliance.compliance-doc-delete');
    Route::get('/compliance/about-company', [ComplianceController::class, 'about_company'])->name('backend.compliance.about-company');
    Route::post('/compliance/about-company/store', [ComplianceController::class, 'storeAboutCompany'])->name('backend.compliance.about-company-store');
    Route::get('/compliance/about-us', [ComplianceController::class, 'about_us_page'])->name('backend.compliance.about-us-page');
    Route::post('/compliance/about-us/store', [ComplianceController::class, 'storeAboutUsPage'])->name('backend.compliance.about-us-page-store');
    Route::get('/compliance/terms-conditions', [ComplianceController::class, 'terms_conditions'])->name('backend.compliance.terms-conditions');
    Route::post('/compliance/terms-conditions/store', [ComplianceController::class, 'storeTermsConditions'])->name('backend.compliance.terms-conditions-store');
    Route::delete('/compliance/about-us/story/delete/{index}', [ComplianceController::class, 'deleteStory'])->name('compliance.story.delete');

     //    our-team 
    Route::prefix('backend/compliance')->name('backend.compliance.')->group(function () {
    Route::get('our-team', [OurTeamController::class, 'index'])->name('our-team.index');
    Route::get('our-team/create', [OurTeamController::class, 'create'])->name('our-team.create');
    Route::post('our-team', [OurTeamController::class, 'store'])->name('our-team.store');
    Route::get('our-team/{ourTeam}/edit', [OurTeamController::class, 'edit'])->name('our-team.edit');
    Route::put('our-team/{ourTeam}', [OurTeamController::class, 'update'])->name('our-team.update');
    Route::delete('our-team/{ourTeam}', [OurTeamController::class, 'destroy'])->name('our-team.destroy');
    Route::get('our-team/status/{id}/{status}', [OurTeamController::class, 'status'])->name('our-team.status');
    });
  
    //Users
    Route::get('/users', [UserController::class, 'index'])->name('backend.users.index')->middleware(['module:users-view']);
    Route::get('/users/add', [UserController::class, 'add'])->name('backend.users.add');
    Route::post('/users', [UserController::class, 'store'])->name('backend.users.store');
    Route::post('/users/view', [UserController::class, 'view'])->name('backend.users.view')->middleware(['module:users-view']);
    Route::post('/users/edit', [UserController::class, 'edit'])->name('backend.users.edit');
    Route::post('/users/{id}', [UserController::class, 'update'])->name('backend.users.update');
    Route::delete('/users/{id}', [UserController::class, 'delete'])->name('backend.users.delete');
    
    // Reports Cips Transiction 
    Route::get('reports/cips', [ReportController::class, 'cipsTransactions'])->name('backend.reports.cips');
    Route::get('reports/cips/data', [ReportController::class, 'getCipsTransactions'])->name('backend.reports.cips.data');
    
    //  Custom Role 
    Route::get('/custom-role', [CustomRoleController::class, 'list'])->name('backend.custom-role.list')->middleware(['module:custom-role-view']);
    Route::get('/custom-role/create', [CustomRoleController::class, 'create'])->name('backend.custom-role.create');
    Route::post('/custom-role', [CustomRoleController::class, 'store'])->name('backend.custom-role.store');
    Route::get('/custom-role/edit', [CustomRoleController::class, 'edit'])->name('backend.custom-role.edit');
    Route::post('/custom-role/{id}', [CustomRoleController::class, 'update'])->name('backend.custom-role.update');
    Route::post('/custom-role/search', [CustomRoleController::class, 'search'])->name('backend.custom-role.search');
    Route::delete('/custom-role/{id}', [CustomRoleController::class, 'destroy'])->name('backend.custom-role.delete');


    // Insert Audit Logs here
  Route::group(['prefix' => 'audit'], function () {
    // List/Index Route
    Route::get('logs', [AuditLogController::class, 'index'])
        ->name('backend.audit.index')
        ->middleware(['module:system-audit']);

    // Export Route (Changed name here)
    Route::get('export', [AuditLogController::class, 'export'])
        ->name('backend.audit.export')
        ->middleware(['module:system-audit']); // Added middleware for security
});


    //Website and Carousel Images Data
    Route::get('/website', [WebsiteController::class, 'data'])->name('backend.website.setting');
    Route::post('/website/update', [WebsiteController::class, 'update'])->name('backend.website.update');
    Route::get('/website-carousel', [WebsiteController::class, 'carousel_data'])->name('backend.website.carousel');
    Route::post('/website-carousel', [WebsiteController::class, 'carousel_add'])->name('backend.website.carousel_add');
    Route::post('/website-carousel/view', [WebsiteController::class, 'carousel_view'])->name('backend.website.carousel_view');
    Route::get('/website-carousel/edit/{id}', [WebsiteController::class, 'carousel_edit'])->name('backend.website.carousel_edit');
    Route::post('/website-carousel/{id}', [WebsiteController::class, 'carousel_update'])->name('backend.website.carousel_update');
    Route::delete('/website-carousel/{id}', [WebsiteController::class, 'carousel_delete'])->name('backend.website.carousel_delete');
    Route::get('/website-carousel/{id}/{status}', [WebsiteController::class, 'carousel_status'])->name('backend.website.carousel_status');
    Route::get('/website-carousel-offer/{id}/{is_offer}', [WebsiteController::class, 'carousel_offer'])->name('backend.website.carousel_offer');
    Route::get('/poster-card', [WebsiteController::class, 'poster_card'])->name('backend.website.poster_card');
    Route::post('/poster-card/{id}', [WebsiteController::class, 'poster_card_update'])->name('backend.website.poster_card_update');
    
    
    
// =========================
// PROMOTION ROUTES
// =========================

// Promotion List
Route::get('/website-promotion', [PromotionController::class, 'promotion_data'])
    ->name('backend.website.promotion');

// Add Promotion
Route::post('/website-promotion', [PromotionController::class, 'promotion_add'])
    ->name('backend.website.promotion_add');

// View Promotion
Route::post('/website-promotion/view', [PromotionController::class, 'promotion_view'])
    ->name('backend.website.promotion_view');

// Edit Promotion
Route::get('/website-promotion/edit/{id}', [PromotionController::class, 'promotion_edit'])
    ->name('backend.website.promotion_edit');

// Update Promotion
Route::post('/website-promotion/{id}', [PromotionController::class, 'promotion_update'])
    ->name('backend.website.promotion_update');

// Update Status
Route::get('/website-promotion-status/{id}/{status}', [PromotionController::class, 'promotion_status'])
    ->name('backend.website.promotion_status');

// Update Offer
Route::get('/website-promotion-offer/{id}/{is_offer}', [PromotionController::class, 'promotion_offer'])
    ->name('backend.website.promotion_offer');

// Delete Promotion
Route::delete('/website-promotion/{id}', [PromotionController::class, 'promotion_delete'])
    ->name('backend.website.promotion_delete');
    
    
    //Offer Pop up Data
    Route::get('/offer/edit', [OfferController::class, 'edit'])->name('backend.offer.edit');
    Route::post('/offer/update/{id}', [OfferController::class, 'update'])->name('backend.offer.update');
    Route::get('/offer-status/{id}/{is_active}', [OfferController::class, 'status'])->name('backend.offer.status');

    

});

Route::get('/', function () {
    return view('welcome');
});

Route::fallback(function () {
    return view('welcome');
});

Route::get('/send-test-mail', function () {
    try {
        $recipient = 'connectedwithme100@gmail.com';
        Mail::queue(new TestMail($recipient));
        return 'Mail queued successfully!';
    } catch (\Exception $e) {
        \Log::error('Mail queue failed', ['error' => $e->getMessage()]);
        return 'Mail queue failed, check logs.';
    }
});


require __DIR__ . '/auth.php';
