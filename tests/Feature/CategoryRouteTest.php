<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_route_returns_view_not_json()
    {
        $category = Category::create([
            'name' => 'Accessories',
            'slug' => 'accessories',
            'icon_url' => 'https://example.com/icon.png',
        ]);

        $response = $this->get('/category/accessories');

        $response->assertStatus(200);
        $response->assertViewIs('products.index');
        $response->assertViewHas('products');
    }

    public function test_category_route_returns_json_when_requested()
    {
        $category = Category::create([
            'name' => 'Accessories',
            'slug' => 'accessories',
            'icon_url' => 'https://example.com/icon.png',
        ]);

        $response = $this->getJson('/category/accessories');

        $response->assertStatus(200);
        $response->assertJson([
            'name' => 'Accessories',
        ]);
    }
}
