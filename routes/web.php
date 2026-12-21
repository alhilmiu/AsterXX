<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\QuotationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
if (config('filesystems.aster_cloud')) {
    Route::get('/storage/{path}', \App\Http\Controllers\AsterMediaController::class)
        ->where('path', '.*')->name('aster.media');
}

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/layanan', [PageController::class, 'services'])->name('services.index');
Route::get('/layanan/{slug}', [PageController::class, 'serviceDetail'])->name('services.show');
Route::get('/harga', [PageController::class, 'pricing'])->name('pricing');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio.index');
Route::get('/portfolio/{slug}', [PageController::class, 'portfolioDetail'])->name('portfolio.show');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [PageController::class, 'submitContact'])->name('contact.submit');
Route::get('/blog', [PageController::class, 'blog'])->name('blog.index');
Route::get('/blog/{slug}', [PageController::class, 'blogDetail'])->name('blog.show');
Route::get('/kebijakan-privasi', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/syarat-ketentuan', [PageController::class, 'terms'])->name('terms');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');

/*
|--------------------------------------------------------------------------
| Authentication Routes (Admin Internal Only)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Internal Admin Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Overview
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Leads Management
    Route::resource('leads', LeadController::class);
    Route::post('leads/{lead}/convert', [LeadController::class, 'convert'])->name('leads.convert');

    // Client Management
    Route::resource('clients', ClientController::class);

    // Quotations
    Route::get('quotations/{quotation}/pdf', [QuotationController::class, 'downloadPdf'])->name('quotations.pdf');
    Route::post('quotations/{quotation}/status', [QuotationController::class, 'updateStatus'])->name('quotations.status');
    Route::post('quotations/{quotation}/convert', [QuotationController::class, 'convert'])->name('quotations.convert');
    Route::resource('quotations', QuotationController::class);

    // Orders
    Route::resource('orders', OrderController::class)->only(['index', 'show']);
    Route::post('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('orders/{order}/create-project', [OrderController::class, 'createProject'])->name('orders.create-project');
    Route::post('orders/{order}/create-invoice', [OrderController::class, 'createInvoice'])->name('orders.create-invoice');

    // Projects
    Route::resource('projects', ProjectController::class)->only(['index', 'show']);
    Route::post('projects/{project}/status', [ProjectController::class, 'updateStatus'])->name('projects.status');
    Route::post('projects/{project}/tasks', [ProjectController::class, 'addTask'])->name('projects.tasks.store');
    Route::post('projects/tasks/{task}/status', [ProjectController::class, 'updateTaskStatus'])->name('projects.tasks.status');
    Route::post('projects/{project}/override', [ProjectController::class, 'overrideProgress'])->name('projects.override');
    Route::post('projects/{project}/documents', [ProjectController::class, 'uploadDocument'])->name('projects.documents.store');

    // Invoices & Payments
    Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'downloadPdf'])->name('invoices.pdf');
    Route::post('invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment'])->name('invoices.payments.store');
    Route::post('invoices/{invoice}/payments/{payment}/verify', [InvoiceController::class, 'verifyPayment'])->name('invoices.payments.verify');
    Route::resource('invoices', InvoiceController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

    // 1. Pengeluaran (Expenses)
    Route::post('expenses/categories', [ExpenseController::class, 'storeCategory'])->name('expenses.categories.store');
    Route::post('expenses/{expense}/status', [ExpenseController::class, 'updateStatus'])->name('expenses.status');
    Route::resource('expenses', ExpenseController::class);

    // 2. Layanan (Services & Service Packages)
    Route::post('services/{service}/packages', [ServiceController::class, 'storePackage'])->name('services.packages.store');
    Route::put('services/{service}/packages/{package}', [ServiceController::class, 'updatePackage'])->name('services.packages.update');
    Route::delete('services/{service}/packages/{package}', [ServiceController::class, 'destroyPackage'])->name('services.packages.destroy');
    Route::resource('services', ServiceController::class);

    // 3. Portofolio (Portfolio & Gallery)
    Route::post('portfolios/{portfolio}/gallery', [PortfolioController::class, 'storeGallery'])->name('portfolios.gallery.store');
    Route::put('portfolios/{portfolio}/gallery/{image}', [PortfolioController::class, 'updateGalleryImage'])->name('portfolios.gallery.update');
    Route::delete('portfolios/{portfolio}/gallery/{image}', [PortfolioController::class, 'destroyGalleryImage'])->name('portfolios.gallery.destroy');
    Route::resource('portfolios', PortfolioController::class);

    // 4. Blog Posts, Categories & Tags
    Route::post('posts/categories', [PostController::class, 'storeCategory'])->name('posts.categories.store');
    Route::delete('posts/categories/{category}', [PostController::class, 'destroyCategory'])->name('posts.categories.destroy');
    Route::post('posts/tags', [PostController::class, 'storeTag'])->name('posts.tags.store');
    Route::delete('posts/tags/{tag}', [PostController::class, 'destroyTag'])->name('posts.tags.destroy');
    Route::resource('posts', PostController::class);

    // 5. Testimoni (Testimonials)
    Route::resource('testimonials', TestimonialController::class);

    // 6. FAQ
    Route::resource('faqs', FaqController::class);

    // 7. Users & Roles Management
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class)->except(['show']);

    // 8. Pengaturan (Settings)
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});
