<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\Portfolio;
use App\Models\Post;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Enums\NumberDocumentType;
use App\Services\NumberingService;

function testRoute($kernel, string $uri, string $label, ?string $mustContain = null, int $expectedStatus = 200): bool
{
    $request = Request::create($uri, 'GET');
    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    $content = html_entity_decode($response->getContent(), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $kernel->terminate($request, $response);

    $ok = ($status === $expectedStatus);
    if ($ok && $mustContain !== null && !str_contains($content, $mustContain)) {
        echo "[FAIL-CONTENT] {$label} ({$uri}) -> Status {$status}, missing '{$mustContain}'\n";
        return false;
    }

    if ($ok) {
        echo "[PASS] {$label} ({$uri}) -> HTTP {$status}\n";
        return true;
    } else {
        echo "[FAIL] {$label} ({$uri}) -> Expected {$expectedStatus}, got HTTP {$status}\n";
        return false;
    }
}

echo "=== 1. PUBLIC ROUTES & SITEMAP ===\n";
$allPassed = true;
$publicRoutes = [
    ['/', 'Home', 'Bangun Website Berkualitas Tinggi'],
    ['/layanan', 'Services Index', 'Layanan Pengembangan Digital'],
    ['/harga', 'Pricing', 'Harga'],
    ['/portfolio', 'Portfolio Index', 'Portofolio Proyek'],
    ['/tentang-kami', 'About Us', 'Membangun Masa Depan Digital'],
    ['/kontak', 'Contact', 'Hubungi Kami'],
    ['/blog', 'Blog Index', 'Blog'],
    ['/kebijakan-privasi', 'Privacy Policy', 'Kebijakan Privasi'],
    ['/syarat-ketentuan', 'Terms', 'Syarat & Ketentuan'],
    ['/sitemap.xml', 'Dynamic XML Sitemap', '<urlset'],
    ['/login', 'Admin Login Page', 'AsterX Internal Portal'],
];

foreach ($publicRoutes as [$uri, $label, $needle]) {
    if (!testRoute($kernel, $uri, $label, $needle)) {
        $allPassed = false;
    }
}

echo "\n=== 2. ADMIN ROUTES & DISTINCT MODULE CONTENT (SUPER ADMIN) ===\n";
$admin = User::where('email', 'admin@asterx.dev')->first() ?: User::first();
Auth::login($admin);

$adminRoutes = [
    ['/admin/dashboard', 'Dashboard', 'Overview Dashboard'],
    ['/admin/leads', 'Leads', 'Daftar Calon Klien / Leads'],
    ['/admin/clients', 'Clients', 'Manajemen Klien'],
    ['/admin/quotations', 'Quotations', 'Quotation'],
    ['/admin/orders', 'Orders', 'Order'],
    ['/admin/projects', 'Projects', 'Manajemen Proyek'],
    ['/admin/invoices', 'Invoices', 'Manajemen Invoice'],
    ['/admin/payments', 'Payments', 'Manajemen & Verifikasi Pembayaran'],
    ['/admin/expenses', 'Expenses Index', 'Pengeluaran & Laporan Biaya Operasional'],
    ['/admin/expenses/create', 'Expenses Create', 'Catat Transaksi Pengeluaran'],
    ['/admin/services', 'Services Index', 'Manajemen Layanan & Paket Harga'],
    ['/admin/services/create', 'Services Create', 'Tambah Layanan Digital'],
    ['/admin/portfolios', 'Portfolios Index', 'Portofolio Proyek & Studi Kasus'],
    ['/admin/portfolios/create', 'Portfolios Create', 'Tambah Proyek Portofolio'],
    ['/admin/posts', 'Blog Posts Index', 'Blog Posts, Kategori & Tags'],
    ['/admin/posts/create', 'Blog Posts Create', 'Tulis Artikel Blog'],
    ['/admin/testimonials', 'Testimonials Index', 'Manajemen Testimoni Klien'],
    ['/admin/testimonials/create', 'Testimonials Create', 'Tambah Testimoni Klien'],
    ['/admin/faqs', 'FAQs Index', 'Frequently Asked Questions (FAQ)'],
    ['/admin/faqs/create', 'FAQs Create', 'Tambah Pertanyaan FAQ'],
    ['/admin/users', 'Users Index', 'Manajemen Pengguna & Akses Sistem'],
    ['/admin/users/create', 'Users Create', 'Tambah Pengguna Baru'],
    ['/admin/roles', 'Roles Index', 'Manajemen Role & Permission (RBAC)'],
    ['/admin/roles/create', 'Roles Create', 'Buat Role & Hak Akses Baru'],
    ['/admin/settings', 'Settings Index', 'Pengaturan Sistem & Konfigurasi Website'],
];

foreach ($adminRoutes as [$uri, $label, $needle]) {
    Auth::login($admin);
    if (!testRoute($kernel, $uri, $label, $needle)) {
        $allPassed = false;
    }
}

echo "\n=== 3. FUNCTIONAL CRUD & PUBLIC INTEGRATION TESTS (INSIDE ROLLBACK TRANSACTION) ===\n";
DB::beginTransaction();
try {
    Auth::login($admin);

    // 3.1 Expense CRUD & Numbering
    $cat = ExpenseCategory::first() ?: ExpenseCategory::create(['name' => 'Operasional', 'slug' => 'operasional', 'is_active' => true]);
    $expNum = NumberingService::generate(NumberDocumentType::Expense);
    $exp = Expense::create([
        'expense_number' => $expNum,
        'expense_category_id' => $cat->id,
        'description' => 'Langganan Cloud Server Produksi',
        'amount' => 1250000.00,
        'expense_date' => now()->toDateString(),
        'status' => 'approved',
        'recorded_by' => $admin->id,
        'approved_by' => $admin->id,
        'approved_at' => now(),
    ]);
    echo "[PASS] Expense Created: {$exp->expense_number} (Rp " . number_format((float)$exp->amount, 2) . ")\n";
    if (!testRoute($kernel, "/admin/expenses/{$exp->id}", 'Expense Show Page', $exp->expense_number)) $allPassed = false;
    if (!testRoute($kernel, "/admin/expenses/{$exp->id}/edit", 'Expense Edit Page', $exp->expense_number)) $allPassed = false;

    // 3.2 Service & ServicePackage CRUD + Public Integration
    $srv = Service::create([
        'name' => 'Enterprise Cloud Architecture',
        'slug' => 'enterprise-cloud-architecture-test',
        'short_description' => 'Layanan arsitektur cloud berstandar tinggi.',
        'description' => 'Deskripsi lengkap layanan cloud architecture.',
        'features' => ['High Availability', 'Auto Scaling'],
        'status' => 'published',
        'sort_order' => 1,
        'seo_title' => 'Enterprise Cloud Architecture — AsterX',
        'seo_description' => 'Solusi cloud terbaik.',
    ]);
    ServicePackage::create([
        'service_id' => $srv->id,
        'name' => 'Cloud Pro Package',
        'slug' => 'cloud-pro-package',
        'description' => 'Paket cloud siap produksi',
        'pricing_type' => 'fixed',
        'price' => 15000000.00,
        'features' => ['Setup Server', 'Monitoring 24/7'],
        'is_active' => true,
        'sort_order' => 1,
    ]);
    if (!testRoute($kernel, "/admin/services/{$srv->id}/edit", 'Service Edit & Packages', 'Cloud Pro Package')) $allPassed = false;
    if (!testRoute($kernel, "/layanan/{$srv->slug}", 'Public Service Detail (Published)', 'Enterprise Cloud Architecture')) $allPassed = false;

    // Draft service should return 404 on public detail
    $srv->update(['status' => 'draft']);
    if (!testRoute($kernel, "/layanan/{$srv->slug}", 'Public Service Detail (Draft Hidden)', null, 404)) $allPassed = false;

    // 3.3 Portfolio CRUD + Public Integration
    $port = Portfolio::create([
        'title' => 'Sistem Manajemen Logistik Nasional',
        'slug' => 'sistem-manajemen-logistik-test',
        'client_label' => 'PT Logistik Nusantara',
        'category' => 'Enterprise Web App',
        'summary' => 'Platform pelacakan kargo terintegrasi.',
        'challenge' => 'Pencatatan manual lambat.',
        'solution' => 'Otomatisasi berbasis web.',
        'features' => ['Real-time Tracking', 'Automated Invoicing'],
        'technologies' => ['Laravel 13', 'Tailwind CSS', 'MySQL'],
        'project_year' => 2026,
        'status' => 'published',
        'published_at' => now(),
    ]);
    if (!testRoute($kernel, "/admin/portfolios/{$port->id}/edit", 'Portfolio Edit & Gallery', 'Sistem Manajemen Logistik Nasional')) $allPassed = false;
    if (!testRoute($kernel, "/portfolio/{$port->slug}", 'Public Portfolio Detail (Published)', 'Sistem Manajemen Logistik Nasional')) $allPassed = false;

    // 3.4 Blog Post, Category & Tag + Public Integration
    $bCat = BlogCategory::create(['name' => 'Engineering', 'slug' => 'engineering-test', 'status' => 'active']);
    $bTag = BlogTag::create(['name' => 'Architecture', 'slug' => 'architecture-test']);
    $post = Post::create([
        'title' => 'Panduan Keamanan Aplikasi Web Modern',
        'slug' => 'panduan-keamanan-aplikasi-web-test',
        'category_id' => $bCat->id,
        'author_id' => $admin->id,
        'excerpt' => 'Langkah penting mengamankan aplikasi bisnis.',
        'body' => '<p>Konten lengkap artikel keamanan aplikasi web.</p>',
        'status' => 'published',
        'published_at' => now(),
        'seo_title' => 'Panduan Keamanan Web',
        'seo_description' => 'Tips keamanan web.',
    ]);
    $post->tags()->sync([$bTag->id]);
    if (!testRoute($kernel, "/admin/posts/{$post->id}/edit", 'Blog Post Edit Page', 'Panduan Keamanan Aplikasi Web Modern')) $allPassed = false;
    if (!testRoute($kernel, "/blog/{$post->slug}", 'Public Blog Detail (Published)', 'Panduan Keamanan Aplikasi Web Modern')) $allPassed = false;
    if (!testRoute($kernel, "/sitemap.xml", 'Sitemap Includes Published Post', $post->slug)) $allPassed = false;

    // 3.5 Testimonial & FAQ + Public Homepage Integration
    Testimonial::create([
        'client_display_name' => 'Budi Santoso',
        'role' => 'CTO',
        'company' => 'PT Maju Bersama',
        'quote' => 'Kualitas kode dan komunikasi tim AsterX sangat luar biasa.',
        'rating' => 5,
        'status' => 'published',
        'sort_order' => 1,
        'published_at' => now(),
    ]);
    Faq::create([
        'question' => 'Apakah tersedia garansi purna jual?',
        'answer' => 'Ya, kami memberikan garansi maintenance penuh sesuai SLA.',
        'category' => 'Layanan',
        'status' => 'published',
        'sort_order' => 1,
    ]);
    if (!testRoute($kernel, "/", 'Homepage Displays Published Testimonial & FAQ', 'Apakah tersedia garansi purna jual?')) $allPassed = false;

    // 3.6 RBAC Permission Enforcement Test
    $editor = User::create([
        'name' => 'Content Editor Tester',
        'email' => 'editor.tester@asterx.dev',
        'password' => bcrypt('password123'),
        'is_active' => true,
    ]);
    $editor->syncRoles(['Content Editor']);
    Auth::login($editor);

    if (!testRoute($kernel, '/admin/services', 'RBAC: Content Editor CAN access Services', 'Manajemen Layanan', 200)) $allPassed = false;
    if (!testRoute($kernel, '/admin/posts', 'RBAC: Content Editor CAN access Blog Posts', 'Blog Posts', 200)) $allPassed = false;
    if (!testRoute($kernel, '/admin/expenses', 'RBAC: Content Editor CANNOT access Expenses (403)', null, 403)) $allPassed = false;
    if (!testRoute($kernel, '/admin/users', 'RBAC: Content Editor CANNOT access Users (403)', null, 403)) $allPassed = false;
    if (!testRoute($kernel, '/admin/settings', 'RBAC: Content Editor CANNOT access Settings (403)', null, 403)) $allPassed = false;

    Auth::login($admin);
} finally {
    DB::rollBack();
}

echo "\n=== ALL VERIFICATIONS COMPLETED ===\n";
exit($allPassed ? 0 : 1);
