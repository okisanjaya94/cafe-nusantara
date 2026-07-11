<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class RootTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_access_users_page(): void
    {
        $admin = User::where('email', 'admin@cafe.com')->first();
        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertStatus(200);
        $this->actingAs($admin)
            ->get('/admin/users/create')
            ->assertStatus(200);
    }

    public function test_admin_can_create_user(): void
    {
        $admin = User::where('email', 'admin@cafe.com')->first();
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Test User',
            'email' => 'test@cafe.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'cashier',
        ])->assertStatus(302);

        $this->assertDatabaseHas('users', ['email' => 'test@cafe.com', 'role' => 'cashier']);
    }

    public function test_admin_can_delete_user(): void
    {
        $admin = User::where('email', 'admin@cafe.com')->first();
        $target = User::create([
            'name' => 'Temp User',
            'email' => 'temp@cafe.com',
            'password' => bcrypt('password'),
            'role' => 'cashier',
        ]);

        $this->actingAs($admin)
            ->delete('/admin/users/' . $target->id)
            ->assertStatus(302);

        $this->assertDatabaseMissing('users', ['email' => 'temp@cafe.com']);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::where('email', 'admin@cafe.com')->first();

        $this->actingAs($admin)
            ->delete('/admin/users/' . $admin->id)
            ->assertStatus(302);

        $this->assertDatabaseHas('users', ['email' => 'admin@cafe.com']);
    }

    public function test_cashier_cannot_access_users_page(): void
    {
        $cashier = User::where('email', 'kasir@cafe.com')->first();
        $this->actingAs($cashier)
            ->get('/admin/users')
            ->assertStatus(403);
    }

    public function test_cashier_can_void_order(): void
    {
        $cashier = User::where('email', 'kasir@cafe.com')->first();
        $menu = Menu::first();

        $this->actingAs($cashier)->post('/cashier/orders', [
            'items' => [['menu_id' => $menu->id, 'quantity' => 1]],
            'payment_method' => 'cash',
            'paid_amount' => 50000,
        ])->assertStatus(302);

        $order = Order::latest()->first();
        $this->assertEquals('paid', $order->status);

        $this->actingAs($cashier)
            ->post('/cashier/orders/' . $order->id . '/void')
            ->assertStatus(302);

        $order->refresh();
        $this->assertEquals('cancelled', $order->status);
    }

    public function test_pos_page_has_recent_orders_and_last_order(): void
    {
        $cashier = User::where('email', 'kasir@cafe.com')->first();
        $menu = Menu::first();

        $this->actingAs($cashier)->post('/cashier/orders', [
            'items' => [['menu_id' => $menu->id, 'quantity' => 1]],
            'payment_method' => 'qris',
            'paid_amount' => $menu->price,
        ]);

        $response = $this->actingAs($cashier)->get('/cashier/pos');
        $response->assertStatus(200);
        $response->assertInertia(fn($page) => $page
            ->has('recentOrders')
            ->has('lastOrder')
        );
    }
    public function test_public_pages_load(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/menu')->assertStatus(200);
        $this->get('/blog')->assertStatus(200);
        $this->get('/blog/sejarah-kopi-nusantara-yang-mendunia')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
    }

    public function test_admin_can_access_admin_pages(): void
    {
        $admin = User::where('email', 'admin@cafe.com')->first();
        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertStatus(200);
        $this->actingAs($admin)
            ->get('/admin/menus')
            ->assertStatus(200);
        $this->actingAs($admin)
            ->get('/admin/blogs')
            ->assertStatus(200);
        $this->actingAs($admin)
            ->get('/admin/orders')
            ->assertStatus(200);
        $this->actingAs($admin)
            ->get('/admin/profile')
            ->assertStatus(200);
    }

    public function test_cashier_can_access_pos(): void
    {
        $cashier = User::where('email', 'kasir@cafe.com')->first();
        $this->actingAs($cashier)
            ->get('/cashier/pos')
            ->assertStatus(200);
    }

    public function test_admin_can_access_pos_too(): void
    {
        $admin = User::where('email', 'admin@cafe.com')->first();
        $this->actingAs($admin)
            ->get('/cashier/pos')
            ->assertStatus(200);
    }

    public function test_guest_cannot_access_admin_pages(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/cashier/pos')->assertRedirect('/login');
    }

    public function test_cashier_cannot_access_admin_pages(): void
    {
        $cashier = User::where('email', 'kasir@cafe.com')->first();
        $this->actingAs($cashier)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_post_order_via_cashier_pos(): void
    {
        $cashier = User::where('email', 'kasir@cafe.com')->first();
        $menu = Menu::first();

        $response = $this->actingAs($cashier)->post('/cashier/orders', [
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 2]
            ],
            'payment_method' => 'cash',
            'paid_amount' => 100000,
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('orders', ['payment_method' => 'cash', 'status' => 'paid']);
        $this->assertDatabaseHas('order_items', ['menu_id' => $menu->id]);
    }

    public function test_admin_can_view_order_detail(): void
    {
        $admin = User::where('email', 'admin@cafe.com')->first();
        $cashier = User::where('email', 'kasir@cafe.com')->first();
        $menu = Menu::first();

        $order = Order::create([
            'cashier_id' => $cashier->id,
            'order_number' => 'ORD-TEST-001',
            'total' => $menu->price * 2,
            'paid_amount' => 100000,
            'change_amount' => 100000 - ($menu->price * 2),
            'payment_method' => 'cash',
            'status' => 'paid',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'quantity' => 2,
            'price' => $menu->price,
            'subtotal' => $menu->price * 2,
        ]);

        $this->actingAs($admin)
            ->get('/admin/orders/' . $order->id)
            ->assertStatus(200);
    }
}
