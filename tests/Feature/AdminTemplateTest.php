<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTemplateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PermissionSeeder::class);
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create()->assignRole($role);
    }

    private function order(float $total, string $status, string $when): Order
    {
        $order = Order::create([
            'user_id' => $this->userWithRole('customer')->id, 'name' => 'X', 'phone' => '1',
            'address' => 'A', 'city' => 'C', 'postcode' => 'P', 'subtotal' => $total,
            'shipping_name' => 'S', 'shipping_charge' => 0, 'total' => $total,
            'payment_method' => 'cod', 'status' => $status,
        ]);
        $order->forceFill(['created_at' => $when])->save();

        return $order;
    }

    public function test_admin_pages_use_the_template(): void
    {
        $this->actingAs($this->userWithRole('admin'))->get('/admin/products')->assertOk()
            ->assertSee('admin-template/css/styles.css')
            ->assertSee('admin-template/js/scripts.js')
            ->assertSee('id="sidebarToggle"', false)
            ->assertSee('<li class="breadcrumb-item active">Products</li>', false);
    }

    public function test_the_menu_shows_only_the_users_own_links(): void
    {
        $this->actingAs($this->userWithRole('staff'))->get('/admin')->assertOk()
            ->assertSee(['/admin/products', '/admin/orders', '/admin/posts'])
            ->assertDontSee(['/admin/users', '/admin/roles', '>People<'], false);

        $this->actingAs($this->userWithRole('delivery'))->get('/admin')->assertOk()
            ->assertSee('/admin/my-deliveries')
            ->assertDontSee(['>Shop<', '/admin/products'], false)
            ->assertSee('Choose a page in the menu');
    }

    public function test_only_users_who_may_see_reports_get_sales_and_the_chart(): void
    {
        $this->actingAs($this->userWithRole('staff'))->get('/admin')
            ->assertSee('Pending orders')
            ->assertDontSee(['Delivered sales', 'salesChart', 'dashboard-chart']);

        $this->actingAs($this->userWithRole('admin'))->get('/admin')
            ->assertSee(['Delivered sales', 'salesChart', 'dashboard-chart']);
    }

    public function test_the_chart_has_seven_days_and_skips_cancelled_orders(): void
    {
        $this->order(500, 'pending', now()->toDateTimeString());
        $this->order(250, 'delivered', now()->toDateTimeString());
        $this->order(999, 'cancelled', now()->toDateTimeString());
        $this->order(100, 'pending', now()->subDays(2)->toDateTimeString());
        $this->order(777, 'pending', now()->subDays(10)->toDateTimeString());

        $chart = $this->actingAs($this->userWithRole('admin'))->get('/admin')->viewData('chart');

        $this->assertCount(7, $chart['labels']);
        $this->assertSame(today()->format('D j M'), end($chart['labels']));
        $this->assertSame([0.0, 0.0, 0.0, 0.0, 100.0, 0.0, 750.0], $chart['totals']);
    }
}
