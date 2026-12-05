<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Database\Seeders\StorefrontSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(StorefrontSeeder::class);
    }

    public function test_homepage_loads_in_english_and_malayalam(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Best Seller Products');

        // Switching language redirects cleanly to same path without ?lang= and sets cookie
        $redirect = $this->get('/?lang=ml');
        $redirect->assertStatus(302)->assertRedirect('/');
        $redirect->assertCookie('cfh_lang', 'ml');

        // Subsequent visit with session/cookie renders Malayalam
        $this->get('/')->assertStatus(200)->assertSee('ഏറ്റവും കൂടുതൽ വിറ്റഴിക്കപ്പെടുന്നവ');
    }

    public function test_language_switch_preserves_shop_query_parameters(): void
    {
        $response = $this->get('/shop?gender=women&lang=ml');
        $response->assertStatus(302)->assertRedirect('/shop?gender=women');

        $this->get('/shop?gender=women')->assertStatus(200);
    }

    public function test_shop_filtering_and_partial_json_work(): void
    {
        $this->get('/shop')->assertStatus(200)->assertSee('Basic High-Neck Puff Jacket');

        $partial = $this->getJson('/shop?q=Puff&partial=1');
        $partial->assertStatus(200)->assertJsonStructure(['html', 'total']);
        $this->assertGreaterThanOrEqual(1, $partial->json('total'));
    }

    public function test_product_details_and_customisation_preselection(): void
    {
        $product = Product::firstOrFail();

        $this->get('/products/' . $product->slug)
            ->assertStatus(200)
            ->assertSee($product->name);

        $this->get('/customisation?product=' . $product->slug)
            ->assertStatus(200)
            ->assertSee($product->name);
    }

    public function test_customized_items_with_different_measurements_do_not_merge_and_persist_in_order(): void
    {
        $product = Product::where('is_customizable', true)->firstOrFail();

        $this->post('/cart/add', [
            'product_id' => $product->id,
            'size' => 'M',
            'is_customized' => '1',
            'measurement_unit' => 'in',
            'measurements' => ['chest' => 40, 'waist' => 32],
            'fit_preference' => 'Slim Fit',
            'customisation_type' => 'Logo Embroidery',
            'placement' => 'Left Chest',
            'monogram_text' => 'CFH',
        ])->assertRedirect('/cart');

        // Add same product & size with DIFFERENT measurements
        $this->post('/cart/add', [
            'product_id' => $product->id,
            'size' => 'M',
            'is_customized' => '1',
            'measurement_unit' => 'in',
            'measurements' => ['chest' => 42, 'waist' => 34],
            'fit_preference' => 'Regular Fit',
            'customisation_type' => 'Monogram Initials',
            'placement' => 'Sleeve',
            'monogram_text' => 'AB',
        ])->assertRedirect('/cart');

        $cart = session('cart', []);
        $this->assertCount(2, $cart);

        $checkout = $this->post('/checkout', [
            'customer_name' => 'Asha Nair',
            'customer_email' => 'asha@example.com',
            'customer_phone' => '9876543210',
            'shipping_address' => 'MG Road',
            'city' => 'Kochi',
            'postal_code' => '682016',
            'payment_method' => 'cod',
        ]);

        $order = Order::with('items')->firstOrFail();
        $checkout->assertRedirect('/order-confirmation/' . $order->order_number);
        $this->assertCount(2, $order->items);
        $this->assertTrue($order->items[0]->is_customized);
        $this->assertEquals('CFH', $order->items[0]->customization_details['monogram_text']);
        $this->assertEquals('AB', $order->items[1]->customization_details['monogram_text']);
    }
}
