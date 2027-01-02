<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\ContentSeeder;
use Database\Seeders\ProjectSeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_renders_active_products_and_supports_search_and_sorting(): void
    {
        $this->seed(SettingSeeder::class);
        $this->seed(ContentSeeder::class);

        Product::create([
            'number_label' => '99',
            'title' => 'Archived Hidden Cabinet',
            'description' => 'Should never appear publicly.',
            'sort_order' => 99,
            'is_active' => false,
        ]);

        $response = $this->get(route('products.index'));
        $response->assertSuccessful();
        $response->assertSee('Kitchen Cabinets');
        $response->assertSee('Wardrobes & Closets');
        $response->assertDontSee('Archived Hidden Cabinet');

        $searchResponse = $this->get(route('products.index', ['q' => 'Kitchen']));
        $searchResponse->assertSuccessful();
        $searchResponse->assertSee('Search: "Kitchen"', false);
        $searchResponse->assertViewHas('products', function ($items): bool {
            return $items->count() === 1 && $items->first()->title === 'Kitchen Cabinets';
        });

        $sortedResponse = $this->get(route('products.index', ['sort' => 'alpha']));
        $sortedResponse->assertSuccessful();
        $sortedResponse->assertViewHas('products', function ($items): bool {
            return $items->first()->title === 'Aluminium Windows & Doors';
        });

        $categoryResponse = $this->get(route('products.index', ['category' => 'Kitchens']));
        $categoryResponse->assertSuccessful();
        $categoryResponse->assertViewHas('products', function ($items): bool {
            return $items->count() === 1 && $items->first()->title === 'Kitchen Cabinets';
        });
    }

    public function test_product_detail_renders_active_product_and_returns_404_for_inactive(): void
    {
        $this->seed(SettingSeeder::class);
        $this->seed(ContentSeeder::class);

        $activeProduct = Product::where('is_active', true)->firstOrFail();
        $inactiveProduct = Product::create([
            'number_label' => '98',
            'title' => 'Draft Hidden Product',
            'description' => 'Draft description.',
            'sort_order' => 98,
            'is_active' => false,
        ]);

        $response = $this->get(route('products.show', $activeProduct));
        $response->assertSuccessful();
        $response->assertSee($activeProduct->title);
        $response->assertSee($activeProduct->description);

        $this->get(route('products.show', $inactiveProduct))->assertNotFound();
    }

    public function test_all_editorial_subpages_render_backend_data(): void
    {
        $this->seed(SettingSeeder::class);
        $this->seed(ContentSeeder::class);
        $this->seed(ProjectSeeder::class);

        $this->get(route('solutions.index'))
            ->assertSuccessful()
            ->assertSee('WHOLE-HOME SOLUTIONS')
            ->assertSee('Project Management')
            ->assertSee('Global Supply Network');

        $this->get(route('about.index'))
            ->assertSuccessful()
            ->assertSee('A local partner with a global supply vision.')
            ->assertSee('Bole Luxury Villa Interior');

        $this->get(route('process.index'))
            ->assertSuccessful()
            ->assertSee('STEP 01')
            ->assertSee('Project Brief')
            ->assertSee('Delivery & Installation');

        $this->get(route('showroom.index'))
            ->assertSuccessful()
            ->assertSee('Signature Interiors')
            ->assertSee('Kitchen Solutions');

        $this->get(route('contact.index'))
            ->assertSuccessful()
            ->assertSee('Tell us what you are building.')
            ->assertSee('name="full_name"', false)
            ->assertSee(route('quote-requests.store'));
    }
}
