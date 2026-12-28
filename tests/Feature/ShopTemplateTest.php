<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ShopTemplateTest extends TestCase
{
    use RefreshDatabase;

    private function product(Category $category, string $name): Product
    {
        return Product::create([
            'category_id' => $category->id, 'name' => $name,
            'description' => 'D', 'price' => 100, 'stock' => 5,
        ]);
    }

    public function test_the_html_page_loads_the_template_css(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('shop-template/css/styles.css')
            ->assertInertia(fn (Assert $page) => $page->component('Home'));
    }

    public function test_product_page_sends_up_to_four_related_products(): void
    {
        $lamps = Category::create(['name' => 'Lamps']);
        $bags = Category::create(['name' => 'Bags']);
        $lamp = $this->product($lamps, 'Desk lamp');
        foreach (range(1, 5) as $n) {
            $this->product($lamps, "Lamp $n");
        }
        $this->product($bags, 'School bag');

        $this->get("/products/{$lamp->id}")->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('ProductShow')
                ->where('product.id', $lamp->id)
                ->has('related', 4)
                ->where('related', fn ($related) => collect($related)
                    ->every(fn ($item) => $item['category_id'] === $lamps->id
                        && $item['id'] !== $lamp->id)));
    }
}
