<?php

use App\Http\Controllers\Admin\AdminAgentPointController;
use App\Http\Controllers\Admin\AdminAgentLedgerController;
use App\Http\Controllers\Admin\AdminCardBenefitController;
use App\Http\Controllers\Admin\AdminCardNumberController;
use App\Http\Controllers\Admin\AdminContactMessageController;
use App\Http\Controllers\Admin\AdminDepositController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminEmployeeController;
use App\Http\Controllers\Admin\AdminFeatureController;
use App\Http\Controllers\Admin\AdminOurPackageController;
use App\Http\Controllers\Admin\AdminMonthlyBazaarController;
use App\Http\Controllers\Admin\AdminMonthlyMarketRequestController;
use App\Http\Controllers\Users\UserMonthlyMarketRequestController;
use App\Http\Controllers\Admin\AdminPaymentSystemController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminStockController;
use App\Http\Controllers\Admin\AdminStockPresetController;
use App\Http\Controllers\Admin\AdminSupplierController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminWithdrawController;
use App\Http\Controllers\Admin\HRM\HrmAnnouncementController;
use App\Http\Controllers\Admin\HRM\HrmAssetController;
use App\Http\Controllers\Admin\HRM\HrmAttendanceController;
use App\Http\Controllers\Admin\HRM\HrmBranchController;
use App\Http\Controllers\Admin\HRM\HrmDashboardController;
use App\Http\Controllers\Admin\HRM\HrmDepartmentController;
use App\Http\Controllers\Admin\HRM\HrmDesignationController;
use App\Http\Controllers\Admin\HRM\HrmEmployeeManagementController;
use App\Http\Controllers\Admin\HRM\HrmHolidayController;
use App\Http\Controllers\Admin\HRM\HrmLeaveController;
use App\Http\Controllers\Admin\HRM\HrmLoanAdvanceController;
use App\Http\Controllers\Admin\HRM\HrmPayrollController;
use App\Http\Controllers\Admin\HRM\HrmPerformanceController;
use App\Http\Controllers\Admin\HRM\HrmRecruitmentController;
use App\Http\Controllers\Admin\HRM\HrmReportController;
use App\Http\Controllers\Admin\HRM\HrmShiftController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\UiCustomizationController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Employee\EmployeeController;
use App\Http\Controllers\Employee\EmployeeStockLedgerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Supplier\SupplierSupplyController;
use App\Http\Controllers\Users\UserCartController;
use App\Http\Controllers\Users\UserDepositController;
use App\Http\Controllers\Users\UserMonthlyBazaarController;
use App\Http\Controllers\Users\UserPaymentSystemController;
use App\Http\Controllers\Users\UserStockController;
use App\Http\Controllers\Users\UserWalletController;
use App\Http\Controllers\Users\WithdrawController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [\App\Http\Controllers\FrontendController::class, 'index'])->name('/');
Route::get('/main-website', [\App\Http\Controllers\FrontendController::class, 'mainHome'])->name('main.website');
Route::get('/coming-soon', [\App\Http\Controllers\FrontendController::class, 'comingSoon'])->name('coming_soon');
Route::post('/coming-soon/subscribe', [\App\Http\Controllers\FrontendController::class, 'comingSoonSubscribe'])->name('coming_soon.subscribe');
Route::get('/properties', [\App\Http\Controllers\PropertyFrontendController::class, 'index'])->name('properties.index');
Route::get('/properties/{id}', [\App\Http\Controllers\PropertyFrontendController::class, 'show'])->name('properties.show');
Route::post('/properties/inquiry', [\App\Http\Controllers\PropertyFrontendController::class, 'submitInquiry'])->name('properties.inquiry');
Route::post('/properties/land-trade-request', [\App\Http\Controllers\Admin\LandTradeRequestController::class, 'webSubmit'])->name('frontend.land_trade.submit');
Route::get('/api/home-data', [\App\Http\Controllers\FrontendController::class, 'apiHomepageData'])->name('api.home_data');
Route::get('/api/live-search', [\App\Http\Controllers\FrontendController::class, 'apiLiveSearch'])->name('api.live_search');
Route::get('/about', function () {return view('frontend.about-us');})->name('about');
Route::get('/gallery', [\App\Http\Controllers\FrontendController::class, 'gallery'])->name('gallery');

// Public Blog System (List, Category Filter, Tag Filter, Details Page)
Route::get('/blogs', [\App\Http\Controllers\BlogFrontendController::class, 'index'])->name('blogs.index');
Route::get('/blogs/category/{slug}', [\App\Http\Controllers\BlogFrontendController::class, 'category'])->name('blogs.category');
Route::get('/blogs/tag/{slug}', [\App\Http\Controllers\BlogFrontendController::class, 'tag'])->name('blogs.tag');
Route::get('/blogs/{slug}', [\App\Http\Controllers\BlogFrontendController::class, 'show'])->name('blogs.show');
Route::get('/contact', function () {return view('frontend.contact');})->name('contact');
Route::post('/contact/send', [ContactController::class, 'store'])->name('contact.send');
Route::get('/career', [\App\Http\Controllers\CareerController::class, 'index'])->name('career');
Route::post('/career/apply', [\App\Http\Controllers\CareerController::class, 'apply'])->name('career.apply');
Route::get('/our-videos', [\App\Http\Controllers\FrontendController::class, 'ourVideos'])->name('our_videos');
Route::get('/terms', function () {return view('frontend.terms');})->name('terms');
Route::get('/privacy-policy', function () { return view('frontend.privacy');})->name('privacy');

// Business & Programs Ecosystem (Investor, Wholesale, Franchise, Umrah Haj, Outlets)
Route::get('/investor', [\App\Http\Controllers\BusinessProgramController::class, 'investor'])->name('business.investor');
Route::post('/investor/apply', [\App\Http\Controllers\BusinessProgramController::class, 'submitInvestor'])->name('business.investor.apply');

Route::get('/wholesale', [\App\Http\Controllers\BusinessProgramController::class, 'wholesale'])->name('business.wholesale');
Route::post('/wholesale/apply', [\App\Http\Controllers\BusinessProgramController::class, 'submitWholesale'])->name('business.wholesale.apply');

Route::get('/franchise', [\App\Http\Controllers\BusinessProgramController::class, 'franchise'])->name('business.franchise');
Route::post('/franchise/apply', [\App\Http\Controllers\BusinessProgramController::class, 'submitFranchise'])->name('business.franchise.apply');

Route::get('/umrah-haj', [\App\Http\Controllers\BusinessProgramController::class, 'umrahHaj'])->name('business.umrah_haj');
Route::post('/umrah-haj/apply', [\App\Http\Controllers\BusinessProgramController::class, 'submitUmrahHaj'])->name('business.umrah_haj.apply');

Route::get('/outlets', [\App\Http\Controllers\BusinessProgramController::class, 'outlets'])->name('business.outlets');
Route::get('/corporate-support', [\App\Http\Controllers\FrontendController::class, 'corporateSupportPdf'])->name('corporate.support.pdf');

// E-commerce Superstore / Our Products System
Route::get('/shop', [\App\Http\Controllers\EcommerceShopController::class, 'index'])->name('shop.index');
Route::get('/our-products', [\App\Http\Controllers\EcommerceShopController::class, 'index'])->name('products.index');
Route::get('/our-products/{slug}', [\App\Http\Controllers\EcommerceShopController::class, 'show'])->name('products.show');
Route::post('/our-products/{id}/review', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'submitPublicReview'])->name('products.review.store');
Route::get('/shop/bkash/callback', [\App\Http\Controllers\Admin\Ecommerce\BkashGatewayController::class, 'callback'])->name('shop.bkash.callback');
Route::get('/shop/checkout', [\App\Http\Controllers\EcommerceShopController::class, 'checkout'])->name('shop.checkout');
Route::post('/shop/checkout', [\App\Http\Controllers\EcommerceShopController::class, 'placeOrder'])->name('shop.checkout.submit');
Route::post('/shop/checkout/incomplete', [\App\Http\Controllers\EcommerceShopController::class, 'recordIncompleteOrder'])->name('shop.checkout.incomplete');
Route::post('/shop/incomplete-order/capture', [\App\Http\Controllers\Admin\Ecommerce\EcommerceInsightsController::class, 'captureIncomplete'])->name('shop.incomplete.capture');
Route::post('/shop/apply-coupon', [\App\Http\Controllers\EcommerceShopController::class, 'applyCoupon'])->name('shop.apply_coupon');
Route::get('/shop/order-success/{orderNumber}', [\App\Http\Controllers\EcommerceShopController::class, 'orderSuccess'])->name('shop.order_success');
Route::get('/shop/product/{slug}', [\App\Http\Controllers\EcommerceShopController::class, 'show'])->name('shop.product.show');
Route::get('/shop/{slug}', [\App\Http\Controllers\EcommerceShopController::class, 'show'])->name('shop.show');
Route::get('/api/shop/search', [\App\Http\Controllers\EcommerceShopController::class, 'apiSearch'])->name('shop.api.search');
Route::get('/track-order', [\App\Http\Controllers\EcommerceShopController::class, 'trackOrder'])->name('shop.track_order');
Route::post('/track-order', [\App\Http\Controllers\EcommerceShopController::class, 'trackOrderPost'])->name('shop.track_order.post');
Route::get('/order-track', [\App\Http\Controllers\EcommerceShopController::class, 'trackOrder']);
Route::get('/shop/track-order', [\App\Http\Controllers\EcommerceShopController::class, 'trackOrder']);

// Corporate Profile, Governance, Projects & Public Services
Route::get('/board-of-directors', [\App\Http\Controllers\CorporateProfileController::class, 'boardOfDirectors'])->name('corporate.board');
Route::get('/employee-directory', [\App\Http\Controllers\CorporateProfileController::class, 'employeeDirectory'])->name('corporate.employees');
Route::get('/corporate-profile', [\App\Http\Controllers\CorporateProfileController::class, 'corporateProfile'])->name('corporate.profile');
Route::get('/leadership-messages', [\App\Http\Controllers\CorporateProfileController::class, 'leadershipMessages'])->name('corporate.leadership_messages');
Route::get('/activities-and-projects', [\App\Http\Controllers\CorporateProfileController::class, 'activitiesAndProjects'])->name('corporate.activities');
Route::get('/investment-sectors', [\App\Http\Controllers\CorporateProfileController::class, 'investmentSectors'])->name('corporate.sectors');
Route::get('/investment/sectors', [\App\Http\Controllers\CorporateProfileController::class, 'investmentSectors'])->name('investment.sectors');
Route::get('/investments/showcase', [\App\Http\Controllers\InvestmentShowcaseController::class, 'showcase'])->name('investments.showcase');
Route::get('/investments/sector/{slug}', [\App\Http\Controllers\InvestmentShowcaseController::class, 'sectorDetail'])->name('investments.sector.detail');
Route::post('/investments/inquiry', [\App\Http\Controllers\InvestmentShowcaseController::class, 'submitInquiry'])->name('investments.inquiry.submit');
Route::get('/project-details/{id}', [\App\Http\Controllers\CorporateProfileController::class, 'projectDetails'])->name('corporate.project.details');
Route::get('/investment/project/{id}', [\App\Http\Controllers\CorporateProfileController::class, 'projectDetails'])->name('investment.project.show');
Route::post('/project-details/{id}/invest', [\App\Http\Controllers\CorporateProfileController::class, 'investInProject'])->name('corporate.project.invest');
Route::post('/investment/project/{id}/invest', [\App\Http\Controllers\CorporateProfileController::class, 'investInProject'])->name('investment.project.invest');
Route::get('/application-guidelines', [\App\Http\Controllers\CorporateProfileController::class, 'applicationGuidelines'])->name('corporate.guidelines');
Route::get('/notices', [\App\Http\Controllers\CorporateProfileController::class, 'noticeBoard'])->name('corporate.notices');
Route::get('/notices/{id}', [\App\Http\Controllers\CorporateProfileController::class, 'noticeDetail'])->name('corporate.notice.show');
Route::get('/online-services', [\App\Http\Controllers\CorporateProfileController::class, 'onlineServices'])->name('corporate.online_services');
Route::get('/investment-policy', [\App\Http\Controllers\CorporateProfileController::class, 'investmentPolicy'])->name('corporate.investment_policy');
Route::get('/policy', [\App\Http\Controllers\CorporateProfileController::class, 'investmentPolicy'])->name('corporate.policy');
Route::get('/apply-card', [\App\Http\Controllers\CorporateProfileController::class, 'applyCard'])->name('apply.card');
Route::post('/apply-card/submit', [\App\Http\Controllers\CorporateProfileController::class, 'storeCardApplication'])->name('apply.card.submit');
Route::get('/verify-card/{card_number?}', [\App\Http\Controllers\CorporateProfileController::class, 'verifyCard'])->name('verify.card');
Route::get('/grievance', [\App\Http\Controllers\CorporateProfileController::class, 'grievanceForm'])->name('grievance.form');
Route::get('/corporate-grievance', [\App\Http\Controllers\CorporateProfileController::class, 'grievanceForm'])->name('corporate.grievance');
Route::post('/grievance/submit', [\App\Http\Controllers\CorporateProfileController::class, 'submitGrievance'])->name('grievance.submit');
Route::get('/grievance/track', [\App\Http\Controllers\CorporateProfileController::class, 'trackGrievance'])->name('grievance.track');

// Member Card-Holder Welfare Support (Healthcare, Education, Social/Marriage CSR)
Route::get('/member-welfare-support', [\App\Http\Controllers\MemberWelfareController::class, 'publicIndex'])->name('welfare.index');
Route::post('/member-welfare-support/submit', [\App\Http\Controllers\MemberWelfareController::class, 'webSubmit'])->middleware('auth')->name('welfare.submit');
Route::get('/our-team', [\App\Http\Controllers\Admin\TeamMemberController::class, 'publicIndex'])->name('our.team');



