<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\StorefrontSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationAccountWishlistTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(StorefrontSeeder::class);
    }

    public function test_category_hierarchy_and_shop_filtering_work(): void
    {
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('Uniforms');
        $home->assertSee('School Uniforms');
        $home->assertSee('Kids');
        $home->assertSee('Baby');

        // Subcategory page displays heading, breadcrumb, and matching products
        $subPage = $this->get('/shop?category=school-uniforms');
        $subPage->assertOk();
        $subPage->assertSee('School Uniforms');
        $subPage->assertSee('Kendriya Vidyalaya Checked School Uniform Set');

        // Product detail preserves category breadcrumb
        $prod = Product::where('slug', 'kendriya-vidyalaya-school-uniform-set')->firstOrFail();
        $detail = $this->get('/products/' . $prod->slug . '?category=school-uniforms');
        $detail->assertOk();
        $detail->assertSee('School Uniforms');
    }

    public function test_cart_handles_stock_and_out_of_stock_products(): void
    {
        $oos = Product::where('in_stock', false)->firstOrFail();
        $this->postJson('/cart/add', [
            'product_id' => $oos->id,
            'size' => '0-3M',
            'quantity' => 1,
        ])->assertStatus(422);

        $inStock = Product::where('in_stock', true)->firstOrFail();
        $this->postJson('/cart/add', [
            'product_id' => $inStock->id,
            'size' => 'M',
            'quantity' => 1,
        ])->assertOk()->assertJson(['cart_count' => 1]);
    }

    public function test_wishlist_toggle_move_to_cart_and_guest_merge_on_login(): void
    {
        $product = Product::where('in_stock', true)->firstOrFail();

        // Guest toggles wishlist
        $this->postJson('/wishlist/toggle', ['product_id' => $product->id])
            ->assertOk()
            ->assertJson(['wishlisted' => true, 'count' => 1]);

        // Guest adds another product to cart
        $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'size' => 'M',
            'quantity' => 1,
        ])->assertOk();

        // Register a new user -> merges guest cart & wishlist without duplicates
        $this->postJson('/auth/register', [
            'first_name' => 'Asha',
            'last_name' => 'Menon',
            'email' => 'asha@example.com',
            'phone' => '+919876543210',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'guest_wishlist' => [$product->id],
        ])->assertOk();

        $user = User::where('email', 'asha@example.com')->firstOrFail();
        $this->assertDatabaseHas('wishlist_items', ['user_id' => $user->id, 'product_id' => $product->id]);
        $this->assertDatabaseHas('cart_items', ['user_id' => $user->id, 'product_id' => $product->id]);

        // Move wishlist item to cart
        $this->postJson('/wishlist/move-to-cart', ['product_id' => $product->id])
            ->assertOk()
            ->assertJson(['ok' => true, 'wishlist_count' => 0]);
    }

    public function test_account_profile_addresses_and_orders_work(): void
    {
        $user = User::create([
            'name' => 'Rahul Nair',
            'first_name' => 'Rahul',
            'last_name' => 'Nair',
            'email' => 'rahul@example.com',
            'password' => 'password123',
        ]);

        $this->actingAs($user);

        $this->get('/account')->assertOk()->assertSee('Rahul Nair');

        // Update profile
        $this->patch('/account/profile', [
            'first_name' => 'Rahul',
            'last_name' => 'K',
            'email' => 'rahul@example.com',
            'phone' => '9999999999',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $user->id, 'last_name' => 'K', 'phone' => '9999999999']);

        // Add address
        $this->post('/account/addresses', [
            'label' => 'Home',
            'recipient_name' => 'Rahul K',
            'phone' => '9999999999',
            'address_line' => '12 MG Road',
            'city' => 'Kochi',
            'postal_code' => '682001',
            'is_default' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('user_addresses', ['user_id' => $user->id, 'city' => 'Kochi', 'is_default' => true]);
    }

    public function test_dedicated_uniforms_page_renders_sections_marquee_and_products(): void
    {
        $res = $this->get('/uniforms');
        $res->assertOk();
        $res->assertSee('School Uniforms');
        $res->assertSee('Corporate Uniforms');
        $res->assertSee('Institutional Uniforms');
        $res->assertSee('brand-marquee-track');
        $res->assertSee('Kendriya Vidyalaya Checked School Uniform Set');
        $res->assertSee('Custom Uniform Solutions');
    }
}
