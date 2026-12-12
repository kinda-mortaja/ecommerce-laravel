<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use TCG\Voyager\Models\Role;
use Cart;

class ExampleTest extends TestCase
{
    public function test_normal_user_cannot_access_logs()
    {
        $role = Role::firstOrCreate(
            ['name' => 'user'],
            ['display_name' => 'User']
        );

        $user = new User();
        $user->name = 'Test User';
        $user->email = uniqid('test-') . '@example.com';
        $user->password = bcrypt('password');
        $user->role_id = $role->id;
        $user->save();

        $this->actingAs($user)
            ->get('/logs')
            ->assertForbidden();
    }
    public function test_admin_can_access_logs()
    {
        $role = Role::firstOrCreate(
            ['name' => 'admin'],
            ['display_name' => 'Admin']
        );

        $user = new User();
        $user->name = 'Test Admin';
        $user->email = uniqid('admin-') . '@example.com';
        $user->password = bcrypt('password');
        $user->role_id = $role->id;
        $user->save();

        $this->actingAs($user)
            ->get('/logs')
            ->assertStatus(200);
    }
    public function test_checkout_rejects_empty_cart()
    {
        $response = $this->post('/checkout', [
            'email' => uniqid('checkout-') . '@example.com',
            'name' => 'Test Customer',
            'address' => 'Test Address',
            'city' => 'Gaza',
            'province' => 'Gaza',
            'postal_code' => '12345',
            'phone' => '0599000000',
        ]);

        $response->assertRedirect(route('cart.index'));
    }
    public function test_removing_cart_item_clears_coupon()
    {
        $item = Cart::instance('default')->add(
            1,
            'Test Product',
            1,
            10
        );

        session(['coupon' => [
            'code' => 'TEST10',
            'discount' => 10,
        ]]);

        $response = $this->from('/cart')
            ->delete('/cart/' . $item->rowId . '/default');

        $response->assertRedirect('/cart');
        $response->assertSessionMissing('coupon');
    }
}