// Dedicated Role Login & Auth Routes (Section 2 - Isolated Login Mappings)
Route::get('/admin/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'admin')->name('admin.login');
Route::post('/admin/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'admin')->name('admin.login.post');
Route::post('/admin/logout', [App\Http\Controllers\Auth\PortalLoginController::class, 'logout'])->defaults('portal', 'admin')->name('admin.logout');

Route::get('/manager/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'manager')->name('manager.login');
Route::post('/manager/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'manager')->name('manager.login.post');
Route::post('/manager/logout', [App\Http\Controllers\Auth\PortalLoginController::class, 'logout'])->defaults('portal', 'manager')->name('manager.logout');

Route::get('/employee/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'employee')->name('employee.login');
Route::post('/employee/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'employee')->name('employee.login.post');
Route::post('/employee/logout', [App\Http\Controllers\Auth\PortalLoginController::class, 'logout'])->defaults('portal', 'employee')->name('employee.logout');

Route::get('/staff/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'staff')->name('staff.login');
Route::post('/staff/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'staff')->name('staff.login.post');
Route::post('/staff/logout', [App\Http\Controllers\Auth\PortalLoginController::class, 'logout'])->defaults('portal', 'staff')->name('staff.logout');

Route::get('/support/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'support')->name('support.login');
Route::post('/support/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'support')->name('support.login.post');
Route::post('/support/logout', [App\Http\Controllers\Auth\PortalLoginController::class, 'logout'])->defaults('portal', 'support')->name('support.logout');

Route::get('/security/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'security')->name('security.login');
Route::post('/security/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'security')->name('security.login.post');
Route::post('/security/logout', [App\Http\Controllers\Auth\PortalLoginController::class, 'logout'])->defaults('portal', 'security')->name('security.logout');

Route::get('/audit/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'audit')->name('audit.login');
Route::post('/audit/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'audit')->name('audit.login.post');
Route::post('/audit/logout', [App\Http\Controllers\Auth\PortalLoginController::class, 'logout'])->defaults('portal', 'audit')->name('audit.logout');

Route::get('/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'customer')->name('login');
Route::post('/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'customer')->name('login.post');
Route::post('/logout', [App\Http\Controllers\Auth\PortalLoginController::class, 'logout'])->defaults('portal', 'customer')->name('logout');

// Password Reset Routes
Route::get('/password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

// Registration routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'registerPost'])->name('register.submit');
Route::get('/user/register', [RegisterController::class, 'showRegistrationForm'])->name('register.referlink');
Route::post('/user/register', [RegisterController::class, 'registerPost'])->name('register.post');

// Supplier Registration Routes
Route::get('/supplier/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'supplier')->name('supplier.login');
Route::post('/supplier/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'supplier')->name('supplier.login.post');
Route::get('/supplier/register', [RegisterController::class, 'showSupplierRegistrationForm'])->name('supplier.register');
Route::post('/supplier/register', [RegisterController::class, 'supplierRegisterPost'])->name('supplier.register.post');

// Agent & Agent Point Login Routes (SRD Module 02 & Module 09)
Route::get('/agent/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'agent')->name('agent.login');
Route::post('/agent/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'agent')->name('agent.login.post');

Route::get('/agentpoint/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'agent')->name('agentpoint.login');
Route::post('/agentpoint/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'agent')->name('agentpoint.login.post');

Route::get('/agent-point/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'showLoginForm'])->defaults('portal', 'agent')->name('agent_point.login');
Route::post('/agent-point/login', [App\Http\Controllers\Auth\PortalLoginController::class, 'login'])->defaults('portal', 'agent')->name('agent_point.login.post');

Route::get('/agentpoint', fn() => redirect()->route('agent.login'));
Route::get('/agent-point', fn() => redirect()->route('agent.login'));
Route::get('/agent', function() {
    if (Illuminate\Support\Facades\Auth::check() && Illuminate\Support\Facades\Auth::user()->hasRole('agent')) {
        return redirect()->route('agent.dashboard');
    }
    return redirect()->route('agent.login');
});

// Common Profiles & Settings
Route::resource('profile', 'App\Http\Controllers\ProfileController');
Route::post('/profile/change', [ProfileController::class, 'changePasswordPost'])->name('profile.password.change');

// Dedicated Role Dashboards & Isolated Portals (Section 2)
// 1. Super Admin / Admin Portal
Route::get('/admin/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('admin.dashboard')->middleware(['auth', 'portal:/admin']);

// 2. Manager Portal
Route::group(['prefix' => 'manager', 'middleware' => ['auth', 'portal:/manager']], function () {
    Route::get('/dashboard', [\App\Http\Controllers\Manager\ManagerDashboardController::class, 'index'])->name('manager.dashboard');
    Route::get('/leave/approve/{id}', [\App\Http\Controllers\Manager\ManagerDashboardController::class, 'approveLeave'])->name('manager.leave.approve');
});

// 3. Employee Portal
Route::group(['prefix' => 'employee', 'middleware' => ['auth', 'portal:/employee']], function () {
    Route::get('/dashboard', [\App\Http\Controllers\Employee\EmployeeDashboardController::class, 'index'])->name('employee.dashboard');
    Route::get('/packages', [\App\Http\Controllers\Employee\EmployeeDashboardController::class, 'packages'])->name('employee.packages');
    Route::post('/packages/store', [\App\Http\Controllers\Employee\EmployeeDashboardController::class, 'storePackage'])->name('employee.packages.store');
});

// 4. Operations Staff Portal
Route::group(['prefix' => 'staff', 'middleware' => ['auth', 'portal:/staff']], function () {
    Route::get('/dashboard', [\App\Http\Controllers\Staff\StaffDashboardController::class, 'index'])->name('staff.dashboard');
    Route::post('/task/escalate/{id}', [\App\Http\Controllers\Staff\StaffDashboardController::class, 'escalateTask'])->name('staff.task.escalate');
});

// 5. Customer Support Hub (Support Lead & Agent Dashboards)
Route::group(['prefix' => 'support', 'middleware' => ['auth', 'portal:/support']], function () {
    Route::get('/dashboard', [\App\Http\Controllers\Support\SupportDashboardController::class, 'index'])->name('support.dashboard');
    Route::get('/lead/dashboard', [\App\Http\Controllers\Support\SupportDashboardController::class, 'leadDashboard'])->name('support.lead.dashboard');
    Route::get('/agent/dashboard', [\App\Http\Controllers\Support\SupportDashboardController::class, 'agentDashboard'])->name('support.agent.dashboard');
    Route::post('/ticket/reply/{id}', [\App\Http\Controllers\Support\SupportDashboardController::class, 'reply'])->name('support.ticket.reply');
    Route::post('/ticket/assign/{id}', [\App\Http\Controllers\Support\SupportDashboardController::class, 'assignTicket'])->name('support.ticket.assign');
    Route::post('/ticket/status/{id}', [\App\Http\Controllers\Support\SupportDashboardController::class, 'updateStatus'])->name('support.ticket.status');
});

// 6. Cyber Security SOC Portal
Route::group(['prefix' => 'security', 'middleware' => ['auth', 'portal:/security']], function () {
    Route::get('/dashboard', [\App\Http\Controllers\Security\SecurityDashboardController::class, 'index'])->name('security.dashboard');
    Route::post('/block/add', [\App\Http\Controllers\Security\SecurityDashboardController::class, 'addBlock'])->name('security.block.add');
    Route::get('/block/remove/{id}', [\App\Http\Controllers\Security\SecurityDashboardController::class, 'removeBlock'])->name('security.block.remove');
    Route::get('/alert/ack/{id}', [\App\Http\Controllers\Security\SecurityDashboardController::class, 'acknowledgeAlert'])->name('security.alert.ack');
    Route::post('/fraud/update/{id}', [\App\Http\Controllers\Security\SecurityDashboardController::class, 'updateFraud'])->name('security.fraud.update');
});

// 7. Compliance & Audit Portal (Read-only)
Route::group(['prefix' => 'audit', 'middleware' => ['auth', 'portal:/audit']], function () {
    Route::get('/dashboard', [\App\Http\Controllers\Auditor\AuditorDashboardController::class, 'index'])->name('audit.dashboard');
});

// 8. Customer Member Portal
Route::group(['prefix' => 'portal', 'middleware' => ['auth', 'portal:/portal']], function () {
    Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('portal.dashboard');
});

// Customer Dashboard Aliases
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');
Route::get('/user/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('user.dashboard');

// Admin RBAC Management Routes
Route::group(['prefix' => 'admin/rbac', 'middleware' => ['auth', 'role:super_admin,admin']], function () {
    Route::get('/users', [\App\Http\Controllers\Admin\RbacManagementController::class, 'users'])->name('admin.rbac.users');
    Route::post('/users/store', [\App\Http\Controllers\Admin\RbacManagementController::class, 'storeUser'])->name('admin.rbac.users.store');
    Route::post('/users/update/{id}', [\App\Http\Controllers\Admin\RbacManagementController::class, 'updateUser'])->name('admin.rbac.users.update');
    Route::get('/users/{id}/permissions', [\App\Http\Controllers\Admin\RbacManagementController::class, 'manageDirectPermissions'])->name('admin.rbac.users.permissions');
    Route::post('/users/{id}/permissions/update', [\App\Http\Controllers\Admin\RbacManagementController::class, 'updateDirectPermissions'])->name('admin.rbac.users.permissions.update');
    Route::post('/users/toggle-status/{id}', [\App\Http\Controllers\Admin\RbacManagementController::class, 'toggleStatus'])->name('admin.rbac.users.toggle_status');
    Route::post('/users/force-logout/{id}', [\App\Http\Controllers\Admin\RbacManagementController::class, 'forceLogout'])->name('admin.rbac.users.force_logout');

    Route::get('/roles', [\App\Http\Controllers\Admin\RbacManagementController::class, 'roles'])->name('admin.rbac.roles');
    Route::post('/roles/store', [\App\Http\Controllers\Admin\RbacManagementController::class, 'storeRole'])->name('admin.rbac.roles.store');
    Route::post('/roles/update/{id}', [\App\Http\Controllers\Admin\RbacManagementController::class, 'updateRole'])->name('admin.rbac.roles.update');
    Route::post('/roles/clone/{id}', [\App\Http\Controllers\Admin\RbacManagementController::class, 'cloneRole'])->name('admin.rbac.roles.clone');
    Route::post('/roles/archive/{id}', [\App\Http\Controllers\Admin\RbacManagementController::class, 'archiveRole'])->name('admin.rbac.roles.archive');

    Route::get('/permissions', [\App\Http\Controllers\Admin\RbacManagementController::class, 'permissions'])->name('admin.rbac.permissions');
    Route::get('/audit-logs', [\App\Http\Controllers\Admin\RbacManagementController::class, 'auditLogs'])->name('admin.rbac.audit_logs');

    Route::get('/security-hub', [\App\Http\Controllers\Admin\RbacManagementController::class, 'securityHub'])->name('admin.rbac.security_hub');
    Route::post('/blocklist/store', [\App\Http\Controllers\Admin\RbacManagementController::class, 'storeBlocklist'])->name('admin.rbac.blocklist.store');
    Route::get('/blocklist/remove/{id}', [\App\Http\Controllers\Admin\RbacManagementController::class, 'removeBlocklist'])->name('admin.rbac.blocklist.remove');
    Route::get('/alert/ack/{id}', [\App\Http\Controllers\Admin\RbacManagementController::class, 'acknowledgeAlert'])->name('admin.rbac.alert.ack');
    Route::post('/fraud/update/{id}', [\App\Http\Controllers\Admin\RbacManagementController::class, 'updateFraudCase'])->name('admin.rbac.fraud.update');
});

// Admin Real Estate & Property Management (LandShare ERP)
Route::group(['prefix' => 'admin/real-estate', 'middleware' => ['auth', 'role:super_admin,admin']], function () {
    Route::get('/hub', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'index'])->name('admin.landshare.hub');
    Route::get('/', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'index'])->name('admin.real_estate.hub');
    Route::get('/properties', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'properties'])->name('admin.properties.index');
    Route::post('/properties/store', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'storeProperty'])->name('admin.properties.store');
    Route::get('/units', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'units'])->name('admin.properties.units');
    Route::get('/projects', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'projects'])->name('admin.projects.index');
    Route::get('/investments/offers', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'investments'])->name('admin.investments.offers');
    Route::get('/investors', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'investors'])->name('admin.investors.index');
    Route::get('/sales-bookings', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'salesBookings'])->name('admin.sales.bookings');
    Route::get('/profit-reconciliation', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'profit'])->name('admin.profit.reconciliation');
    Route::get('/accounting', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'accounting'])->name('admin.property.accounting');
    Route::get('/payments', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'payments'])->name('admin.property.payments');
    Route::get('/rentals', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'rentals'])->name('admin.rentals.index');
    Route::get('/land-owners', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'landOwners'])->name('admin.land_owners.index');
    Route::get('/brokers', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'brokers'])->name('admin.brokers.index');
    Route::get('/legal-documents', [\App\Http\Controllers\Admin\AdminPropertyManagementController::class, 'legalDocuments'])->name('admin.legal.documents');
});


// Admin Route
Route::group(['prefix' => 'admin', 'middleware' => 'AdminCheck'], function () {
    Route::get('/users', [AdminUserController::class, 'alluser'])->name('alluser');
    Route::post('/user/unlock-balance/{id}', [AdminUserController::class, 'unlockBalance'])->name('admin.user.unlock_balance');
    Route::post('/user/lock-balance/{id}', [AdminUserController::class, 'lockBalance'])->name('admin.user.lock_balance');
    Route::get('/user/destroy/{id}', [AdminEmployeeController::class, 'destroy'])->name('admin.user.destroy');

    // 12-Digit Number Generator Routes
    Route::get('/card-numbers', [AdminCardNumberController::class, 'index'])->name('admin.card_numbers.index');
    Route::post('/card-numbers/store', [AdminCardNumberController::class, 'store'])->name('admin.card_numbers.store');
    Route::post('/card-numbers/update/{id}', [AdminCardNumberController::class, 'update'])->name('admin.card_numbers.update');
    Route::get('/card-numbers/destroy/{id}', [AdminCardNumberController::class, 'destroy'])->name('admin.card_numbers.destroy');

    Route::get('/create-employee/', [AdminEmployeeController::class, 'index'])->name('admin.employee.index');
    Route::post('/create-employee/post', [AdminEmployeeController::class, 'store'])->name('admin.employee.post');
    Route::post('/create-employee/destroy/{id}', [AdminEmployeeController::class, 'destroy'])->name('admin.employee.destroy');
    Route::get('/employee/edit/{id}', [AdminEmployeeController::class, 'Edit'])->name('admin.employee.edit');
    Route::post('/employee/edit/', [AdminEmployeeController::class, 'EditPost'])->name('admin.employee.edit.post');
    Route::get('/employee/view/{id}', [AdminEmployeeController::class, 'ViewEmployee'])->name('admin.employee.view');
    Route::get('/employee/referal/view/{id}', [AdminEmployeeController::class, 'ViewReferalUser'])->name('admin.employee.referaluser');
    Route::get('/employee/permissions/{id}', [AdminEmployeeController::class, 'managePermissions'])->name('admin.employee.permissions');
    Route::post('/employee/permissions/update/{id}', [AdminEmployeeController::class, 'updatePermissions'])->name('admin.employee.permissions.update');

    // Marketing Agent Live Stock & Ledger Routes
    Route::get('/agent-ledger', [AdminAgentLedgerController::class, 'index'])->name('admin.agent_ledger.index');
    Route::get('/agent-ledger/view/{agent_id}', [AdminAgentLedgerController::class, 'show'])->name('admin.agent_ledger.show');
    Route::post('/agent-ledger/allocate', [AdminAgentLedgerController::class, 'allocateStock'])->name('admin.agent_ledger.allocate');



    Route::get('/setting', [SiteSettingController::class, 'index'])->name('setting.index');
    Route::post('/setting/update', [SiteSettingController::class, 'update'])->name('setting.update');
    Route::get('/setting/slider', [SiteSettingController::class, 'SliderSetting'])->name('setting.slider');
    Route::post('/setting/slider/post', [SiteSettingController::class, 'SliderSettingPost'])->name('setting.slider.post');
    Route::get('/setting/slider/delete/{num}', [SiteSettingController::class, 'SliderDelete'])->name('setting.slider.delete');
    Route::get('/setting/notice', [SiteSettingController::class, 'NoticeSetting'])->name('setting.notice');
    Route::post('/setting/notice/post', [SiteSettingController::class, 'NoticeSettingPost'])->name('setting.notice.post');
    Route::get('/setting/notice/delete', [SiteSettingController::class, 'NoticeDelete'])->name('setting.notice.delete');
    Route::get('/setting/offer-banner', [SiteSettingController::class, 'OfferBannerSetting'])->name('setting.offer_banner');
    Route::post('/setting/offer-banner/post', [SiteSettingController::class, 'OfferBannerPost'])->name('setting.offer_banner.post');
    Route::get('/setting/offer-banner/delete', [SiteSettingController::class, 'OfferBannerDelete'])->name('setting.offer_banner.delete');

    // Gallery Manager Routes
    Route::get('/gallery-manager', [\App\Http\Controllers\Admin\GalleryController::class, 'index'])->name('admin.gallery.index');
    Route::post('/gallery-manager/store', [\App\Http\Controllers\Admin\GalleryController::class, 'store'])->name('admin.gallery.store');
    Route::post('/gallery-manager/status/{id}', [\App\Http\Controllers\Admin\GalleryController::class, 'status'])->name('admin.gallery.status');
    Route::get('/gallery-manager/destroy/{id}', [\App\Http\Controllers\Admin\GalleryController::class, 'destroy'])->name('admin.gallery.destroy');

    // Blog Category Management Routes
    Route::get('/blog-categories', [\App\Http\Controllers\Admin\AdminBlogCategoryController::class, 'index'])->name('admin.blog_categories.index');
    Route::post('/blog-categories/store', [\App\Http\Controllers\Admin\AdminBlogCategoryController::class, 'store'])->name('admin.blog_categories.store');
    Route::post('/blog-categories/update/{id}', [\App\Http\Controllers\Admin\AdminBlogCategoryController::class, 'update'])->name('admin.blog_categories.update');
    Route::post('/blog-categories/toggle-status/{id}', [\App\Http\Controllers\Admin\AdminBlogCategoryController::class, 'toggleStatus'])->name('admin.blog_categories.toggle_status');
    Route::get('/blog-categories/destroy/{id}', [\App\Http\Controllers\Admin\AdminBlogCategoryController::class, 'destroy'])->name('admin.blog_categories.destroy');

    // Blog Management Routes
    Route::get('/blogs', [\App\Http\Controllers\Admin\AdminBlogController::class, 'index'])->name('admin.blogs.index');
    Route::get('/blogs/create', [\App\Http\Controllers\Admin\AdminBlogController::class, 'create'])->name('admin.blogs.create');
    Route::post('/blogs/store', [\App\Http\Controllers\Admin\AdminBlogController::class, 'store'])->name('admin.blogs.store');
    Route::get('/blogs/edit/{id}', [\App\Http\Controllers\Admin\AdminBlogController::class, 'edit'])->name('admin.blogs.edit');
    Route::post('/blogs/update/{id}', [\App\Http\Controllers\Admin\AdminBlogController::class, 'update'])->name('admin.blogs.update');
    Route::post('/blogs/toggle-status/{id}', [\App\Http\Controllers\Admin\AdminBlogController::class, 'toggleStatus'])->name('admin.blogs.toggle_status');
    Route::get('/blogs/destroy/{id}', [\App\Http\Controllers\Admin\AdminBlogController::class, 'destroy'])->name('admin.blogs.destroy');

    // Business Applications Management (Investor, Wholesale, Franchise, Umrah Haj)
    Route::get('/business-applications', [\App\Http\Controllers\Admin\BusinessApplicationController::class, 'index'])->name('admin.business_applications.index');
    Route::get('/business-applications/{id}', [\App\Http\Controllers\Admin\BusinessApplicationController::class, 'show'])->name('admin.business_applications.show');
    Route::post('/business-applications/status/{id}', [\App\Http\Controllers\Admin\BusinessApplicationController::class, 'updateStatus'])->name('admin.business_applications.update_status');
    Route::delete('/business-applications/{id}', [\App\Http\Controllers\Admin\BusinessApplicationController::class, 'destroy'])->name('admin.business_applications.destroy');

    // 9-Sector Investor Portfolio & Profit Payout Management (Head Office Entry Modules)
    Route::get('/sector-investors', [\App\Http\Controllers\Admin\SectorInvestorController::class, 'index'])->name('admin.sector_investors.index');
    Route::post('/sector-investors/store', [\App\Http\Controllers\Admin\SectorInvestorController::class, 'store'])->name('admin.sector_investors.store');
    Route::put('/sector-investors/update/{id}', [\App\Http\Controllers\Admin\SectorInvestorController::class, 'update'])->name('admin.sector_investors.update');
    Route::delete('/sector-investors/destroy/{id}', [\App\Http\Controllers\Admin\SectorInvestorController::class, 'destroy'])->name('admin.sector_investors.destroy');
    Route::get('/sector-investors/{id}/payouts', [\App\Http\Controllers\Admin\SectorInvestorController::class, 'payoutsJson'])->name('admin.sector_investors.payouts');
    Route::post('/sector-investors/{id}/payouts/store', [\App\Http\Controllers\Admin\SectorInvestorController::class, 'storePayout'])->name('admin.sector_investors.payouts.store');
    Route::delete('/sector-investors/payouts/destroy/{payoutId}', [\App\Http\Controllers\Admin\SectorInvestorController::class, 'destroyPayout'])->name('admin.sector_investors.payouts.destroy');
    Route::get('/sector-investors/{sectorSlug}', [\App\Http\Controllers\Admin\SectorInvestorController::class, 'index'])->name('admin.sector_investors.sector');

    // Land Buy & Sell Requests Management (Buyers & Sellers from Website & App)
    Route::get('/land-trade-requests', [\App\Http\Controllers\Admin\LandTradeRequestController::class, 'index'])->name('admin.land_trade.index');
    Route::post('/land-trade-requests/status/{id}', [\App\Http\Controllers\Admin\LandTradeRequestController::class, 'updateStatus'])->name('admin.land_trade.update_status');
    Route::delete('/land-trade-requests/destroy/{id}', [\App\Http\Controllers\Admin\LandTradeRequestController::class, 'destroy'])->name('admin.land_trade.destroy');

    // Unified Agent Point Master Analytics Report (Bazaar, Cash, Supplies, Land, Investments)
    Route::get('/agent-points/master-report', [\App\Http\Controllers\Admin\AdminAgentMasterReportController::class, 'index'])->name('admin.agent_master_report.index');

    // Member Card-Holder Welfare & CSR Support Applications Management
    Route::get('/member-welfare-requests', [\App\Http\Controllers\MemberWelfareController::class, 'adminIndex'])->name('admin.welfare.index');
    Route::post('/member-welfare-requests/status/{id}', [\App\Http\Controllers\MemberWelfareController::class, 'adminUpdateStatus'])->name('admin.welfare.update_status');
    Route::delete('/member-welfare-requests/destroy/{id}', [\App\Http\Controllers\MemberWelfareController::class, 'adminDestroy'])->name('admin.welfare.destroy');

    // Our Team Members Management (CEO, Manager, Salesman, Officer, Staff)
    Route::get('/team-members', [\App\Http\Controllers\Admin\TeamMemberController::class, 'index'])->name('admin.team_members.index');
    Route::post('/team-members/store', [\App\Http\Controllers\Admin\TeamMemberController::class, 'store'])->name('admin.team_members.store');
    Route::put('/team-members/update/{id}', [\App\Http\Controllers\Admin\TeamMemberController::class, 'update'])->name('admin.team_members.update');
    Route::post('/team-members/toggle/{id}', [\App\Http\Controllers\Admin\TeamMemberController::class, 'toggleStatus'])->name('admin.team_members.toggle');
    Route::delete('/team-members/destroy/{id}', [\App\Http\Controllers\Admin\TeamMemberController::class, 'destroy'])->name('admin.team_members.destroy');

    // Outlets & Showrooms Management (Our Outlets Across Bangladesh)
    Route::get('/outlets-manager', [\App\Http\Controllers\Admin\OutletManagementController::class, 'index'])->name('admin.outlets.index');
    Route::post('/outlets-manager/store', [\App\Http\Controllers\Admin\OutletManagementController::class, 'store'])->name('admin.outlets.store');
    Route::put('/outlets-manager/update/{id}', [\App\Http\Controllers\Admin\OutletManagementController::class, 'update'])->name('admin.outlets.update');
    Route::delete('/outlets-manager/destroy/{id}', [\App\Http\Controllers\Admin\OutletManagementController::class, 'destroy'])->name('admin.outlets.destroy');

    // =========================================================================
    // 🎨 Appearance & Design Studio Routes (10 Templates, Drag & Drop Builders)
    // =========================================================================
    Route::get('/appearance-studio', [UiCustomizationController::class, 'index'])->name('admin.appearance.index');
    Route::post('/appearance-studio/template/activate', [UiCustomizationController::class, 'activateTemplate'])->name('admin.appearance.template.activate');
    Route::post('/appearance-studio/sections/order', [UiCustomizationController::class, 'updateSectionsOrder'])->name('admin.appearance.sections.order');
    Route::post('/appearance-studio/sections/{id}/settings', [UiCustomizationController::class, 'updateSectionSettings'])->name('admin.appearance.sections.settings');
    Route::post('/appearance-studio/menu/order', [UiCustomizationController::class, 'updateMenuOrder'])->name('admin.appearance.menu.order');
    Route::post('/appearance-studio/menu/save-item', [UiCustomizationController::class, 'saveMenuItem'])->name('admin.appearance.menu.save_item');
    Route::delete('/appearance-studio/menu/delete-item/{id}', [UiCustomizationController::class, 'deleteMenuItem'])->name('admin.appearance.menu.delete_item');
    Route::post('/appearance-studio/save-settings', [UiCustomizationController::class, 'saveGlobalSettings'])->name('admin.appearance.save_settings');
    Route::post('/appearance-studio/rollback/{versionId}', [UiCustomizationController::class, 'rollbackVersion'])->name('admin.appearance.rollback');

    // 🎛️ UI Component Customizer (Product Card, Preloader, Buttons, Search, Live Chat)
    Route::get('/appearance-studio/components', [\App\Http\Controllers\Admin\UiComponentSettingController::class, 'index'])->name('admin.appearance.components');
    Route::post('/appearance-studio/components/save', [\App\Http\Controllers\Admin\UiComponentSettingController::class, 'saveSettings'])->name('admin.appearance.components.save');

    Route::get('/features', [AdminFeatureController::class, 'index'])->name('admin.feature.index');
    Route::post('/features/store', [AdminFeatureController::class, 'store'])->name('admin.feature.store');
    Route::get('/features/edit/{id}', [AdminFeatureController::class, 'edit'])->name('admin.feature.edit');
    Route::post('/features/update/{id}', [AdminFeatureController::class, 'update'])->name('admin.feature.update');
    Route::get('/features/delete/{id}', [AdminFeatureController::class, 'destroy'])->name('admin.feature.delete');

    Route::get('/payment-system', [AdminPaymentSystemController::class, 'index'])->name('admin.payment.index');
    Route::post('/payment-system/post', [AdminPaymentSystemController::class, 'store'])->name('admin.payment.post');
    Route::get('/payment-system/destroy/{id}', [AdminPaymentSystemController::class, 'destroy'])->name('admin.payment.destroy');

    // Agent Points (সংগ্রহ এজেন্ট পয়েন্টসমূহ) Routes
    Route::get('/agent-points', [AdminAgentPointController::class, 'index'])->name('admin.agent_points.index');
    Route::post('/agent-points/store', [AdminAgentPointController::class, 'store'])->name('admin.agent_points.store');
    Route::get('/agent-points/destroy/{id}', [AdminAgentPointController::class, 'destroy'])->name('admin.agent_points.destroy');

    // Agent Management Ecosystem (SRD Module 01, 04, 07)
    Route::get('/agents', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'index'])->name('admin.agents.index');
    Route::get('/agents/create', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'create'])->name('admin.agents.create');
    Route::post('/agents/store', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'store'])->name('admin.agents.store');
    Route::get('/agents/show/{id}', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'show'])->name('admin.agents.show');
    Route::get('/agents/edit/{id}', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'edit'])->name('admin.agents.edit');
    Route::post('/agents/update/{id}', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'update'])->name('admin.agents.update');
    Route::get('/agents/toggle/{id}', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'toggleStatus'])->name('admin.agents.toggle');
    Route::post('/agents/reset-password/{id}', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'resetPassword'])->name('admin.agents.reset_password');
    Route::get('/agents/destroy/{id}', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'destroy'])->name('admin.agents.destroy');
    Route::get('/agents/assign-cardholders', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'assignCardHoldersView'])->name('admin.agents.assign_cardholders');
    Route::post('/agents/assign-cardholders/store', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'assignCardHoldersStore'])->name('admin.agents.assign_cardholders.store');
    Route::get('/agents/supply-allocation', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'supplyAllocationView'])->name('admin.agents.supply_allocation');
    Route::post('/agents/supply-allocation/store', [\App\Http\Controllers\Admin\AdminAgentManagementController::class, 'supplyAllocationStore'])->name('admin.agents.supply_allocation.store');

    // Central Customer Distribution Monitoring System (Module 10)
    Route::get('/customer-distribution', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'dashboard'])->name('admin.distribution.dashboard');
    Route::get('/customer-distribution/point/{agent_point_id}', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'pointSummary'])->name('admin.distribution.point_summary');
    Route::get('/customer-distribution/customers', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'customerList'])->name('admin.distribution.customer_list');
    Route::get('/customer-distribution/transaction/{collection_id}', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'transactionDetails'])->name('admin.distribution.transaction_details');
    Route::get('/customer-distribution/receipt/{collection_id}', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'printReceipt'])->name('admin.distribution.receipt');
    Route::get('/customer-distribution/print-receipt/{collection_id}', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'printReceipt'])->name('admin.distribution.print_receipt');
    Route::get('/customer-distribution/daily-agent-report', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'dailyAgentReport'])->name('admin.distribution.daily_agent_report');
    Route::get('/customer-distribution/product-report', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'productReport'])->name('admin.distribution.product_report');
    Route::get('/customer-distribution/date-wise-report', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'dateWiseReport'])->name('admin.distribution.date_wise_report');
    Route::get('/customer-distribution/comparison-report', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'comparisonReport'])->name('admin.distribution.comparison_report');
    Route::get('/customer-distribution/daily-closings', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'dailyClosings'])->name('admin.distribution.daily_closings');
    Route::post('/customer-distribution/daily-closings/verify/{id}', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'verifyDailyClosing'])->name('admin.distribution.daily_closings.verify');
    Route::post('/customer-distribution/verify-closing/{id}', [\App\Http\Controllers\Admin\AdminCustomerDistributionController::class, 'verifyDailyClosing'])->name('admin.distribution.verify_daily_closing');




    Route::get('/all/withdraw', [AdminWithdrawController::class, 'index'])->name('admin.all.withdraw');
    Route::get('/all/withdraw/request', [AdminWithdrawController::class, 'WithdrawRequset'])->name('admin.all.withdraw.request');
    Route::get('/withdraw/aprove/{id}', [AdminWithdrawController::class, 'AprovedWithdraw'])->name('admin.all.withdraw.aprove');
    Route::get('/withdraw/reject/{id}', [AdminWithdrawController::class, 'RejectedWithdraw'])->name('admin.all.withdraw.reject');






    Route::get('/stocks', [AdminStockController::class, 'index'])->name('admin.stock.index');
    Route::post('/stock/post', [AdminStockController::class, 'store'])->name('admin.stock.post');
    Route::get('/stock-presets', [AdminStockPresetController::class, 'index'])->name('admin.stock_preset.index');
    Route::post('/stock-presets/store', [AdminStockPresetController::class, 'store'])->name('admin.stock_preset.store');
    Route::get('/stock-presets/edit/{id}', [AdminStockPresetController::class, 'edit'])->name('admin.stock_preset.edit');
    Route::post('/stock-presets/update/{id}', [AdminStockPresetController::class, 'update'])->name('admin.stock_preset.update');
    Route::get('/stock-presets/destroy/{id}', [AdminStockPresetController::class, 'destroy'])->name('admin.stock_preset.destroy');
    Route::get('/stock/pricing-list', [AdminStockController::class, 'list'])->name('admin.stock.list');
    Route::get('/stock/pricing/{id}', [AdminStockController::class, 'pricing'])->name('admin.stock.add.price');
    Route::post('/stock/pricing/post', [AdminStockController::class, 'pricingPost'])->name('admin.stock.pricing.post');

    Route::get('/stock/image/delete/{id}', [AdminStockController::class, 'imageDelete'])->name('admin.stock.image.delete');



    Route::get('/stock/allStock', [AdminStockController::class, 'allStock'])->name('admin.stock.allStock');
    Route::get('/stock/detials/{id}', [AdminStockController::class, 'adminStockDetials'])->name('admin.stock.detials');
    Route::get('/stock/edit/{id}', [AdminStockController::class, 'adminStockEdit'])->name('admin.stock.edit');
    Route::post('/stock/edit/post/{id}', [AdminStockController::class, 'adminStockEditPost'])->name('admin.stock.edit.post');
    Route::get('/stock/delete/{id}', [AdminStockController::class, 'stockDelete'])->name('admin.stock.delete');


    Route::get('/buy-request-stock/list', [AdminStockController::class, 'ByuRequestList'])->name('admin.stock.buyrequest.list');
    Route::get('/buy-request-stock/aproved/{id}', [AdminStockController::class, 'ByuRequestAproved'])->name('admin.stock.buyrequest.aproved');
    Route::get('/buy-request-stock/rejected/{id}', [AdminStockController::class, 'ByuRequestrejected'])->name('admin.stock.buyrequest.rejected');
    Route::get('/buy-stock/list', [AdminStockController::class, 'ByuList'])->name('admin.buy.stock.list');

    Route::get('/sell-request-stock/list', [AdminStockController::class, 'SellRequestList'])->name('admin.stock.sellrequest.list');
    Route::get('/sell-request-stock/aproved/{id}', [AdminStockController::class, 'SellRequestAproved'])->name('admin.stock.sellrequest.aproved');
    Route::get('/sell-request-stock/rejected/{id}', [AdminStockController::class, 'SellRequestRejected'])->name('admin.stock.sellrequest.rejected');
    Route::get('/sell-stock/list', [AdminStockController::class, 'SellList'])->name('admin.sell.stock.list');

    // Monthly Bazaar Admin Routes
    Route::get('/monthly-bazaar', [AdminMonthlyBazaarController::class, 'index'])->name('admin.monthly_bazaar.index');
    Route::post('/monthly-bazaar/settings', [AdminMonthlyBazaarController::class, 'saveSettings'])->name('admin.monthly_bazaar.settings');
    Route::post('/monthly-bazaar/store', [AdminMonthlyBazaarController::class, 'store'])->name('admin.monthly_bazaar.store');
    Route::get('/monthly-bazaar/edit/{id}', [AdminMonthlyBazaarController::class, 'edit'])->name('admin.monthly_bazaar.edit');
    Route::post('/monthly-bazaar/update/{id}', [AdminMonthlyBazaarController::class, 'update'])->name('admin.monthly_bazaar.update');
    Route::get('/monthly-bazaar/destroy/{id}', [AdminMonthlyBazaarController::class, 'destroy'])->name('admin.monthly_bazaar.destroy');

    Route::get('/monthly-bazaar/orders', [AdminMonthlyBazaarController::class, 'orders'])->name('admin.monthly_bazaar.orders');
    Route::get('/monthly-bazaar/order/approve/{id}', [AdminMonthlyBazaarController::class, 'approveOrder'])->name('admin.monthly_bazaar.order.approve');
    Route::get('/monthly-bazaar/order/reject/{id}', [AdminMonthlyBazaarController::class, 'rejectOrder'])->name('admin.monthly_bazaar.order.reject');
    Route::post('/monthly-bazaar/order/update-allocation/{id}', [AdminMonthlyBazaarController::class, 'updateAllocation'])->name('admin.monthly_bazaar.order.update_allocation');
    Route::get('/monthly-bazaar/distribution-reports', [AdminMonthlyBazaarController::class, 'distributionReports'])->name('admin.monthly_bazaar.distribution_reports');

    // Deposit System Admin Routes
    Route::get('/deposits', [AdminDepositController::class, 'index'])->name('admin.deposit.index');
    Route::get('/deposit/approve/{id}', [AdminDepositController::class, 'approve'])->name('admin.deposit.approve');
    Route::get('/deposit/reject/{id}', [AdminDepositController::class, 'reject'])->name('admin.deposit.reject');

    // Admin Reports & Analytics Routes
    Route::get('/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');

    // Supplier Management Admin Routes
    Route::get('/suppliers', [AdminSupplierController::class, 'index'])->name('admin.suppliers.index');
    Route::get('/suppliers/create', [AdminSupplierController::class, 'create'])->name('admin.suppliers.create');
    Route::post('/suppliers/store', [AdminSupplierController::class, 'store'])->name('admin.suppliers.store');
    Route::get('/suppliers/show/{id}', [AdminSupplierController::class, 'show'])->name('admin.suppliers.show');
    Route::get('/suppliers/verify-supplies', [AdminSupplierController::class, 'pendingSupplies'])->name('admin.suppliers.pending_supplies');
    Route::get('/suppliers/supply/approve/{id}', [AdminSupplierController::class, 'approveSupply'])->name('admin.suppliers.supply.approve');
    Route::post('/suppliers/supply/dispatch-agent/{id}', [AdminSupplierController::class, 'dispatchToAgent'])->name('admin.suppliers.supply.dispatch_agent');
    Route::get('/suppliers/supply/reject/{id}', [AdminSupplierController::class, 'rejectSupply'])->name('admin.suppliers.supply.reject');
    Route::post('/suppliers/supply/reject-post/{id}', [AdminSupplierController::class, 'rejectSupply'])->name('admin.suppliers.supply.reject_post');
    Route::post('/suppliers/payment/store', [AdminSupplierController::class, 'storePayment'])->name('admin.suppliers.payment.store');
    Route::get('/suppliers/payment/receipt/{payment_id}', [AdminSupplierController::class, 'printReceipt'])->name('admin.suppliers.receipt.print');
    Route::get('/suppliers/reports', [AdminSupplierController::class, 'reports'])->name('admin.suppliers.reports');
    Route::get('/suppliers/statement/print/{id}', [AdminSupplierController::class, 'printStatement'])->name('admin.suppliers.statement.print');
    Route::get('/suppliers/invoice/print/{id}', [AdminSupplierController::class, 'printInvoice'])->name('admin.suppliers.invoice.print');

    // Central Monthly Market Request & Distribution Admin Routes (SRD Modules 02, 03, 04)
    Route::prefix('monthly-market')->name('admin.monthly_market.')->group(function () {
        Route::get('/requests', [AdminMonthlyMarketRequestController::class, 'index'])->name('requests');
        Route::get('/request/details/{id}', [AdminMonthlyMarketRequestController::class, 'show'])->name('request_details');
        Route::get('/request/approve/{id}', [AdminMonthlyMarketRequestController::class, 'approve'])->name('approve');
        Route::post('/request/reject/{id}', [AdminMonthlyMarketRequestController::class, 'reject'])->name('reject');
        Route::post('/request/update-items/{id}', [AdminMonthlyMarketRequestController::class, 'updateItems'])->name('update_items');
        Route::get('/demand-analysis', [AdminMonthlyMarketRequestController::class, 'demandAnalysis'])->name('demand_analysis');
        Route::get('/allocations', [AdminMonthlyMarketRequestController::class, 'allocations'])->name('allocations');
        Route::post('/allocations/store', [AdminMonthlyMarketRequestController::class, 'storeAllocation'])->name('store_allocation');
        Route::get('/dispatches', [AdminMonthlyMarketRequestController::class, 'dispatches'])->name('dispatches');
        Route::post('/dispatches/store', [AdminMonthlyMarketRequestController::class, 'storeDispatch'])->name('store_dispatch');
        Route::get('/dispatch/print/{id}', [AdminMonthlyMarketRequestController::class, 'printDispatch'])->name('dispatch.print');
        Route::post('/dispatch/receive/{id}', [AdminMonthlyMarketRequestController::class, 'receiveDispatch'])->name('dispatch.receive');
        Route::post('/collection/confirm', [AdminMonthlyMarketRequestController::class, 'confirmCollection'])->name('collection.confirm');
        Route::get('/comprehensive-reports', [AdminMonthlyMarketRequestController::class, 'comprehensiveReports'])->name('reports');
    });

    // Our Packages Admin Routes
    Route::get('/our-packages', [AdminOurPackageController::class, 'index'])->name('admin.our_packages.index');
    Route::post('/our-packages/store', [AdminOurPackageController::class, 'store'])->name('admin.our_packages.store');
    Route::get('/our-packages/edit/{id}', [AdminOurPackageController::class, 'edit'])->name('admin.our_packages.edit');
    Route::post('/our-packages/update/{id}', [AdminOurPackageController::class, 'update'])->name('admin.our_packages.update');
    Route::get('/our-packages/destroy/{id}', [AdminOurPackageController::class, 'destroy'])->name('admin.our_packages.destroy');

    // Card Benefits Admin Routes
    Route::get('/card-benefits', [AdminCardBenefitController::class, 'index'])->name('admin.card_benefits.index');
    Route::post('/card-benefits/store', [AdminCardBenefitController::class, 'store'])->name('admin.card_benefits.store');
    Route::get('/card-benefits/edit/{id}', [AdminCardBenefitController::class, 'edit'])->name('admin.card_benefits.edit');
    Route::post('/card-benefits/update/{id}', [AdminCardBenefitController::class, 'update'])->name('admin.card_benefits.update');
    Route::get('/card-benefits/destroy/{id}', [AdminCardBenefitController::class, 'destroy'])->name('admin.card_benefits.delete');
    Route::post('/card-benefits/toggle-status/{id}', [AdminCardBenefitController::class, 'toggleStatus'])->name('admin.card_benefits.toggle_status');

    // Our Videos Admin Routes
    Route::get('/our-videos', [\App\Http\Controllers\Admin\AdminOurVideoController::class, 'index'])->name('admin.our_videos.index');
    Route::get('/our-videos/create', [\App\Http\Controllers\Admin\AdminOurVideoController::class, 'create'])->name('admin.our_videos.create');
    Route::post('/our-videos/store', [\App\Http\Controllers\Admin\AdminOurVideoController::class, 'store'])->name('admin.our_videos.store');
    Route::get('/our-videos/edit/{id}', [\App\Http\Controllers\Admin\AdminOurVideoController::class, 'edit'])->name('admin.our_videos.edit');
    Route::post('/our-videos/update/{id}', [\App\Http\Controllers\Admin\AdminOurVideoController::class, 'update'])->name('admin.our_videos.update');
    Route::get('/our-videos/destroy/{id}', [\App\Http\Controllers\Admin\AdminOurVideoController::class, 'destroy'])->name('admin.our_videos.destroy');
    Route::post('/our-videos/toggle-status/{id}', [\App\Http\Controllers\Admin\AdminOurVideoController::class, 'toggleStatus'])->name('admin.our_videos.toggle_status');

    // Admin Live Chat Support Hub Routes
    Route::get('/chat-support', [\App\Http\Controllers\ChatController::class, 'adminIndex'])->name('admin.chat.index');
    Route::get('/chat-support/sessions-json', [\App\Http\Controllers\ChatController::class, 'adminFetchSessions'])->name('admin.chat.sessions_json');
    Route::get('/chat-support/session/{sessionId}', [\App\Http\Controllers\ChatController::class, 'adminFetchSession'])->name('admin.chat.session');
    Route::post('/chat-support/reply', [\App\Http\Controllers\ChatController::class, 'adminSendReply'])->name('admin.chat.reply');

    // Admin Contact Messages Routes
    Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])->name('admin.contact_messages.index');
    Route::get('/contact-messages/show/{id}', [AdminContactMessageController::class, 'show'])->name('admin.contact_messages.show');
    Route::post('/contact-messages/update/{id}', [AdminContactMessageController::class, 'update'])->name('admin.contact_messages.update');
    Route::get('/contact-messages/destroy/{id}', [AdminContactMessageController::class, 'destroy'])->name('admin.contact_messages.destroy');

    // Admin Full HRM (Human Resource Management) System Routes
    Route::group(['prefix' => 'hrm'], function () {
        Route::get('/dashboard', [HrmDashboardController::class, 'index'])->name('admin.hrm.dashboard');

        // Departments
        Route::get('/departments', [HrmDepartmentController::class, 'index'])->name('admin.hrm.departments.index');
        Route::post('/departments/store', [HrmDepartmentController::class, 'store'])->name('admin.hrm.departments.store');
        Route::put('/departments/update/{id}', [HrmDepartmentController::class, 'update'])->name('admin.hrm.departments.update');
        Route::delete('/departments/destroy/{id}', [HrmDepartmentController::class, 'destroy'])->name('admin.hrm.departments.destroy');

        // Designations
        Route::get('/designations', [HrmDesignationController::class, 'index'])->name('admin.hrm.designations.index');
        Route::post('/designations/store', [HrmDesignationController::class, 'store'])->name('admin.hrm.designations.store');
        Route::put('/designations/update/{id}', [HrmDesignationController::class, 'update'])->name('admin.hrm.designations.update');
        Route::delete('/designations/destroy/{id}', [HrmDesignationController::class, 'destroy'])->name('admin.hrm.designations.destroy');

        // Branches
        Route::get('/branches', [HrmBranchController::class, 'index'])->name('admin.hrm.branches.index');
        Route::post('/branches/store', [HrmBranchController::class, 'store'])->name('admin.hrm.branches.store');
        Route::put('/branches/update/{id}', [HrmBranchController::class, 'update'])->name('admin.hrm.branches.update');
        Route::delete('/branches/destroy/{id}', [HrmBranchController::class, 'destroy'])->name('admin.hrm.branches.destroy');

        // Shifts
        Route::get('/shifts', [HrmShiftController::class, 'index'])->name('admin.hrm.shifts.index');
        Route::post('/shifts/store', [HrmShiftController::class, 'store'])->name('admin.hrm.shifts.store');
        Route::put('/shifts/update/{id}', [HrmShiftController::class, 'update'])->name('admin.hrm.shifts.update');
        Route::delete('/shifts/destroy/{id}', [HrmShiftController::class, 'destroy'])->name('admin.hrm.shifts.destroy');

        // Holidays
        Route::get('/holidays', [HrmHolidayController::class, 'index'])->name('admin.hrm.holidays.index');
        Route::post('/holidays/store', [HrmHolidayController::class, 'store'])->name('admin.hrm.holidays.store');
        Route::put('/holidays/update/{id}', [HrmHolidayController::class, 'update'])->name('admin.hrm.holidays.update');
        Route::delete('/holidays/destroy/{id}', [HrmHolidayController::class, 'destroy'])->name('admin.hrm.holidays.destroy');

        // Employees
        Route::get('/employees', [HrmEmployeeManagementController::class, 'index'])->name('admin.hrm.employees.index');
        Route::post('/employees/store', [HrmEmployeeManagementController::class, 'store'])->name('admin.hrm.employees.store');
        Route::get('/employees/show/{id}', [HrmEmployeeManagementController::class, 'show'])->name('admin.hrm.employees.show');
        Route::put('/employees/update-profile/{id}', [HrmEmployeeManagementController::class, 'updateProfile'])->name('admin.hrm.employees.update_profile');

        // Attendance
        Route::get('/attendance', [HrmAttendanceController::class, 'index'])->name('admin.hrm.attendance.index');
        Route::post('/attendance/store', [HrmAttendanceController::class, 'store'])->name('admin.hrm.attendance.store');

        // Leave
        Route::get('/leave', [HrmLeaveController::class, 'index'])->name('admin.hrm.leave.index');
        Route::post('/leave/store-type', [HrmLeaveController::class, 'storeType'])->name('admin.hrm.leave.store_type');
        Route::put('/leave/update-status/{id}', [HrmLeaveController::class, 'updateStatus'])->name('admin.hrm.leave.update_status');

        // Payroll
        Route::get('/payroll', [HrmPayrollController::class, 'index'])->name('admin.hrm.payroll.index');
        Route::post('/payroll/generate', [HrmPayrollController::class, 'generatePayroll'])->name('admin.hrm.payroll.generate');
        Route::put('/payroll/mark-paid/{itemId}', [HrmPayrollController::class, 'markPaid'])->name('admin.hrm.payroll.mark_paid');
        Route::get('/payroll/payslip/{itemId}', [HrmPayrollController::class, 'showPayslip'])->name('admin.hrm.payroll.payslip');

        // Loans & Advance
        Route::get('/loans', [HrmLoanAdvanceController::class, 'index'])->name('admin.hrm.loans.index');
        Route::post('/loans/store-loan', [HrmLoanAdvanceController::class, 'storeLoan'])->name('admin.hrm.loans.store_loan');
        Route::post('/loans/store-advance', [HrmLoanAdvanceController::class, 'storeAdvance'])->name('admin.hrm.loans.store_advance');

        // Recruitment
        Route::get('/recruitment', [HrmRecruitmentController::class, 'index'])->name('admin.hrm.recruitment.index');
        Route::post('/recruitment/store-job', [HrmRecruitmentController::class, 'storeJob'])->name('admin.hrm.recruitment.store_job');
        Route::get('/recruitment/applicants/{jobId}', [HrmRecruitmentController::class, 'applicants'])->name('admin.hrm.recruitment.applicants');
        Route::put('/recruitment/update-applicant-status/{applicantId}', [HrmRecruitmentController::class, 'updateApplicantStatus'])->name('admin.hrm.recruitment.update_applicant_status');

        // Performance
        Route::get('/performance', [HrmPerformanceController::class, 'index'])->name('admin.hrm.performance.index');
        Route::post('/performance/store', [HrmPerformanceController::class, 'store'])->name('admin.hrm.performance.store');

        // Company Assets
        Route::get('/assets', [HrmAssetController::class, 'index'])->name('admin.hrm.assets.index');
        Route::post('/assets/store', [HrmAssetController::class, 'store'])->name('admin.hrm.assets.store');
        Route::put('/assets/assign/{id}', [HrmAssetController::class, 'assign'])->name('admin.hrm.assets.assign');

        // Announcements
        Route::get('/announcements', [HrmAnnouncementController::class, 'index'])->name('admin.hrm.announcements.index');
        Route::post('/announcements/store', [HrmAnnouncementController::class, 'store'])->name('admin.hrm.announcements.store');

        // Reports
        Route::get('/reports', [HrmReportController::class, 'index'])->name('admin.hrm.reports.index');
    });

    // Admin Career Applications Management
    Route::get('/career-applications', [\App\Http\Controllers\Admin\AdminCareerApplicationController::class, 'index'])->name('admin.career.index');
    Route::get('/career-applications/{id}', [\App\Http\Controllers\Admin\AdminCareerApplicationController::class, 'show'])->name('admin.career.show');
    Route::post('/career-applications/status/{id}', [\App\Http\Controllers\Admin\AdminCareerApplicationController::class, 'updateStatus'])->name('admin.career.status');
    Route::delete('/career-applications/destroy/{id}', [\App\Http\Controllers\Admin\AdminCareerApplicationController::class, 'destroy'])->name('admin.career.destroy');

});

