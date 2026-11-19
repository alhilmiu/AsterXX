<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Models\User;
use App\Models\Client;
use App\Models\Quotation;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\Payment;
use App\Enums\QuotationStatus;
use App\Enums\OrderStatus;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;

class PdfGenerationTest extends TestCase
{
    use DatabaseTransactions;

    private User $superAdmin;
    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::where('email', 'admin@asterx.dev')->first() ?: User::first();
        $this->client = Client::create([
            'client_code' => 'CLT-PDF-' . rand(1000, 9999),
            'client_type' => 'company',
            'name'        => 'PT Solusi Teknologi Nusantara',
            'email'       => 'finance@solusinusantara.id',
            'phone'       => '081299998888',
            'address'     => 'Jl. Jenderal Sudirman Kav. 52-53, Jakarta Selatan',
            'is_active'   => true,
        ]);
    }

    private function assertValidPdfResponse($response, string $expectedFilename): void
    {
        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString($expectedFilename, (string) $response->headers->get('Content-Disposition'));

        $content = $response->getContent();
        $this->assertNotEmpty($content);
        $this->assertStringStartsWith('%PDF-', $content, 'Response body must be a valid PDF binary starting with %PDF-');
        $this->assertGreaterThan(1500, strlen($content), 'Generated PDF binary should contain embedded logo and document content');
    }

    /**
     * 1 & 4. Generate PDF Quotation dengan satu item & tanpa diskon (Download & Browser Stream Preview)
     */
    public function test_generate_quotation_pdf_single_item_without_discount(): void
    {
        $quotation = Quotation::create([
            'quotation_number' => 'QUO-202611-8001',
            'client_id'        => $this->client->id,
            'created_by'       => $this->superAdmin->id,
            'status'           => QuotationStatus::Sent,
            'issue_date'       => now()->toDateString(),
            'valid_until'      => now()->addDays(30)->toDateString(),
            'subtotal'         => 7500000.00,
            'discount_type'    => null,
            'discount_value'   => 0,
            'discount_amount'  => 0,
            'tax_enabled'      => false,
            'tax_rate'         => 0,
            'tax_amount'       => 0,
            'total'            => 7500000.00,
            'currency'         => 'IDR',
            'notes'            => 'Harga sudah termasuk setup server.',
            'terms'            => 'Pembayaran DP 50% di muka.',
        ]);

        $quotation->items()->create([
            'item_name_snapshot'   => 'Pembuatan Website Company Profile Premium',
            'description_snapshot' => 'Desain UI/UX eksklusif, halaman responsif, dan panel admin CMS.',
            'quantity'             => 1,
            'unit'                 => 'paket',
            'unit_price'           => 7500000.00,
            'line_subtotal'        => 7500000.00,
            'line_total'           => 7500000.00,
            'sort_order'           => 1,
        ]);

        // Test Download
        $downloadRes = $this->actingAs($this->superAdmin)->get(route('admin.quotations.pdf', $quotation));
        $this->assertValidPdfResponse($downloadRes, 'Quotation-QUO-202611-8001.pdf');

        // Test Browser Preview (?stream=1)
        $streamRes = $this->actingAs($this->superAdmin)->get(route('admin.quotations.pdf', ['quotation' => $quotation, 'stream' => 1]));
        $this->assertValidPdfResponse($streamRes, 'Quotation-QUO-202611-8001.pdf');

        // Ensure status and total did not mutate
        $this->assertEquals(QuotationStatus::Sent, $quotation->fresh()->status);
        $this->assertEquals(7500000.00, (float) $quotation->fresh()->total);
    }

    /**
     * 2 & 3. Generate PDF Quotation dengan banyak item (multi-page) dan diskon + pajak
     */
    public function test_generate_quotation_pdf_many_items_with_discount_and_tax(): void
    {
        $quotation = Quotation::create([
            'quotation_number' => 'QUO-202611-8002',
            'client_id'        => $this->client->id,
            'created_by'       => $this->superAdmin->id,
            'status'           => QuotationStatus::Accepted,
            'issue_date'       => now()->toDateString(),
            'valid_until'      => now()->addDays(30)->toDateString(),
            'subtotal'         => 25000000.00,
            'discount_type'    => 'percent',
            'discount_value'   => 10,
            'discount_amount'  => 2500000.00,
            'tax_enabled'      => true,
            'tax_rate'         => 11,
            'tax_amount'       => 2475000.00,
            'total'            => 24975000.00,
            'currency'         => 'IDR',
            'notes'            => 'Proyek skala enterprise multi-modul.',
            'terms'            => "1. DP 40%\n2. Termin UAT 40%\n3. Pelunasan 20%",
        ]);

        for ($i = 1; $i <= 25; $i++) {
            $quotation->items()->create([
                'item_name_snapshot'   => "Modul Enterprise #{$i} — Pengembangan Backend & Integrasi API",
                'description_snapshot' => "Spesifikasi teknis modul ke-{$i} mencakup pembuatan skema database, endpoint RESTful, dan pengujian otomatis.",
                'quantity'             => 1,
                'unit'                 => 'modul',
                'unit_price'           => 1000000.00,
                'line_subtotal'        => 1000000.00,
                'line_total'           => 1000000.00,
                'sort_order'           => $i,
            ]);
        }

        $res = $this->actingAs($this->superAdmin)->get(route('admin.quotations.pdf', $quotation));
        $this->assertValidPdfResponse($res, 'Quotation-QUO-202611-8002.pdf');
    }

    /**
     * 5, 6, 7, 8. Generate PDF Invoice: tanpa pembayaran, 1 pembayaran valid (+ 1 pending), beberapa pembayaran, dan lunas (Paid)
     */
    public function test_generate_invoice_pdf_across_payment_states(): void
    {
        $order = Order::create([
            'order_number' => 'ORD-202611-8001',
            'client_id'    => $this->client->id,
            'created_by'   => $this->superAdmin->id,
            'status'       => OrderStatus::Confirmed,
            'order_date'   => now()->toDateString(),
            'subtotal'     => 10000000.00,
            'total'        => 10000000.00,
        ]);

        $invoice = Invoice::create([
            'invoice_number'  => 'INV-202611-8001',
            'client_id'       => $this->client->id,
            'order_id'        => $order->id,
            'created_by'      => $this->superAdmin->id,
            'status'          => InvoiceStatus::Issued,
            'issue_date'      => now()->toDateString(),
            'due_date'        => now()->addDays(14)->toDateString(),
            'subtotal'        => 10000000.00,
            'discount_type'   => 'fixed',
            'discount_value'  => 1000000.00,
            'discount_amount' => 1000000.00,
            'tax_enabled'     => true,
            'tax_rate'        => 11,
            'tax_amount'      => 990000.00,
            'total'           => 9990000.00,
            'currency'        => 'IDR',
            'notes'           => 'Mohon cantumkan nomor invoice pada berita transfer.',
            'terms'           => 'Pembayaran ditujukan ke rekening resmi perusahaan.',
            'issued_at'       => now(),
        ]);

        $invoice->items()->create([
            'item_name_snapshot'   => 'Pengembangan Sistem Informasi Manajemen & Portal Web',
            'description_snapshot' => 'Implementasi full-stack sesuai kontrak Order #ORD-202611-8001',
            'quantity'             => 1,
            'unit'                 => 'paket',
            'unit_price'           => 10000000.00,
            'line_subtotal'        => 10000000.00,
            'line_total'           => 10000000.00,
            'sort_order'           => 1,
        ]);

        // Case 5: Tanpa pembayaran (Valid Paid = 0, Outstanding = 9,990,000)
        $renderedZero = view('admin.invoices.pdf', ['invoice' => $invoice->fresh(['client', 'order', 'items', 'payments'])])->render();
        $this->assertStringContainsString('Rp 9.990.000', $renderedZero);
        $this->assertStringContainsString('Rp 0', $renderedZero);

        $resZero = $this->actingAs($this->superAdmin)->get(route('admin.invoices.pdf', $invoice));
        $this->assertValidPdfResponse($resZero, 'Invoice-INV-202611-8001.pdf');

        // Case 6: 1 pembayaran valid (Rp 4,000,000) + 1 pembayaran pending (Rp 2,000,000 yang tidak boleh dihitung)
        Payment::create([
            'invoice_id'         => $invoice->id,
            'amount'             => 4000000.00,
            'payment_date'       => now()->toDateString(),
            'method'             => 'bank_transfer',
            'external_reference' => 'TRX-VALID-001',
            'status'             => PaymentStatus::Verified,
            'recorded_by'        => $this->superAdmin->id,
            'verified_by'        => $this->superAdmin->id,
            'verified_at'        => now(),
        ]);
        Payment::create([
            'invoice_id'         => $invoice->id,
            'amount'             => 2000000.00,
            'payment_date'       => now()->toDateString(),
            'method'             => 'bank_transfer',
            'external_reference' => 'TRX-PENDING-002',
            'status'             => PaymentStatus::Pending,
            'recorded_by'        => $this->superAdmin->id,
        ]);
        $invoice->update(['status' => InvoiceStatus::Partial]);

        $renderedOne = view('admin.invoices.pdf', ['invoice' => $invoice->fresh(['client', 'order', 'items', 'payments'])])->render();
        $this->assertStringContainsString('Rp 4.000.000', $renderedOne);
        $this->assertStringContainsString('Rp 5.990.000', $renderedOne); // Outstanding = 9,990,000 - 4,000,000
        $this->assertStringNotContainsString('TRX-PENDING-002', $renderedOne);

        $resOne = $this->actingAs($this->superAdmin)->get(route('admin.invoices.pdf', $invoice));
        $this->assertValidPdfResponse($resOne, 'Invoice-INV-202611-8001.pdf');

        // Case 7 & 8: Beberapa pembayaran valid hingga Lunas (Paid)
        Payment::create([
            'invoice_id'         => $invoice->id,
            'amount'             => 5990000.00,
            'payment_date'       => now()->toDateString(),
            'method'             => 'qris',
            'external_reference' => 'TRX-VALID-003',
            'status'             => PaymentStatus::Verified,
            'recorded_by'        => $this->superAdmin->id,
            'verified_by'        => $this->superAdmin->id,
            'verified_at'        => now(),
        ]);
        $invoice->update(['status' => InvoiceStatus::Paid]);

        $renderedPaid = view('admin.invoices.pdf', ['invoice' => $invoice->fresh(['client', 'order', 'items', 'payments'])])->render();
        $this->assertStringContainsString('Lunas (Paid)', $renderedPaid);
        $this->assertStringContainsString('TRX-VALID-001', $renderedPaid);
        $this->assertStringContainsString('TRX-VALID-003', $renderedPaid);

        $resPaid = $this->actingAs($this->superAdmin)->get(route('admin.invoices.pdf', $invoice));
        $this->assertValidPdfResponse($resPaid, 'Invoice-INV-202611-8001.pdf');
    }

    /**
     * 9 & 10. Generate PDF dengan nama client panjang, deskripsi panjang, karakter khusus, & proteksi RBAC
     */
    public function test_generate_pdf_with_long_descriptions_special_characters_and_rbac_protection(): void
    {
        $specialClient = Client::create([
            'client_code' => 'CLT-SPEC-' . rand(1000, 9999),
            'client_type' => 'company',
            'name'        => 'PT "Karya & Inovasi" Digital <Indonesia> — Divisi Rekayasa Sistem Informasi Korporat Terpadu',
            'email'       => 'special@karyainovasi.co.id',
            'phone'       => '+62-811-2233-4455',
            'address'     => 'Gedung Cyber Lt. 12A & 12B, Jl. Kuningan Barat No. 8 (Blok A/B), Jakarta Selatan',
            'is_active'   => true,
        ]);

        $quotation = Quotation::create([
            'quotation_number' => 'QUO-202611-8009',
            'client_id'        => $specialClient->id,
            'created_by'       => $this->superAdmin->id,
            'status'           => QuotationStatus::Draft,
            'issue_date'       => now()->toDateString(),
            'subtotal'         => 12500000.00,
            'total'            => 12500000.00,
            'notes'            => "Catatan khusus: Karakter spesial & simbol < > \" ' % Rp 100% aman.",
            'terms'            => "Syarat & Ketentuan berlaku (SLA >= 99.9%).",
        ]);

        $quotation->items()->create([
            'item_name_snapshot'   => 'Integrasi Sistem ERP & CRM <Enterprise> "AsterX" (Fase 1 & 2)',
            'description_snapshot' => str_repeat("Pengembangan modul integrasi API dengan enkripsi TLS 1.3 & validasi payload JSON/XML. ", 8),
            'quantity'             => 1,
            'unit'                 => 'paket',
            'unit_price'           => 12500000.00,
            'line_subtotal'        => 12500000.00,
            'line_total'           => 12500000.00,
            'sort_order'           => 1,
        ]);

        $res = $this->actingAs($this->superAdmin)->get(route('admin.quotations.pdf', $quotation));
        $this->assertValidPdfResponse($res, 'Quotation-QUO-202611-8009.pdf');

        // RBAC check: Content Editor should receive 403 when trying to download Quotation PDF
        $editor = User::create([
            'name'      => 'Editor No PDF Access',
            'email'     => 'editor.pdf.' . rand(100, 999) . '@asterx.dev',
            'password'  => bcrypt('password123'),
            'is_active' => true,
        ]);
        $editor->syncRoles(['Content Editor']);

        $forbiddenRes = $this->actingAs($editor)->get(route('admin.quotations.pdf', $quotation));
        $forbiddenRes->assertStatus(403);
    }
}
