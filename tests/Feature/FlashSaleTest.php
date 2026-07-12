<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlashSaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_flash_sale_products_are_shown_on_user_dashboard(): void
    {
        $user = User::factory()->create();

        Product::create([
            'name' => 'Flash Product',
            'price' => 5000,
            'category' => 'Elektronik',
            'description' => 'Contoh produk flash sale',
            'image' => 'dummy.jpg',
            'is_flash_sale' => true,
            'flash_sale_price' => 4000,
        ]);

        $response = $this->actingAs($user, 'web')->get(route('user.dashboard'));

        $response->assertOk();
        $response->assertSee('Flash Sale');
        $response->assertSee('Flash Product');
        $response->assertSee('4000');
    }
}