// Public Live Chat & AI Bot API Routes
Route::post('/chat/fetch', [\App\Http\Controllers\ChatController::class, 'fetchMessages'])->name('chat.fetch');
Route::post('/chat/send', [\App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');

// Supplier Portal Routes
Route::group(['prefix' => 'supplier', 'middleware' => 'SupplierChecker'], function () {
    Route::get('/dashboard', [SupplierSupplyController::class, 'dashboard'])->name('supplier.dashboard');
    Route::get('/supplies', [SupplierSupplyController::class, 'index'])->name('supplier.supplies.index');
    Route::get('/supplies/create', [SupplierSupplyController::class, 'create'])->name('supplier.supplies.create');
    Route::post('/supplies/store', [SupplierSupplyController::class, 'store'])->name('supplier.supplies.store');
    Route::get('/statement', [SupplierSupplyController::class, 'statement'])->name('supplier.statement');
    Route::get('/invoice/print/{id}', [SupplierSupplyController::class, 'printInvoice'])->name('supplier.invoice.print');
});

// Agent Dedicated Portal Routes (SRD Module 02, 04, 05, 06)
Route::group(['prefix' => 'agent', 'middleware' => ['auth', 'AgentChecker'], 'as' => 'agent.'], function () {
    Route::get('/dashboard', [\App\Http\Controllers\Agent\AgentPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/stock/incoming', [\App\Http\Controllers\Agent\AgentPortalController::class, 'incomingStock'])->name('stock.incoming');
    Route::post('/stock/receive/{dispatch_id}', [\App\Http\Controllers\Agent\AgentPortalController::class, 'confirmReceive'])->name('stock.receive');
    Route::get('/inventory', [\App\Http\Controllers\Agent\AgentPortalController::class, 'inventory'])->name('inventory');
    Route::get('/stock/ledger', [\App\Http\Controllers\Agent\AgentPortalController::class, 'stockLedger'])->name('stock.ledger');
    Route::get('/orders', [\App\Http\Controllers\Agent\AgentPortalController::class, 'orders'])->name('orders');
    Route::post('/orders/process/{order_id}', [\App\Http\Controllers\Agent\AgentPortalController::class, 'processOrder'])->name('orders.process');
    Route::post('/orders/delivery/{order_id}', [\App\Http\Controllers\Agent\AgentPortalController::class, 'confirmDelivery'])->name('orders.delivery');
    Route::post('/bazaar-orders/accept/{order_id}', [\App\Http\Controllers\Agent\AgentPortalController::class, 'acceptBazaarOrder'])->name('bazaar_orders.accept');
    Route::post('/bazaar-orders/deliver/{order_id}', [\App\Http\Controllers\Agent\AgentPortalController::class, 'deliverBazaarOrder'])->name('bazaar_orders.deliver');

    // Customer-wise Product Collection & Daily Distribution (Module 09)
    Route::post('/distribution/verify-customer', [\App\Http\Controllers\Agent\AgentCustomerDistributionController::class, 'verifyCustomer'])->name('distribution.verify_customer');
    Route::get('/distribution/entry', [\App\Http\Controllers\Agent\AgentCustomerDistributionController::class, 'collectionEntryView'])->name('distribution.entry');
    Route::post('/distribution/store', [\App\Http\Controllers\Agent\AgentCustomerDistributionController::class, 'storeCollection'])->name('distribution.store');
    Route::get('/distribution/receipt/{id}', [\App\Http\Controllers\Agent\AgentCustomerDistributionController::class, 'printReceipt'])->name('distribution.receipt');
    Route::get('/distribution/daily-register', [\App\Http\Controllers\Agent\AgentCustomerDistributionController::class, 'dailyRegister'])->name('distribution.daily_register');
    Route::get('/distribution/product-report', [\App\Http\Controllers\Agent\AgentCustomerDistributionController::class, 'productDistributionReport'])->name('distribution.product_report');
    Route::get('/distribution/customers', [\App\Http\Controllers\Agent\AgentCustomerDistributionController::class, 'customerList'])->name('distribution.customers');
    Route::get('/distribution/customer/{user_id}/history', [\App\Http\Controllers\Agent\AgentCustomerDistributionController::class, 'customerHistory'])->name('distribution.customer.history');
    Route::get('/distribution/daily-closing', [\App\Http\Controllers\Agent\AgentCustomerDistributionController::class, 'dailyClosing'])->name('distribution.daily_closing');
    Route::post('/distribution/daily-closing/store', [\App\Http\Controllers\Agent\AgentCustomerDistributionController::class, 'storeDailyClosing'])->name('distribution.daily_closing.store');
});






// employee Route
Route::group(['prefix' => 'employee', 'middleware' => 'EmployeeChacker'], function () {
    Route::get('/referal', [EmployeeController::class, 'Referal'])->name('my.referal');
    Route::get('/profile/business', [EmployeeController::class, 'profileBusiness'])->name('profile.business');
    Route::post('/profile/business/submit', [EmployeeController::class, 'profileBusinessSubmit'])->name('profile.business.submit');

    // Marketing Agent Live Stock & Ledger Employee Routes
    Route::get('/stock-ledger', [EmployeeStockLedgerController::class, 'index'])->name('employee.stock_ledger.index');
    Route::post('/stock-ledger/sell', [EmployeeStockLedgerController::class, 'sellStock'])->name('employee.stock_ledger.sell');
});





// user Route
Route::group(['prefix' => 'user', 'middleware' => 'UserChacker'], function () {
    Route::get('/stock', [UserStockController::class, 'index'])->name('stock.index');
    Route::get('/show/stock/{id}', [UserStockController::class, 'show'])->name('stock.detials');
    Route::get('/stock/details/{id}', [UserStockController::class, 'show'])->name('stock.details');
    Route::get('/sell-stock-list', [UserStockController::class, 'userSellStockList'])->name('usersellstocklist');
    Route::get('/buy-stock-list', [UserStockController::class, 'userBuyStockList'])->name('userbuystocklist');
    Route::get('/stock/sell-request/{id}', [UserStockController::class, 'SellRequest'])->name('user.stock.sell.request');

    Route::get('/payment-system', [UserPaymentSystemController::class, 'index'])->name('payment.index');
    Route::post('/payment-system/post', [UserPaymentSystemController::class, 'store'])->name('payment.post');
    Route::get('/payment-system/destroy/{id}', [UserPaymentSystemController::class, 'destroy'])->name('payment.destroy');

    Route::get('/cart', [UserCartController::class, 'index'])->name('my.cart');
    Route::get('/cart/count', [UserCartController::class, 'getCartCount'])->name('my.cart.count');
    Route::get('/add/cart/{id}', [UserCartController::class, 'AddCart'])->name('my.cart.add');
    Route::get('/remove/cart/{id}', [UserCartController::class, 'removeCartItem'])->name('my.cart.remove');

    Route::post('/cart/post', [UserCartController::class, 'CartPost'])->name('my.cart.post');


    Route::get('/withdraw', [WithdrawController::class, 'index'])->name('withdraw.index');
    Route::get('/withdraw/request', [WithdrawController::class, 'create'])->name('withdraw.form');
    Route::post('/withdraw', [WithdrawController::class, 'store'])->name('withdraw.post');
    Route::get('/withdraw/destroy/{id}', [WithdrawController::class, 'destroy'])->name('user.withdraw.destroy');

    // Monthly Bazaar User Routes
    Route::get('/monthly-bazaar', [UserMonthlyBazaarController::class, 'index'])->name('user.monthly_bazaar.index');
    Route::post('/monthly-bazaar/order', [UserMonthlyBazaarController::class, 'storeOrder'])->name('user.monthly_bazaar.order.post');
    Route::get('/monthly-bazaar/my-orders', [UserMonthlyBazaarController::class, 'myOrders'])->name('user.monthly_bazaar.my_orders');
    Route::get('/monthly-bazaar-history', [\App\Http\Controllers\Users\UserOrderHistoryController::class, 'monthlyBazaarHistory'])->name('user.monthly_bazaar.history');
    Route::get('/shop-orders', [\App\Http\Controllers\Users\UserOrderHistoryController::class, 'shopOrders'])->name('user.shop_orders.index');
    Route::get('/welfare-support', [\App\Http\Controllers\MemberWelfareController::class, 'userIndex'])->name('user.welfare.index');

    // Card Holder Monthly Market Request Routes (SRD Module 02)
    Route::prefix('monthly-market')->name('user.monthly_market.')->group(function () {
        Route::get('/request', [UserMonthlyMarketRequestController::class, 'create'])->name('request');
        Route::post('/request/store', [UserMonthlyMarketRequestController::class, 'store'])->name('store');
        Route::get('/my-requests', [UserMonthlyMarketRequestController::class, 'myRequests'])->name('my_requests');
        Route::get('/slip/{id}', [UserMonthlyMarketRequestController::class, 'showSlip'])->name('slip');
    });

    // Customer Deposit & Wallet Ledger Routes
    Route::get('/deposit', [UserDepositController::class, 'index'])->name('user.deposit.index');
    Route::post('/deposit/post', [UserDepositController::class, 'store'])->name('user.deposit.post');
    Route::get('/wallet/ledger', [UserWalletController::class, 'ledger'])->name('user.wallet.ledger');

    // Customer Land & Property Routes
    Route::prefix('properties')->name('user.properties.')->group(function() {
        Route::get('/my-bookings', [\App\Http\Controllers\Users\UserPropertyController::class, 'myBookings'])->name('my_bookings');
        Route::get('/investments', [\App\Http\Controllers\Users\UserPropertyController::class, 'investments'])->name('investments');
        Route::post('/cancel-inquiry/{id}', [\App\Http\Controllers\Users\UserPropertyController::class, 'cancelInquiry'])->name('cancel_inquiry');
    });

    // User Corporate Membership, Cards, Investments & Community Routes
    Route::prefix('corporate')->name('user.corporate.')->group(function() {
        Route::get('/my-card', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'myCard'])->name('card');
        Route::get('/investments', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'myInvestments'])->name('investments');
        Route::post('/investments/withdraw', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'requestWithdrawal'])->name('investments.withdraw');
        Route::get('/shareholder-profile', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'myShareholderProfile'])->name('shareholder');
        Route::get('/partnership-profile', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'myPartnershipProfile'])->name('partnership');
        Route::get('/community', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'communityForum'])->name('community');
        Route::post('/community/post', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'storeCommunityPost'])->name('community.post');        Route::post('/community/comment/{postId}', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'storeCommunityComment'])->name('community.comment');
        Route::get('/agent-inventory', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'agentInventory'])->name('agent_inventory');
        Route::get('/provident-fund', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'myProvidentFund'])->name('provident_fund');
    });

    // Direct User Shortcuts
    Route::get('/my-card', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'myCard'])->name('user.my_card');
    Route::get('/my-investments', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'myInvestments'])->name('user.investments.my');
    Route::get('/community-forum', [\App\Http\Controllers\Users\UserCorporatePortalController::class, 'communityForum'])->name('user.community.forum');



});

