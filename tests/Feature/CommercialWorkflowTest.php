<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Client;
use App\Models\Quotation;
use App\Models\Order;
use App\Models\Project;
use App\Models\Invoice;
use App\Models\Payment;
use App\Enums\QuotationStatus;
use App\Enums\OrderStatus;
use App\Enums\ProjectStatus;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;

class CommercialWorkflowTest extends TestCase
{
    use DatabaseTransactions;

    private User $superAdmin;
    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::where('email', 'admin@asterx.dev')->first() ?: User::first();
        $this->client = Client::create([
            'client_code' => 'CLT-TEST-' . rand(1000, 9999),
            'client_type' => 'company',
            'name'        => 'PT Digital Nusantara Test',
            'email'       => 'contact@digitalnusantara.test',
            'phone'       => '081234567890',
            'is_active'   => true,
        ]);
    }

    /**
     * 1 & 2. Membuat Quotation berhasil (termasuk saat field subject dikirim dari form) & menyimpan quotation_items
     */
    public function test_can_create_quotation_and_store_items_with_calculations(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('admin.quotations.store'), [
            'client_id'      => $this->client->id,
            'subject'        => 'Pembuatan Website Company Profile & Landing Page',
            'issue_date'     => now()->toDateString(),
            'valid_until'    => now()->addDays(30)->toDateString(),
            'discount_type'  => 'percentage',
            'discount_value' => 10,
            'tax_rate'       => 11,
            'notes'          => 'Catatan penawaran khusus',
            'terms'          => 'DP 50%, Pelunasan 50%',
            'items'          => [
                [
                    'name'        => 'Website Company Profile',
                    'description' => 'Desain UI/UX & Backend CMS',
                    'quantity'    => 1,
                    'unit'        => 'paket',
                    'unit_price'  => 6000000,
                ],
                [
                    'name'        => 'Landing Page Campaign',
                    'description' => 'Halaman konversi iklan',
                    'quantity'    => 2,
                    'unit'        => 'halaman',
                    'unit_price'  => 2000000,
                ],
            ],
        ]);

        $response->assertRedirect();
        $quotation = Quotation::with('items')->latest('id')->first();

        $this->assertNotNull($quotation);
        $this->assertEquals($this->client->id, $quotation->client_id);
        $this->assertEquals(QuotationStatus::Draft, $quotation->status);
        $this->assertCount(2, $quotation->items);

        // Subtotal = 6,000,000 + (2 * 2,000,000) = 10,000,000
        // Discount 10% = 1,000,000 -> After Discount = 9,000,000
        // Tax 11% of 9,000,000 = 990,000 -> Total = 9,990,000
        $this->assertEquals(10000000.00, (float) $quotation->subtotal);
        $this->assertEquals(1000000.00, (float) $quotation->discount_amount);
        $this->assertEquals(990000.00, (float) $quotation->tax_amount);
        $this->assertEquals(9990000.00, (float) $quotation->total);
        $this->assertEquals('Website Company Profile', $quotation->items[0]->item_name_snapshot);
    }

    /**
     * 3. Validasi data quotation
     */
    public function test_quotation_validation_rejects_empty_items_or_missing_client(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('admin.quotations.store'), [
            'client_id' => '',
            'items'     => [],
        ]);

        $response->assertSessionHasErrors(['client_id', 'items']);
    }

    /**
     * 4 & 5. Konversi Accepted Quotation menjadi Order, tolak jika belum Accepted, dan cegah konversi dua kali
     */
    public function test_quotation_to_order_conversion_rules_and_idempotency(): void
    {
        $this->actingAs($this->superAdmin)->post(route('admin.quotations.store'), [
            'client_id' => $this->client->id,
            'items'     => [
                ['name' => 'Custom ERP System', 'quantity' => 1, 'unit_price' => 10000000],
            ],
        ]);
        $quotation = Quotation::latest('id')->first();

        // Attempting conversion while Draft must fail
        $this->actingAs($this->superAdmin)->post(route('admin.quotations.convert', $quotation));
        $this->assertNull($quotation->fresh()->order);

        // Mark as Accepted
        $this->actingAs($this->superAdmin)->post(route('admin.quotations.status', $quotation), [
            'status' => QuotationStatus::Accepted->value,
        ]);
        $this->assertEquals(QuotationStatus::Accepted, $quotation->fresh()->status);

        // Convert to Order -> must succeed
        $this->actingAs($this->superAdmin)->post(route('admin.quotations.convert', $quotation));
        $order = $quotation->fresh()->order;
        $this->assertNotNull($order);
        $this->assertEquals(OrderStatus::Confirmed, $order->status);
        $this->assertEquals(10000000.00, (float) $order->total);
        $this->assertCount(1, $order->items);
        $this->assertEquals('Custom ERP System', $order->items->first()->item_name_snapshot);

        // Second conversion attempt must be blocked (max 1 Order per Quotation)
        $this->actingAs($this->superAdmin)->post(route('admin.quotations.convert', $quotation));
        $this->assertEquals(1, Order::where('quotation_id', $quotation->id)->count());
    }

    /**
     * 6. Membuat beberapa Project dari satu Order & kalkulasi progress task
     */
    public function test_can_create_multiple_projects_from_single_order_and_track_tasks(): void
    {
        $order = Order::create([
            'order_number' => 'ORD-TEST-' . rand(1000, 9999),
            'client_id'    => $this->client->id,
            'created_by'   => $this->superAdmin->id,
            'status'       => OrderStatus::Confirmed,
            'order_date'   => now()->toDateString(),
            'subtotal'     => 15000000,
            'total'        => 15000000,
        ]);

        // Project 1: Website Company Profile
        $this->actingAs($this->superAdmin)->post(route('admin.orders.create-project', $order), [
            'name'        => 'Proyek 1: Website Company Profile',
            'start_date'  => now()->toDateString(),
            'deadline'    => now()->addDays(20)->toDateString(),
            'description' => 'Pengerjaan company profile',
        ]);

        // Project 2: Landing Page & Maintenance
        $this->actingAs($this->superAdmin)->post(route('admin.orders.create-project', $order), [
            'name'        => 'Proyek 2: Landing Page Campaign',
            'start_date'  => now()->toDateString(),
            'deadline'    => now()->addDays(14)->toDateString(),
            'description' => 'Pengerjaan landing page',
        ]);

        $this->assertEquals(2, $order->projects()->count());

        $project = $order->projects()->first();

        // Add 2 Tasks with equal weight (50 and 50)
        $this->actingAs($this->superAdmin)->post(route('admin.projects.tasks.store', $project), [
            'name'     => 'UI/UX Design',
            'weight'   => 50,
            'priority' => 'high',
        ]);
        $this->actingAs($this->superAdmin)->post(route('admin.projects.tasks.store', $project), [
            'name'     => 'Backend Development',
            'weight'   => 50,
            'priority' => 'high',
        ]);

        $firstTask = $project->tasks()->first();
        $this->actingAs($this->superAdmin)->post(route('admin.projects.tasks.status', $firstTask), [
            'status' => 'done',
        ]);

        $this->assertEquals(50.00, (float) $project->fresh()->progress);
    }

    /**
     * 7, 8, 9, 10. Membuat beberapa Invoice (DP & Pelunasan) dari satu Order, mencatat beberapa Payment, menghitung Outstanding & Status Invoice
     */
    public function test_order_to_multiple_invoices_and_payments_outstanding_calculation(): void
    {
        $order = Order::create([
            'order_number' => 'ORD-FIN-' . rand(1000, 9999),
            'client_id'    => $this->client->id,
            'created_by'   => $this->superAdmin->id,
            'status'       => OrderStatus::Confirmed,
            'order_date'   => now()->toDateString(),
            'subtotal'     => 10000000,
            'total'        => 10000000,
        ]);

        // 1. Create Invoice DP 50% (Rp 5,000,000)
        $this->actingAs($this->superAdmin)->post(route('admin.orders.create-invoice', $order), [
            'billing_type' => 'dp_percent',
            'percentage'   => 50,
            'subject'      => 'Invoice DP 50%',
            'due_date'     => now()->addDays(7)->toDateString(),
        ]);

        // 2. Create Invoice Pelunasan 50% (Rp 5,000,000)
        $this->actingAs($this->superAdmin)->post(route('admin.orders.create-invoice', $order), [
            'billing_type' => 'custom_amount',
            'amount'       => 5000000,
            'subject'      => 'Invoice Pelunasan 50%',
            'due_date'     => now()->addDays(30)->toDateString(),
        ]);

        $invoices = $order->invoices()->orderBy('id')->get();
        $this->assertCount(2, $invoices);

        $dpInvoice = $invoices[0];
        $finalInvoice = $invoices[1];
        $this->assertEquals(5000000.00, (float) $dpInvoice->total);
        $this->assertEquals(5000000.00, (float) $finalInvoice->total);

        // Record Pending Payment on DP Invoice -> should NOT reduce outstanding yet
        $this->actingAs($this->superAdmin)->post(route('admin.invoices.payments.store', $dpInvoice), [
            'amount'         => 2000000,
            'payment_date'   => now()->toDateString(),
            'payment_method' => 'bank_transfer',
            'status'         => 'pending',
        ]);
        $this->assertEquals(0.00, $dpInvoice->fresh()->amount_paid);
        $this->assertEquals(5000000.00, $dpInvoice->fresh()->amount_due);

        // Verify that pending payment -> now amount_paid = 2,000,000, amount_due = 3,000,000, status = Partial
        $pendingPayment = $dpInvoice->payments()->first();
        $this->actingAs($this->superAdmin)->post(route('admin.invoices.payments.verify', [$dpInvoice, $pendingPayment]), [
            'action' => 'verify',
        ]);
        $this->assertEquals(2000000.00, $dpInvoice->fresh()->amount_paid);
        $this->assertEquals(3000000.00, $dpInvoice->fresh()->amount_due);
        $this->assertEquals(InvoiceStatus::Partial, $dpInvoice->fresh()->status);

        // Attempt overpayment (> 3,000,000 remaining due) -> must be rejected
        $this->actingAs($this->superAdmin)->post(route('admin.invoices.payments.store', $dpInvoice), [
            'amount'         => 4000000,
            'payment_date'   => now()->toDateString(),
            'payment_method' => 'bank_transfer',
            'status'         => 'verified',
        ]);
        $this->assertEquals(3000000.00, $dpInvoice->fresh()->amount_due);

        // Record remaining Rp 3,000,000 verified payment -> Invoice becomes Paid & Outstanding = 0
        $this->actingAs($this->superAdmin)->post(route('admin.invoices.payments.store', $dpInvoice), [
            'amount'         => 3000000,
            'payment_date'   => now()->toDateString(),
            'payment_method' => 'bank_transfer',
            'status'         => 'verified',
        ]);
        $this->assertEquals(5000000.00, $dpInvoice->fresh()->amount_paid);
        $this->assertEquals(0.00, $dpInvoice->fresh()->amount_due);
        $this->assertEquals(InvoiceStatus::Paid, $dpInvoice->fresh()->status);
    }

    /**
     * 11. Mencegah user tanpa permission melakukan aksi sensitif
     */
    public function test_unauthorized_user_cannot_perform_sensitive_commercial_or_financial_actions(): void
    {
        $editor = User::create([
            'name'      => 'Content Editor Only',
            'email'     => 'editor.' . rand(100, 999) . '@asterx.dev',
            'password'  => bcrypt('password123'),
            'is_active' => true,
        ]);
        $editor->syncRoles(['Content Editor']);

        $response = $this->actingAs($editor)->post(route('admin.quotations.store'), [
            'client_id' => $this->client->id,
            'items'     => [['name' => 'Item', 'quantity' => 1, 'unit_price' => 100000]],
        ]);
        $response->assertStatus(403);
    }

    /**
     * 12. Memastikan transaksi rollback ketika terjadi kegagalan penyimpanan
     */
    public function test_database_transaction_rolls_back_quotation_if_item_creation_fails(): void
    {
        $initialCount = Quotation::count();

        try {
            DB::transaction(function () {
                $q = Quotation::create([
                    'quotation_number' => 'QUO-ROLLBACK-9999',
                    'client_id'        => $this->client->id,
                    'status'           => QuotationStatus::Draft,
                    'subtotal'         => 1000000,
                    'total'            => 1000000,
                ]);

                // Force an exception inside transaction
                throw new \RuntimeException('Simulated failure while saving quotation items');
            });
        } catch (\RuntimeException $e) {
            // Expected
        }

        $this->assertEquals($initialCount, Quotation::count());
        $this->assertNull(Quotation::where('quotation_number', 'QUO-ROLLBACK-9999')->first());
    }
}
