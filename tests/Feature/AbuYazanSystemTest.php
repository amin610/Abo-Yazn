<?php

namespace Tests\Feature;

use App\Livewire\Staff\InternalOrderCreator;
use App\Livewire\Staff\OrdersManager;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\OrderPlacementService;
use App\Services\SalesReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class AbuYazanSystemTest extends TestCase
{
    use RefreshDatabase;

    private function createStaff(string $role): User
    {
        return User::factory()->create([
            'role' => $role,
            'email_verified_at' => now(),
        ]);
    }

    private function seedSampleMenu(): array
    {
        $category = Category::create([
            'name' => 'سندويشات',
            'slug' => 'sandwiches-' . Str::random(6),
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'شاورما أبو يزن',
            'slug' => 'shawerma-' . Str::random(6),
            'description' => 'شاورما طازجة',
            'base_price' => null,
            'is_available' => true,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'كبير',
            'price' => 120.00,
            'is_available' => true,
        ]);

        return [$category, $product, $variant];
    }

    public function test_guest_cannot_access_staff_routes_and_cashier_is_forbidden_from_admin_routes(): void
    {
        $this->get('/staff/dashboard')->assertRedirect('/staff/login');
        $this->get('/staff/catalog')->assertRedirect('/staff/login');
        $this->get('/staff/reports')->assertRedirect('/staff/login');

        $cashier = $this->createStaff('cashier');
        $this->actingAs($cashier)->get('/staff/dashboard')->assertOk();
        $this->actingAs($cashier)->get('/staff/orders/create')->assertOk();
        $this->actingAs($cashier)->get('/staff/catalog')->assertForbidden();
        $this->actingAs($cashier)->get('/staff/reports')->assertForbidden();

        $admin = $this->createStaff('admin');
        $this->actingAs($admin)->get('/staff/catalog')->assertOk();
        $this->actingAs($admin)->get('/staff/reports')->assertOk();
    }

    public function test_order_placement_service_computes_server_totals_and_ignores_client_tampering(): void
    {
        [, $product, $variant] = $this->seedSampleMenu();
        $service = app(OrderPlacementService::class);

        $order = $service->createOrder(
            [
                'customer_name' => 'أحمد علي',
                'customer_phone' => '01012345678',
                'order_type' => 'takeaway',
                'payment_method' => 'cash',
                'total' => 1.00,
            ],
            [
                [
                    'product_id' => $product->id,
                    'variant_id' => $variant->id,
                    'price' => 1.00,
                    'quantity' => 2,
                ],
            ],
            'online',
            null
        );

        $this->assertEquals(240.00, (float) $order->subtotal);
        $this->assertEquals(240.00, (float) $order->total);
        $this->assertNotEmpty($order->order_reference);
    }

    public function test_staff_can_create_internal_order_and_update_status(): void
    {
        [, $product, $variant] = $this->seedSampleMenu();
        $cashier = $this->createStaff('cashier');

        $this->actingAs($cashier);

        Livewire::test(InternalOrderCreator::class)
            ->call('addItem', $product->id)
            ->set('customer_name', 'طاولة 4')
            ->set('order_type', 'dine_in')
            ->call('createInternalOrder')
            ->assertHasNoErrors();

        $order = Order::where('order_source', 'internal')->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals('dine_in', $order->order_type);
        $this->assertEquals(120.00, (float) $order->total);

        Livewire::test(OrdersManager::class)
            ->call('updateOrderStatus', $order->id, 'preparing')
            ->assertHasNoErrors();

        $this->assertEquals('preparing', $order->fresh()->status);
    }

    public function test_sales_report_service_excludes_cancelled_orders_and_exports_csv(): void
    {
        $customer = Customer::create([
            'name' => 'عميل تجربة',
            'phone' => '01099998888',
        ]);

        Order::create([
            'order_reference' => 'AY-TEST-001',
            'customer_id' => $customer->id,
            'order_source' => 'online',
            'order_type' => 'takeaway',
            'status' => 'delivered',
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'subtotal' => 200.00,
            'delivery_fee' => 0.00,
            'discount' => 0.00,
            'total' => 200.00,
        ]);

        Order::create([
            'order_reference' => 'AY-TEST-002',
            'customer_id' => $customer->id,
            'order_source' => 'online',
            'order_type' => 'takeaway',
            'status' => 'cancelled',
            'payment_method' => 'cash',
            'payment_status' => 'unpaid',
            'subtotal' => 500.00,
            'delivery_fee' => 0.00,
            'discount' => 0.00,
            'total' => 500.00,
        ]);

        $reportService = app(SalesReportService::class);
        $summary = $reportService->buildSummary(['preset' => 'today']);

        $this->assertEquals(200.00, $summary['gross_revenue']);
        $this->assertEquals(2, $summary['total_orders']);
        $this->assertEquals(1, $summary['cancelled_orders']);

        $csv = $reportService->exportCsvContent(['preset' => 'today']);
        $this->assertStringContainsString('AY-TEST-001', $csv);
    }
}