Route::group(['prefix' => 'admin/corporate', 'middleware' => 'AdminCheck'], function () {
    Route::get('/board-members', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'boardMembersIndex'])->name('admin.corporate.board_members');
    Route::post('/board-members/store', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'storeBoardMember'])->name('admin.corporate.board_members.store');
    Route::post('/board-members/update/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'updateBoardMember'])->name('admin.corporate.board_members.update');
    Route::get('/board-members/destroy/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'destroyBoardMember'])->name('admin.corporate.board_members.destroy');

    Route::get('/profile-cms', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'corporateProfileCms'])->name('admin.corporate.profile_cms');
    Route::post('/profile-cms/update/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'updateProfileSection'])->name('admin.corporate.profile_cms.update');

    Route::get('/activities', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'activitiesIndex'])->name('admin.corporate.activities');
    Route::post('/activities/store', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'storeActivity'])->name('admin.corporate.activities.store');
    Route::post('/activities/update/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'updateActivity'])->name('admin.corporate.activities.update');
    Route::get('/activities/destroy/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'destroyActivity'])->name('admin.corporate.activities.destroy');

    Route::get('/sectors', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'sectorsIndex'])->name('admin.corporate.sectors');
    Route::post('/sectors/update/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'updateSector'])->name('admin.corporate.sectors.update');
    Route::get('/investment-projects', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'projectsIndex'])->name('admin.corporate.projects');
    Route::post('/investment-projects/store', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'storeProject'])->name('admin.corporate.projects.store');
    Route::post('/investment-projects/update/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'updateProject'])->name('admin.corporate.projects.update');
    Route::get('/investment-projects/destroy/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'destroyProject'])->name('admin.corporate.projects.destroy');
    Route::get('/investments', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'investmentsIndex'])->name('admin.corporate.investments');
    Route::post('/investments/status/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'updateInvestmentStatus'])->name('admin.corporate.investments.status');
    Route::post('/investments/dividend/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'declareDividend'])->name('admin.corporate.investments.dividend');
    Route::post('/investments/dividend-paid/{dividendId}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'markDividendPaid'])->name('admin.corporate.investments.dividend_paid');
    Route::get('/withdrawals', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'withdrawalsIndex'])->name('admin.corporate.withdrawals');
    Route::post('/withdrawals/status/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'updateWithdrawalStatus'])->name('admin.corporate.withdrawals.status');
    Route::get('/shareholders', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'shareholdersIndex'])->name('admin.corporate.shareholders');
    Route::post('/shareholders/store', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'storeShareholder'])->name('admin.corporate.shareholders.store');
    Route::post('/shareholders/dividend/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'declareShareDividend'])->name('admin.corporate.shareholders.dividend');
    Route::get('/partnerships', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'partnershipsIndex'])->name('admin.corporate.partnerships');
    Route::post('/partnerships/store', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'storePartnership'])->name('admin.corporate.partnerships.store');
    Route::get('/finance-dashboard', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'financeDashboard'])->name('admin.corporate.finance');
    Route::post('/finance-dashboard/entry', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'storeFinanceEntry'])->name('admin.corporate.finance.entry');
    Route::get('/agent-inventory', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'agentInventoryIndex'])->name('admin.corporate.agent_inventory');
    Route::post('/agent-inventory/store', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'storeAgentInventory'])->name('admin.corporate.agent_inventory.store');
    Route::get('/provident-fund', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'providentFundIndex'])->name('admin.corporate.provident_fund');
    Route::post('/provident-fund/store', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'storeProvidentFund'])->name('admin.corporate.provident_fund.store');
    Route::get('/notices', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'noticesIndex'])->name('admin.corporate.notices');    Route::post('/notices/store', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'storeNotice'])->name('admin.corporate.notices.store');
    Route::post('/notices/update/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'updateNotice'])->name('admin.corporate.notices.update');
    Route::get('/notices/destroy/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'destroyNotice'])->name('admin.corporate.notices.destroy');
    Route::get('/grievances', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'grievancesIndex'])->name('admin.corporate.grievances');
    Route::post('/grievances/respond/{id}', [\App\Http\Controllers\Admin\AdminCorporateManagementController::class, 'respondGrievance'])->name('admin.corporate.grievances.respond');
});
// =========================================================================
// Corporate ERP System Routes (Store, Inventory, Asset, Maintenance & Finance)
// =========================================================================
Route::group(['prefix' => 'admin/erp', 'middleware' => ['auth', 'role:super_admin,admin,managing_director,finance_admin']], function () {
    // 1. Dashboard & Company Profile
    Route::get('/dashboard', [\App\Http\Controllers\Admin\ERP\ErpDashboardController::class, 'index'])->name('admin.erp.dashboard');
    Route::get('/company-profile', [\App\Http\Controllers\Admin\ERP\ErpDashboardController::class, 'companyProfile'])->name('admin.erp.company_profile');
    Route::post('/company-profile/update', [\App\Http\Controllers\Admin\ERP\ErpDashboardController::class, 'updateCompanyProfile'])->name('admin.erp.company_profile.update');
    Route::post('/documents/store', [\App\Http\Controllers\Admin\ERP\ErpDashboardController::class, 'storeDocument'])->name('admin.erp.documents.store');

    // 2. Store & Inventory Management
    Route::get('/store/items', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'itemsIndex'])->name('admin.erp.store.items');
    Route::post('/store/items/store', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'storeItem'])->name('admin.erp.store.items.store');
    Route::post('/store/items/update/{id}', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'updateItem'])->name('admin.erp.store.items.update');
    Route::get('/store/requisitions', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'requisitionsIndex'])->name('admin.erp.store.requisitions');
    Route::post('/store/requisitions/store', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'storeRequisition'])->name('admin.erp.store.requisitions.store');
    Route::post('/store/requisitions/status/{id}', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'updateRequisitionStatus'])->name('admin.erp.store.requisitions.status');
    Route::get('/store/stock-in-out', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'stockInOutIndex'])->name('admin.erp.store.stock_in_out');
    Route::post('/store/stock-in-out/store', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'storeStockTransaction'])->name('admin.erp.store.stock_in_out.store');
    Route::get('/store/transfers-adjustments', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'transfersAdjustmentsIndex'])->name('admin.erp.store.transfers_adjustments');
    Route::get('/store/transfers', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'transfersAdjustmentsIndex'])->name('admin.erp.store.transfers');
    Route::post('/store/transfers/store', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'storeTransfer'])->name('admin.erp.store.transfers.store');
    Route::post('/store/adjustments/store', [\App\Http\Controllers\Admin\ERP\ErpStoreController::class, 'storeAdjustment'])->name('admin.erp.store.adjustments.store');

    // 3. Procurement & Purchase Orders
    Route::get('/procurement', [\App\Http\Controllers\Admin\ERP\ErpProcurementController::class, 'index'])->name('admin.erp.procurement');
    Route::get('/procurement/index', [\App\Http\Controllers\Admin\ERP\ErpProcurementController::class, 'index'])->name('admin.erp.procurement.index');
    Route::post('/procurement/supplier/store', [\App\Http\Controllers\Admin\ERP\ErpProcurementController::class, 'storeSupplier'])->name('admin.erp.procurement.supplier.store');
    Route::post('/procurement/po/store', [\App\Http\Controllers\Admin\ERP\ErpProcurementController::class, 'storePurchaseOrder'])->name('admin.erp.procurement.po.store');
    Route::post('/procurement/grn/store', [\App\Http\Controllers\Admin\ERP\ErpProcurementController::class, 'storeGrn'])->name('admin.erp.procurement.grn.store');

    // 4. Fixed Asset Management
    Route::get('/assets', [\App\Http\Controllers\Admin\ERP\ErpAssetController::class, 'assetsIndex'])->name('admin.erp.assets');
    Route::get('/assets/index', [\App\Http\Controllers\Admin\ERP\ErpAssetController::class, 'assetsIndex'])->name('admin.erp.assets.index');
    Route::post('/assets/store', [\App\Http\Controllers\Admin\ERP\ErpAssetController::class, 'storeAsset'])->name('admin.erp.assets.store');
    Route::post('/assets/update/{id}', [\App\Http\Controllers\Admin\ERP\ErpAssetController::class, 'updateAsset'])->name('admin.erp.assets.update');
    Route::get('/assets/assignments', [\App\Http\Controllers\Admin\ERP\ErpAssetController::class, 'assignmentsIndex'])->name('admin.erp.assets.assignments');
    Route::post('/assets/assignments/store', [\App\Http\Controllers\Admin\ERP\ErpAssetController::class, 'storeAssignment'])->name('admin.erp.assets.assignments.store');
    Route::post('/assets/assignments/return/{id}', [\App\Http\Controllers\Admin\ERP\ErpAssetController::class, 'returnAssignment'])->name('admin.erp.assets.assignments.return');
    Route::get('/assets/depreciation', [\App\Http\Controllers\Admin\ERP\ErpAssetController::class, 'depreciationIndex'])->name('admin.erp.assets.depreciation');
    Route::post('/assets/depreciation/calculate', [\App\Http\Controllers\Admin\ERP\ErpAssetController::class, 'calculateDepreciation'])->name('admin.erp.assets.depreciation.calculate');
    Route::post('/assets/disposal/store', [\App\Http\Controllers\Admin\ERP\ErpAssetController::class, 'storeDisposal'])->name('admin.erp.assets.disposal.store');

    // 5. Vehicle & Fleet Management
    Route::get('/vehicles', [\App\Http\Controllers\Admin\ERP\ErpVehicleController::class, 'index'])->name('admin.erp.vehicles');
    Route::get('/vehicles/index', [\App\Http\Controllers\Admin\ERP\ErpVehicleController::class, 'index'])->name('admin.erp.vehicles.index');
    Route::post('/vehicles/store', [\App\Http\Controllers\Admin\ERP\ErpVehicleController::class, 'storeVehicle'])->name('admin.erp.vehicles.store');
    Route::post('/vehicles/documents/store', [\App\Http\Controllers\Admin\ERP\ErpVehicleController::class, 'storeDocument'])->name('admin.erp.vehicles.documents.store');
    Route::get('/vehicles/trips', [\App\Http\Controllers\Admin\ERP\ErpVehicleController::class, 'tripsIndex'])->name('admin.erp.vehicles.trips');
    Route::post('/vehicles/trips/store', [\App\Http\Controllers\Admin\ERP\ErpVehicleController::class, 'storeTrip'])->name('admin.erp.vehicles.trips.store');
    Route::post('/vehicles/fuel/store', [\App\Http\Controllers\Admin\ERP\ErpVehicleController::class, 'storeFuel'])->name('admin.erp.vehicles.fuel.store');
    // 6. Maintenance & Repairs
    Route::get('/maintenance', [\App\Http\Controllers\Admin\ERP\ErpMaintenanceController::class, 'index'])->name('admin.erp.maintenance');
    Route::get('/maintenance/index', [\App\Http\Controllers\Admin\ERP\ErpMaintenanceController::class, 'index'])->name('admin.erp.maintenance.index');
    Route::post('/maintenance/request/store', [\App\Http\Controllers\Admin\ERP\ErpMaintenanceController::class, 'storeRequest'])->name('admin.erp.maintenance.request.store');
    Route::post('/maintenance/requests/store', [\App\Http\Controllers\Admin\ERP\ErpMaintenanceController::class, 'storeRequest'])->name('admin.erp.maintenance.requests.store');
    Route::post('/maintenance/request/status/{id}', [\App\Http\Controllers\Admin\ERP\ErpMaintenanceController::class, 'updateRequestStatus'])->name('admin.erp.maintenance.request.status');
    Route::post('/maintenance/requests/status/{id}', [\App\Http\Controllers\Admin\ERP\ErpMaintenanceController::class, 'updateRequestStatus'])->name('admin.erp.maintenance.requests.status');
    Route::post('/maintenance/schedule/store', [\App\Http\Controllers\Admin\ERP\ErpMaintenanceController::class, 'storeSchedule'])->name('admin.erp.maintenance.schedule.store');
    Route::post('/maintenance/schedules/store', [\App\Http\Controllers\Admin\ERP\ErpMaintenanceController::class, 'storeSchedule'])->name('admin.erp.maintenance.schedules.store');

    // 7. Bills & Invoices
    Route::get('/bills', [\App\Http\Controllers\Admin\ERP\ErpBillingController::class, 'index'])->name('admin.erp.bills');
    Route::get('/bills/index', [\App\Http\Controllers\Admin\ERP\ErpBillingController::class, 'index'])->name('admin.erp.bills.index');
    Route::get('/billing/bills', [\App\Http\Controllers\Admin\ERP\ErpBillingController::class, 'index'])->name('admin.erp.billing.bills');
    Route::post('/bills/store', [\App\Http\Controllers\Admin\ERP\ErpBillingController::class, 'storeBill'])->name('admin.erp.bills.store');
    Route::post('/billing/bills/store', [\App\Http\Controllers\Admin\ERP\ErpBillingController::class, 'storeBill'])->name('admin.erp.billing.bills.store');
    Route::post('/bills/approve/{id}', [\App\Http\Controllers\Admin\ERP\ErpBillingController::class, 'approveBill'])->name('admin.erp.bills.approve');
    Route::post('/billing/bills/approve/{id}', [\App\Http\Controllers\Admin\ERP\ErpBillingController::class, 'approveBill'])->name('admin.erp.billing.bills.approve');
    Route::post('/bills/pay/{id}', [\App\Http\Controllers\Admin\ERP\ErpBillingController::class, 'payBill'])->name('admin.erp.bills.pay');
    Route::post('/billing/bills/pay/{id}', [\App\Http\Controllers\Admin\ERP\ErpBillingController::class, 'payBill'])->name('admin.erp.billing.bills.pay');

    // 8. Vouchers (Double Entry)
    Route::get('/vouchers', [\App\Http\Controllers\Admin\ERP\ErpVoucherController::class, 'index'])->name('admin.erp.vouchers');
    Route::get('/vouchers/index', [\App\Http\Controllers\Admin\ERP\ErpVoucherController::class, 'index'])->name('admin.erp.vouchers.index');
    Route::post('/vouchers/store', [\App\Http\Controllers\Admin\ERP\ErpVoucherController::class, 'storeVoucher'])->name('admin.erp.vouchers.store');
    Route::get('/vouchers/print/{id}', [\App\Http\Controllers\Admin\ERP\ErpVoucherController::class, 'printVoucher'])->name('admin.erp.vouchers.print');

    // 9. Money Receipts & Cash Memos
    Route::get('/money-receipts', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'moneyReceiptsIndex'])->name('admin.erp.money_receipts');
    Route::get('/money-receipts/index', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'moneyReceiptsIndex'])->name('admin.erp.money_receipts.index');
    Route::get('/billing/money-receipts', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'moneyReceiptsIndex'])->name('admin.erp.billing.money_receipts');
    Route::post('/money-receipts/store', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'storeMoneyReceipt'])->name('admin.erp.money_receipts.store');
    Route::post('/billing/money-receipts/store', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'storeMoneyReceipt'])->name('admin.erp.billing.money_receipts.store');
    Route::get('/money-receipts/print/{id}', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'printMoneyReceipt'])->name('admin.erp.money_receipts.print');
    Route::get('/billing/money-receipts/print/{id}', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'printMoneyReceipt'])->name('admin.erp.billing.money_receipts.print');

    Route::get('/cash-memos', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'cashMemosIndex'])->name('admin.erp.cash_memos');
    Route::get('/cash-memos/index', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'cashMemosIndex'])->name('admin.erp.cash_memos.index');
    Route::get('/billing/cash-memos', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'cashMemosIndex'])->name('admin.erp.billing.cash_memos');
    Route::post('/cash-memos/store', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'storeCashMemo'])->name('admin.erp.cash_memos.store');
    Route::post('/billing/cash-memos/store', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'storeCashMemo'])->name('admin.erp.billing.cash_memos.store');
    Route::get('/cash-memos/print/{id}', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'printCashMemo'])->name('admin.erp.cash_memos.print');
    Route::get('/billing/cash-memos/print/{id}', [\App\Http\Controllers\Admin\ERP\ErpReceiptMemoController::class, 'printCashMemo'])->name('admin.erp.billing.cash_memos.print');

    // 10. Accounts & Finance
    Route::get('/accounts/chart-of-accounts', [\App\Http\Controllers\Admin\ERP\ErpAccountsController::class, 'chartOfAccounts'])->name('admin.erp.accounts.chart_of_accounts');
    Route::post('/accounts/chart-of-accounts/store', [\App\Http\Controllers\Admin\ERP\ErpAccountsController::class, 'storeAccount'])->name('admin.erp.accounts.chart_of_accounts.store');
    Route::get('/accounts/general-ledger', [\App\Http\Controllers\Admin\ERP\ErpAccountsController::class, 'generalLedger'])->name('admin.erp.accounts.general_ledger');
    Route::get('/accounts/cash-bank', [\App\Http\Controllers\Admin\ERP\ErpAccountsController::class, 'cashBankIndex'])->name('admin.erp.accounts.cash_bank');
    Route::post('/accounts/cash-bank/store', [\App\Http\Controllers\Admin\ERP\ErpAccountsController::class, 'storeCashBankAccount'])->name('admin.erp.accounts.cash_bank.store');
    Route::get('/accounts/trial-balance', [\App\Http\Controllers\Admin\ERP\ErpAccountsController::class, 'trialBalance'])->name('admin.erp.accounts.trial_balance');
    Route::get('/accounts/profit-and-loss', [\App\Http\Controllers\Admin\ERP\ErpAccountsController::class, 'profitAndLoss'])->name('admin.erp.accounts.profit_and_loss');
    Route::get('/accounts/balance-sheet', [\App\Http\Controllers\Admin\ERP\ErpAccountsController::class, 'balanceSheet'])->name('admin.erp.accounts.balance_sheet');

    // 11. Expenses & Budgets
    Route::get('/expenses', [\App\Http\Controllers\Admin\ERP\ErpExpenseBudgetController::class, 'expensesIndex'])->name('admin.erp.expenses');
    Route::get('/expenses/index', [\App\Http\Controllers\Admin\ERP\ErpExpenseBudgetController::class, 'expensesIndex'])->name('admin.erp.expenses.index');
    Route::post('/expenses/store', [\App\Http\Controllers\Admin\ERP\ErpExpenseBudgetController::class, 'storeExpense'])->name('admin.erp.expenses.store');
    Route::get('/budgets', [\App\Http\Controllers\Admin\ERP\ErpExpenseBudgetController::class, 'budgetsIndex'])->name('admin.erp.budgets');
    Route::get('/budgets/index', [\App\Http\Controllers\Admin\ERP\ErpExpenseBudgetController::class, 'budgetsIndex'])->name('admin.erp.budgets.index');
    Route::post('/budgets/store', [\App\Http\Controllers\Admin\ERP\ErpExpenseBudgetController::class, 'storeBudget'])->name('admin.erp.budgets.store');

    // 12. Reports & Analytics
    Route::get('/reports', [\App\Http\Controllers\Admin\ERP\ErpReportsController::class, 'index'])->name('admin.erp.reports');
    Route::get('/reports/index', [\App\Http\Controllers\Admin\ERP\ErpReportsController::class, 'index'])->name('admin.erp.reports.index');
});
// =========================================================================
// Complete Independent E-commerce Management Module Routes
// =========================================================================
Route::group(['prefix' => 'admin/ecommerce', 'middleware' => ['auth', 'role:super_admin,admin']], function () {
    // 1. Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'dashboard'])->name('admin.ecommerce.dashboard');

    // 2. Sliders
    Route::get('/sliders', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'sliders'])->name('admin.ecommerce.sliders');
    Route::post('/sliders/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'sliderStore'])->name('admin.ecommerce.sliders.store');
    Route::match(['post', 'put'], '/sliders/update/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'sliderUpdate'])->name('admin.ecommerce.sliders.update');
    Route::match(['get', 'delete'], '/sliders/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'sliderDestroy'])->name('admin.ecommerce.sliders.destroy');

    // 3. Banners
    Route::get('/banners', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'banners'])->name('admin.ecommerce.banners');
    Route::post('/banners/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'bannerStore'])->name('admin.ecommerce.banners.store');
    Route::match(['post', 'put'], '/banners/update/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'bannerUpdate'])->name('admin.ecommerce.banners.update');
    Route::match(['get', 'delete'], '/banners/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'bannerDestroy'])->name('admin.ecommerce.banners.destroy');

    // 4. Categories & Subcategories
    Route::get('/categories', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'categories'])->name('admin.ecommerce.categories');
    Route::post('/categories/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'categoryStore'])->name('admin.ecommerce.categories.store');
    Route::match(['post', 'put'], '/categories/update/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'categoryUpdate'])->name('admin.ecommerce.categories.update');
    Route::match(['get', 'delete'], '/categories/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'categoryDestroy'])->name('admin.ecommerce.categories.destroy');

    Route::get('/subcategories', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'subcategories'])->name('admin.ecommerce.subcategories');
    Route::post('/subcategories/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'subcategoryStore'])->name('admin.ecommerce.subcategories.store');
    Route::match(['post', 'put'], '/subcategories/update/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'subcategoryUpdate'])->name('admin.ecommerce.subcategories.update');
    Route::match(['get', 'delete'], '/subcategories/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'subcategoryDestroy'])->name('admin.ecommerce.subcategories.destroy');

    // 5. Brands
    Route::get('/brands', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'brands'])->name('admin.ecommerce.brands');
    Route::post('/brands/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'brandStore'])->name('admin.ecommerce.brands.store');
    Route::match(['post', 'put'], '/brands/update/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'brandUpdate'])->name('admin.ecommerce.brands.update');
    Route::match(['get', 'delete'], '/brands/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'brandDestroy'])->name('admin.ecommerce.brands.destroy');

    // 6. Attributes & Values
    Route::get('/attributes', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'attributes'])->name('admin.ecommerce.attributes');
    Route::post('/attributes/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'attributeStore'])->name('admin.ecommerce.attributes.store');
    Route::post('/attributes/values/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'attributeValueStore'])->name('admin.ecommerce.attributes.values.store');
    Route::match(['get', 'delete'], '/attributes/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'attributeDestroy'])->name('admin.ecommerce.attributes.destroy');
    Route::match(['get', 'delete'], '/attributes/values/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'attributeValueDestroy'])->name('admin.ecommerce.attributes.values.destroy');

    // 7. Products
    Route::get('/products', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'products'])->name('admin.ecommerce.products');
    Route::get('/products/create', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'productCreate'])->name('admin.ecommerce.products.create');
    Route::post('/products/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'productStore'])->name('admin.ecommerce.products.store');
    Route::get('/products/edit/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'productEdit'])->name('admin.ecommerce.products.edit');
    Route::match(['post', 'put'], '/products/update/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'productUpdate'])->name('admin.ecommerce.products.update');
    Route::match(['get', 'delete'], '/products/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'productDestroy'])->name('admin.ecommerce.products.destroy');
    Route::post('/products/quick-stock/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'productQuickStock'])->name('admin.ecommerce.products.quick_stock');

    // 8. Inventory
    Route::get('/inventory', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'inventory'])->name('admin.ecommerce.inventory');

    // 9. Combo Offers
    Route::get('/combo-offers', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'comboOffers'])->name('admin.ecommerce.combo_offers');
    Route::post('/combo-offers/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'comboOfferStore'])->name('admin.ecommerce.combo_offers.store');
    Route::get('/combo-offers/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'comboOfferDestroy'])->name('admin.ecommerce.combo_offers.destroy');

    // 10. Coupons
    Route::get('/coupons', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'coupons'])->name('admin.ecommerce.coupons');
    Route::post('/coupons/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'couponStore'])->name('admin.ecommerce.coupons.store');
    Route::get('/coupons/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'couponDestroy'])->name('admin.ecommerce.coupons.destroy');

    // 11. Orders
    Route::get('/orders', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'orders'])->name('admin.ecommerce.orders');
    Route::get('/orders/show/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'orderShow'])->name('admin.ecommerce.orders.show');
    Route::match(['post', 'put'], '/orders/status/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'orderStatusUpdate'])->name('admin.ecommerce.orders.status');
    Route::match(['post', 'put'], '/orders/payment-status/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'orderPaymentStatusUpdate'])->name('admin.ecommerce.orders.payment_status');
    Route::get('/orders/invoice/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'orderInvoice'])->name('admin.ecommerce.orders.invoice');
    Route::post('/orders/{id}/send-courier', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'orderSendCourier'])->name('admin.ecommerce.orders.send_courier');
    Route::post('/orders/bulk-action', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'ordersBulkAction'])->name('admin.ecommerce.orders.bulk_action');
    Route::match(['get', 'delete'], '/orders/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'orderDestroy'])->name('admin.ecommerce.orders.destroy');
    Route::post('/orders/create-manual', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'orderCreateManual'])->name('admin.ecommerce.orders.create_manual');
    Route::get('/orders/check-customer/{phone}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'checkCustomer'])->name('admin.ecommerce.orders.check_customer');

    // Courier Settings & Auto-Sync Status
    Route::get('/courier/steadfast', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'courierSteadfast'])->name('admin.ecommerce.courier.steadfast');
    Route::post('/courier/steadfast', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'courierSteadfastUpdate'])->name('admin.ecommerce.courier.steadfast.update');
    Route::get('/courier/pathao', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'courierPathao'])->name('admin.ecommerce.courier.pathao');
    Route::post('/courier/pathao', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'courierPathaoUpdate'])->name('admin.ecommerce.courier.pathao.update');
    Route::post('/orders/{id}/sync-courier', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'syncOrderCourierStatus'])->name('admin.ecommerce.orders.sync_courier');
    Route::post('/orders/sync-all-couriers', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'syncAllCouriers'])->name('admin.ecommerce.orders.sync_all_couriers');

    // bKash Tokenized Payment Gateway (Admin Credentials + Discount %)
    Route::get('/bkash-gateway', [\App\Http\Controllers\Admin\Ecommerce\BkashGatewayController::class, 'adminIndex'])->name('admin.ecommerce.bkash');
    Route::post('/bkash-gateway', [\App\Http\Controllers\Admin\Ecommerce\BkashGatewayController::class, 'adminUpdate'])->name('admin.ecommerce.bkash.update');

    // Incomplete Orders Module
    Route::get('/incomplete-orders', [\App\Http\Controllers\Admin\Ecommerce\EcommerceInsightsController::class, 'incompleteOrders'])->name('admin.ecommerce.incomplete_orders');
    Route::post('/incomplete-orders/{id}/status', [\App\Http\Controllers\Admin\Ecommerce\EcommerceInsightsController::class, 'incompleteUpdateStatus'])->name('admin.ecommerce.incomplete_orders.status');
    Route::post('/incomplete-orders/{id}/convert', [\App\Http\Controllers\Admin\Ecommerce\EcommerceInsightsController::class, 'incompleteConvertToOrder'])->name('admin.ecommerce.incomplete_orders.convert');
    Route::delete('/incomplete-orders/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceInsightsController::class, 'incompleteDestroy'])->name('admin.ecommerce.incomplete_orders.destroy');

    // Order Location Analytics (District & Thana Summary)
    Route::get('/area-analytics', [\App\Http\Controllers\Admin\Ecommerce\EcommerceInsightsController::class, 'areaAnalytics'])->name('admin.ecommerce.area_analytics');

    // Tracking & DataLayer Settings (GTM, GA4, FB Pixel, TikTok Pixel)
    Route::get('/tracking', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'trackingSettings'])->name('admin.ecommerce.tracking');
    Route::post('/tracking', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'updateTrackingSettings'])->name('admin.ecommerce.tracking.update');

    // Product Sizes & Colors Master CRUD
    Route::get('/sizes', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'sizes'])->name('admin.ecommerce.sizes');
    Route::post('/sizes/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'storeSize'])->name('admin.ecommerce.sizes.store');
    Route::delete('/sizes/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'destroySize'])->name('admin.ecommerce.sizes.destroy');
    Route::get('/colors', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'colors'])->name('admin.ecommerce.colors');
    Route::post('/colors/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'storeColor'])->name('admin.ecommerce.colors.store');
    Route::delete('/colors/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'destroyColor'])->name('admin.ecommerce.colors.destroy');

    // Product Reviews Moderation (Approve, Edit/Modify, Reply, Delete)
    Route::get('/reviews', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'reviews'])->name('admin.ecommerce.reviews');
    Route::post('/reviews/toggle/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'toggleApproveReview'])->name('admin.ecommerce.reviews.toggle');
    Route::put('/reviews/update/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'updateReview'])->name('admin.ecommerce.reviews.update');
    Route::delete('/reviews/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'destroyReview'])->name('admin.ecommerce.reviews.destroy');

    // Fraud Checker & Delivery Ratio API
    Route::get('/fraud-checker', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'fraudChecker'])->name('admin.ecommerce.fraud_checker');
    Route::post('/fraud-checker/settings', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'updateFraudSettings'])->name('admin.ecommerce.fraud_checker.update');
    Route::post('/fraud-checker/check', [\App\Http\Controllers\Admin\Ecommerce\EcommerceProModuleController::class, 'checkMobileFraud'])->name('admin.ecommerce.fraud_checker.check');

    // 12. Customers
    Route::get('/customers', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'customers'])->name('admin.ecommerce.customers');

    // 13. Shipping Areas
    Route::get('/shipping', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'shipping'])->name('admin.ecommerce.shipping');
    Route::post('/shipping/store', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'shippingStore'])->name('admin.ecommerce.shipping.store');
    Route::match(['post', 'put'], '/shipping/update/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'shippingUpdate'])->name('admin.ecommerce.shipping.update');
    Route::match(['get', 'delete'], '/shipping/destroy/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'shippingDestroy'])->name('admin.ecommerce.shipping.destroy');

    // 14. Payment Methods
    Route::get('/payments', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'payments'])->name('admin.ecommerce.payments');
    Route::match(['post', 'put'], '/payments/update/{id}', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'paymentUpdate'])->name('admin.ecommerce.payments.update');

    // 15. Reports
    Route::get('/reports', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'reports'])->name('admin.ecommerce.reports');

    // 16. Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'settings'])->name('admin.ecommerce.settings');
    Route::post('/settings/update', [\App\Http\Controllers\Admin\Ecommerce\EcommerceAdminController::class, 'settingsUpdate'])->name('admin.ecommerce.settings.update');
});

// =========================================================================
// Super Shop & Multi-Branch Management Enterprise Module Routes
// =========================================================================

// Root Direct Entry Point & Standalone Login for http://127.0.0.1:8000/supershop
Route::get('/supershop', function (\Illuminate\Http\Request $request) {
    if (\Illuminate\Support\Facades\Auth::check()) {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user->hasRole('manager')) {
            $branchId = $user->branch_id ?: \App\Models\SuperShop\Branch::where('manager_id', $user->id)->value('id');
            if ($branchId) {
                return redirect()->route('supershop.branches.show', $branchId);
            }
        }
        return redirect()->route('supershop.branches');
    }

    // When NOT logged in: STAY on URL /supershop (DO NOT redirect to /login!)
    $portal = 'supershop';
    $config = [
        'title'       => 'Super Shop & Multi-Branch Portal',
        'subtitle'    => 'সুপারশপ পিওএস টার্মিনাল, ইনভেন্টরি ও মাল্টি-ব্রাঞ্চ লগইন',
        'badge'       => 'SuperShop Enterprise | Zero Trust',
        'bg_gradient' => 'linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #064e3b 100%)',
        'header_grad' => 'linear-gradient(135deg, #059669 0%, #10b981 50%, #34d399 100%)',
        'action_url'  => url('/supershop'),
        'icon'        => 'ti-shopping-cart',
    ];

    return view('auth.portal_login', compact('portal', 'config'));
})->name('supershop');

Route::post('/supershop', function (\Illuminate\Http\Request $request) {
    return app(\App\Http\Controllers\Auth\PortalLoginController::class)->login($request, 'supershop');
})->name('supershop.post');

$registerSuperShopModule = function ($routePrefix, $namePrefix) {
    Route::group(['prefix' => $routePrefix, 'middleware' => ['auth', 'role:super_admin,admin,manager']], function () use ($namePrefix) {
        // 1. Central & Branch Executive Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Admin\SuperShop\SuperShopDashboardController::class, 'index'])->name($namePrefix . 'dashboard');

        // 2. Branch Management & Multi-Branch Hub
        Route::get('/branches', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'index'])->name($namePrefix . 'branches');
        Route::get('/branches/comparison', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'comparison'])->name($namePrefix . 'branches.comparison');
        Route::get('/branches/{id}', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'show'])->name($namePrefix . 'branches.show');
        Route::post('/branches/store', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'store'])->name($namePrefix . 'branches.store');
        Route::match(['post', 'put'], '/branches/update/{id}', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'update'])->name($namePrefix . 'branches.update');
        Route::post('/branches/reset-manager-password/{id}', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'resetManagerPassword'])->name($namePrefix . 'branches.reset_password');
        Route::match(['get', 'delete'], '/branches/destroy/{id}', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'destroy'])->name($namePrefix . 'branches.destroy');
        Route::post('/branches/stock-adjust/{id}', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'adjustStock'])->name($namePrefix . 'branches.stock_adjust');
        Route::post('/branches/transfers/store', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'storeTransfer'])->name($namePrefix . 'branches.transfers.store');
        Route::post('/branches/transfers/dispatch/{id}', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'dispatchTransfer'])->name($namePrefix . 'branches.transfers.dispatch');
        Route::post('/branches/transfers/receive/{id}', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'receiveTransfer'])->name($namePrefix . 'branches.transfers.receive');
        Route::post('/branches/expenses/store', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'storeExpense'])->name($namePrefix . 'branches.expenses.store');
        Route::post('/branches/transactions/store', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'storeTransaction'])->name($namePrefix . 'branches.transactions.store');
        Route::post('/branches/cash-closing', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'closeCashSession'])->name($namePrefix . 'branches.cash_closing');
        Route::post('/branches/staff/store', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'storeStaff'])->name($namePrefix . 'branches.staff.store');
        Route::post('/branches/salary/pay', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'paySalary'])->name($namePrefix . 'branches.salary.pay');
        Route::post('/branches/salary/advance', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'storeSalaryAdvance'])->name($namePrefix . 'branches.salary.advance');
        Route::post('/branches/orders/assign', [\App\Http\Controllers\Admin\SuperShop\BranchManagementController::class, 'assignOrder'])->name($namePrefix . 'branches.orders.assign');

        // 3. Branch Inventory & Stock Movement
        Route::get('/inventory', [\App\Http\Controllers\Admin\SuperShop\BranchInventoryController::class, 'index'])->name($namePrefix . 'inventory');
        Route::match(['get', 'post'], '/inventory/sync', [\App\Http\Controllers\Admin\SuperShop\BranchInventoryController::class, 'syncCatalog'])->name($namePrefix . 'inventory.sync');
        Route::post('/inventory/adjust/{id}', [\App\Http\Controllers\Admin\SuperShop\BranchInventoryController::class, 'adjustStock'])->name($namePrefix . 'inventory.adjust');
        Route::post('/inventory/assign-product', [\App\Http\Controllers\Admin\SuperShop\BranchInventoryController::class, 'assignProduct'])->name($namePrefix . 'inventory.assign');
        Route::get('/inventory/movements', [\App\Http\Controllers\Admin\SuperShop\BranchInventoryController::class, 'movements'])->name($namePrefix . 'inventory.movements');

        // 4. POS Terminal & Fast Billing
        Route::get('/pos', [\App\Http\Controllers\Admin\SuperShop\PosTerminalController::class, 'terminal'])->name($namePrefix . 'pos');
        Route::get('/pos/barcode', [\App\Http\Controllers\Admin\SuperShop\PosTerminalController::class, 'barcodeSearch'])->name($namePrefix . 'pos.barcode');
        Route::get('/pos/search', [\App\Http\Controllers\Admin\SuperShop\PosTerminalController::class, 'searchProducts'])->name($namePrefix . 'pos.search');
        Route::get('/pos/customer-lookup', [\App\Http\Controllers\Admin\SuperShop\PosTerminalController::class, 'customerLookup'])->name($namePrefix . 'pos.customer_lookup');
        Route::post('/pos/checkout', [\App\Http\Controllers\Admin\SuperShop\PosTerminalController::class, 'checkout'])->name($namePrefix . 'pos.checkout');
        Route::get('/pos/receipt/{id}', [\App\Http\Controllers\Admin\SuperShop\PosTerminalController::class, 'receipt'])->name($namePrefix . 'pos.receipt');

        // 5. Cashier Shift & Cash Drawer
        Route::get('/shifts', [\App\Http\Controllers\Admin\SuperShop\ShiftManagementController::class, 'index'])->name($namePrefix . 'shifts');
        Route::post('/shifts/open', [\App\Http\Controllers\Admin\SuperShop\ShiftManagementController::class, 'openShift'])->name($namePrefix . 'shifts.open');
        Route::post('/shifts/close/{id}', [\App\Http\Controllers\Admin\SuperShop\ShiftManagementController::class, 'closeShift'])->name($namePrefix . 'shifts.close');
        Route::post('/shifts/drawer-transaction', [\App\Http\Controllers\Admin\SuperShop\ShiftManagementController::class, 'drawerTransaction'])->name($namePrefix . 'shifts.drawer_transaction');

        // 6. Central Procurement & Suppliers (PO & GRN)
        Route::get('/procurement', [\App\Http\Controllers\Admin\SuperShop\ProcurementController::class, 'index'])->name($namePrefix . 'procurement');
        Route::post('/procurement/suppliers/store', [\App\Http\Controllers\Admin\SuperShop\ProcurementController::class, 'supplierStore'])->name($namePrefix . 'procurement.suppliers.store');
        Route::post('/procurement/po/store', [\App\Http\Controllers\Admin\SuperShop\ProcurementController::class, 'poStore'])->name($namePrefix . 'procurement.po.store');
        Route::post('/procurement/grn/store', [\App\Http\Controllers\Admin\SuperShop\ProcurementController::class, 'grnStore'])->name($namePrefix . 'procurement.grn.store');

        // 7. Branch-to-Branch Stock Transfers
        Route::get('/transfers', [\App\Http\Controllers\Admin\SuperShop\StockTransferController::class, 'index'])->name($namePrefix . 'transfers');
        Route::post('/transfers/store', [\App\Http\Controllers\Admin\SuperShop\StockTransferController::class, 'store'])->name($namePrefix . 'transfers.store');
        Route::post('/transfers/dispatch/{id}', [\App\Http\Controllers\Admin\SuperShop\StockTransferController::class, 'dispatchTransfer'])->name($namePrefix . 'transfers.dispatch');
        Route::post('/transfers/receive/{id}', [\App\Http\Controllers\Admin\SuperShop\StockTransferController::class, 'receiveTransfer'])->name($namePrefix . 'transfers.receive');

        // 8. POS Sales & Returns
        Route::get('/sales', [\App\Http\Controllers\Admin\SuperShop\SalesManagementController::class, 'index'])->name($namePrefix . 'sales');
        Route::get('/sales/show/{id}', [\App\Http\Controllers\Admin\SuperShop\SalesManagementController::class, 'show'])->name($namePrefix . 'sales.show');
        Route::post('/sales/return', [\App\Http\Controllers\Admin\SuperShop\SalesManagementController::class, 'returnStore'])->name($namePrefix . 'sales.return');

        // 9. Branch Expenses
        Route::get('/expenses', [\App\Http\Controllers\Admin\SuperShop\ExpenseManagementController::class, 'index'])->name($namePrefix . 'expenses');
        Route::post('/expenses/store', [\App\Http\Controllers\Admin\SuperShop\ExpenseManagementController::class, 'store'])->name($namePrefix . 'expenses.store');
        Route::match(['get', 'delete'], '/expenses/destroy/{id}', [\App\Http\Controllers\Admin\SuperShop\ExpenseManagementController::class, 'destroy'])->name($namePrefix . 'expenses.destroy');

        // 10. Reports & Business Intelligence
        Route::get('/reports', [\App\Http\Controllers\Admin\SuperShop\ReportsController::class, 'index'])->name($namePrefix . 'reports');

        // =========================================================================
        // 11. Branch Employee, Attendance & Salary Advance Management System
        // =========================================================================
        Route::group(['prefix' => 'employee-system'], function () use ($namePrefix) {
            // Dashboard
            Route::get('/dashboard', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchEmployeeDashboardController::class, 'index'])->name($namePrefix . 'employee_system.dashboard');

            // Employees Master & Bio-Data
            Route::get('/employees', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchEmployeeController::class, 'index'])->name($namePrefix . 'employee_system.employees.index');
            Route::get('/employees/create', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchEmployeeController::class, 'create'])->name($namePrefix . 'employee_system.employees.create');
            Route::post('/employees/store', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchEmployeeController::class, 'store'])->name($namePrefix . 'employee_system.employees.store');
            Route::get('/employees/show/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchEmployeeController::class, 'show'])->name($namePrefix . 'employee_system.employees.show');
            Route::get('/employees/edit/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchEmployeeController::class, 'edit'])->name($namePrefix . 'employee_system.employees.edit');
            Route::match(['post', 'put'], '/employees/update/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchEmployeeController::class, 'update'])->name($namePrefix . 'employee_system.employees.update');
            Route::post('/employees/toggle-status/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchEmployeeController::class, 'toggleStatus'])->name($namePrefix . 'employee_system.employees.toggle_status');
            Route::get('/employees/document/view/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchEmployeeController::class, 'viewDocument'])->name($namePrefix . 'employee_system.employees.document.view');
            Route::get('/employees/document/download/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchEmployeeController::class, 'downloadDocument'])->name($namePrefix . 'employee_system.employees.document.download');

            // Attendance (Manual & Absent Detection)
            Route::get('/attendance', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchAttendanceController::class, 'index'])->name($namePrefix . 'employee_system.attendance.index');
            Route::post('/attendance/store', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchAttendanceController::class, 'store'])->name($namePrefix . 'employee_system.attendance.store');
            Route::get('/attendance/calendar', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchAttendanceController::class, 'calendar'])->name($namePrefix . 'employee_system.attendance.calendar');
            Route::post('/attendance/correction/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchAttendanceController::class, 'correction'])->name($namePrefix . 'employee_system.attendance.correction');
            Route::post('/attendance/detect-absent', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchAttendanceController::class, 'triggerAbsentDetection'])->name($namePrefix . 'employee_system.attendance.detect_absent');

            // Biometric Fingerprint Machines
            Route::get('/devices', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchBiometricDeviceController::class, 'index'])->name($namePrefix . 'employee_system.devices.index');
            Route::post('/devices/store', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchBiometricDeviceController::class, 'store'])->name($namePrefix . 'employee_system.devices.store');
            Route::match(['post', 'put'], '/devices/update/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchBiometricDeviceController::class, 'update'])->name($namePrefix . 'employee_system.devices.update');
            Route::post('/devices/test/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchBiometricDeviceController::class, 'testConnection'])->name($namePrefix . 'employee_system.devices.test');
            Route::post('/devices/sync/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchBiometricDeviceController::class, 'syncNow'])->name($namePrefix . 'employee_system.devices.sync');

            // Salary Advances & Central Advance Monitoring
            Route::get('/advances', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchSalaryAdvanceController::class, 'index'])->name($namePrefix . 'employee_system.advances.index');
            Route::post('/advances/store', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchSalaryAdvanceController::class, 'store'])->name($namePrefix . 'employee_system.advances.store');
            Route::post('/advances/adjust/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchSalaryAdvanceController::class, 'adjust'])->name($namePrefix . 'employee_system.advances.adjust');
            Route::get('/advances/central-report', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchSalaryAdvanceController::class, 'centralReport'])->name($namePrefix . 'employee_system.advances.central_report');

            // Payroll & Salary Payments
            Route::get('/payroll', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchPayrollController::class, 'index'])->name($namePrefix . 'employee_system.payroll.index');
            Route::get('/payroll/show/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchPayrollController::class, 'show'])->name($namePrefix . 'employee_system.payroll.show');
            Route::post('/payroll/generate', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchPayrollController::class, 'generate'])->name($namePrefix . 'employee_system.payroll.generate');
            Route::post('/payroll/payment', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchPayrollController::class, 'recordPayment'])->name($namePrefix . 'employee_system.payroll.payment');
            Route::get('/payroll/payslip/{itemId}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchPayrollController::class, 'payslip'])->name($namePrefix . 'employee_system.payroll.payslip');

            // Leaves Management
            Route::get('/leaves', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchLeaveController::class, 'index'])->name($namePrefix . 'employee_system.leaves.index');
            Route::post('/leaves/store', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchLeaveController::class, 'store'])->name($namePrefix . 'employee_system.leaves.store');
            Route::post('/leaves/status/{id}', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchLeaveController::class, 'updateStatus'])->name($namePrefix . 'employee_system.leaves.status');

            // Reports & Sales Privacy
            Route::get('/reports', [\App\Http\Controllers\Admin\SuperShop\Employee\BranchEmployeeReportController::class, 'index'])->name($namePrefix . 'employee_system.reports.index');
        });
    });
};

// 1. Primary admin route prefix: admin/supershop/*
$registerSuperShopModule('admin/supershop', 'admin.supershop.');

// 2. Direct clean URL prefix: supershop/*
$registerSuperShopModule('supershop', 'supershop.');

// Notification Handling
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications/read/{id}', function ($id) {
        $notif = \App\Models\AppNotification::find($id);
        if ($notif) {
            $notif->update(['is_read' => true]);
            if ($notif->link) {
                return redirect($notif->link);
            }
        }
        return redirect()->back();
    })->name('notifications.read');
});
