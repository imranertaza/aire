<?php

namespace Tests\Feature\Product;

use App\Models\FilterOption;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductFilterOption;
use App\Models\Store;
use App\Services\Product\ProductFilterService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ProductFilterWizardTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;
    private ProductCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        Store::create([
            'id'         => 1,
            'name'       => 'Default Store',
            'is_default' => 1,
        ]);

        $this->category = ProductCategory::create([
            'category_name' => 'Commercial Purifiers',
            'slug'          => 'commercial-purifiers',
            'status'        => 1,
        ]);

        $this->product = Product::create([
            'name'     => 'Industrial Air Scrubber 5000',
            'slug'     => 'industrial-air-scrubber-5000',
            'model'    => 'IAS-5000',
            'price'    => 2500.00,
            'quantity' => 10,
            'status'   => 1,
        ]);

        $this->product->categories()->attach($this->category->id);
    }

    public function test_filter_wizard_api_returns_structured_matches(): void
    {
        $response = $this->postJson(route('api.filter-step.query'), [
            'category' => $this->category->slug,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
            ])
            ->assertJsonStructure([
                'status',
                'count',
                'total',
                'available_options',
                'products',
            ]);

        $this->assertGreaterThanOrEqual(1, $response->json('count'));
    }

    public function test_filter_wizard_api_handles_empty_query_gracefully(): void
    {
        $response = $this->postJson(route('api.filter-step.query'), []);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
            ]);
    }

    public function test_product_filter_page_returns_successful_response(): void
    {
        $response = $this->get(route('products.filter', $this->category->slug));

        $response->assertStatus(200);
    }

    public function test_guided_product_finder_routes_return_successful_response(): void
    {
        $response1 = $this->get(route('products.filter-step'));
        $response1->assertStatus(200);

        $response2 = $this->get(route('products.finder'));
        $response2->assertStatus(200);
    }

    public function test_filter_option_supports_guided_finder_fields(): void
    {
        $option = \App\Models\FilterOption::create([
            'name'                  => 'Application Environment',
            'type'                  => 'radio',
            'show_in_catalog'       => 1,
            'show_in_guided_finder' => 1,
            'guided_step_number'    => 1,
            'guided_question'       => '01 WHERE WILL YOU USE IT?',
            'guided_subtitle'       => 'Select environment',
            'has_unknown_option'    => 1,
            'unknown_option_label'  => "I don't know",
            'status'                => 1,
        ]);

        $val = $option->optionValues()->create([
            'name'        => 'Single Room',
            'explanation' => 'Selected: Single Room. Routes user to room solutions.',
            'sort_order'  => 0,
            'status'      => 1,
        ]);

        $this->assertEquals(1, $option->show_in_guided_finder);
        $this->assertEquals(1, $option->guided_step_number);
        $this->assertEquals('01 WHERE WILL YOU USE IT?', $option->guided_question);
        $this->assertEquals('Selected: Single Room. Routes user to room solutions.', $val->explanation);
    }

    public function test_get_filter_steps_data_excludes_db_steps_8_to_10_and_generates_dynamic_result_steps(): void
    {
        $step1 = FilterOption::create([
            'name'                  => 'Application / Environment',
            'type'                  => 'radio',
            'show_in_catalog'       => 0,
            'show_in_guided_finder' => 1,
            'guided_step_number'    => 1,
            'guided_question'       => '01 WHERE WILL YOU USE IT?',
            'guided_subtitle'       => 'APPLICATION / ENVIRONMENT',
            'status'                => 1,
        ]);
        $step1->optionValues()->create(['name' => 'Single Room', 'status' => 1, 'sort_order' => 0]);

        // Even if legacy Step 8/9/10 rows exist in DB with hardcoded mockup strings,
        // getFilterStepsData() keeps only Steps 1-7 from DB and builds clean dynamic result steps 8-10.
        $legacyStep9 = FilterOption::create([
            'name'                  => 'Product Result',
            'type'                  => 'radio',
            'show_in_catalog'       => 0,
            'show_in_guided_finder' => 1,
            'guided_step_number'    => 9,
            'guided_question'       => '09 BROAD FE6 AIRPRO FRESH',
            'status'                => 1,
        ]);
        $legacyStep9->optionValues()->create(['name' => 'BROAD FE6 AirPro Fresh', 'status' => 1, 'sort_order' => 0]);

        $steps = app(ProductFilterService::class)->getFilterStepsData();

        $this->assertCount(4, $steps);
        $this->assertEquals(1, $steps[0]['stepNum']);
        $this->assertEquals('application_environment', $steps[0]['stepId']);
        $this->assertEquals('result_solutions', $steps[1]['stepType']);
        $this->assertEquals(8, $steps[1]['stepNum']);
        $this->assertEquals('result_product', $steps[2]['stepType']);
        $this->assertEquals('09 PRODUCT RESULT', $steps[2]['guided_question']);
        $this->assertEquals('result_summary', $steps[3]['stepType']);
        $this->assertEquals('10 MATCH SUMMARY', $steps[3]['guided_question']);
    }

    public function test_wizard_api_filters_dynamically_by_guided_selections_and_ignores_skip_values(): void
    {
        $appOpt = FilterOption::create([
            'name'                  => 'Application / Environment',
            'type'                  => 'radio',
            'show_in_guided_finder' => 1,
            'guided_step_number'    => 1,
            'status'                => 1,
        ]);
        $singleRoom = $appOpt->optionValues()->create(['name' => 'Single Room', 'status' => 1, 'sort_order' => 0]);
        $carVehicle = $appOpt->optionValues()->create(['name' => 'Car / Vehicle', 'status' => 1, 'sort_order' => 1]);

        $airflowOpt = FilterOption::create([
            'name'                  => 'Airflow',
            'type'                  => 'radio',
            'show_in_guided_finder' => 1,
            'guided_step_number'    => 4,
            'status'                => 1,
        ]);
        $flow300 = $airflowOpt->optionValues()->create(['name' => '100-300 m3/h', 'status' => 1, 'sort_order' => 0]);
        $airflowOpt->optionValues()->create(['name' => "I don't know", 'status' => 1, 'sort_order' => 1]);

        $needsOpt = FilterOption::create([
            'name'                  => 'Air Quality Needs',
            'type'                  => 'checkbox',
            'show_in_guided_finder' => 1,
            'guided_step_number'    => 5,
            'status'                => 1,
        ]);
        $pm25 = $needsOpt->optionValues()->create(['name' => 'Reduce PM2.5', 'status' => 1, 'sort_order' => 0]);

        $budgetOpt = FilterOption::create([
            'name'                  => 'Budget',
            'type'                  => 'radio',
            'show_in_guided_finder' => 1,
            'guided_step_number'    => 7,
            'status'                => 1,
        ]);
        $budgetOpt->optionValues()->create(['name' => '$1,000-$2,500', 'status' => 1, 'sort_order' => 0]);

        $roomUnit = Product::create([
            'name'     => 'Room Fresh Air Unit',
            'slug'     => 'room-fresh-air-unit',
            'model'    => 'RFA-200',
            'price'    => 1499.00,
            'quantity' => 5,
            'status'   => 1,
        ]);

        ProductFilterOption::insert([
            ['product_id' => $roomUnit->id, 'filter_option_id' => $appOpt->id, 'filter_option_value_id' => $singleRoom->id],
            ['product_id' => $roomUnit->id, 'filter_option_id' => $airflowOpt->id, 'filter_option_value_id' => $flow300->id],
            ['product_id' => $roomUnit->id, 'filter_option_id' => $needsOpt->id, 'filter_option_value_id' => $pm25->id],
            ['product_id' => $this->product->id, 'filter_option_id' => $appOpt->id, 'filter_option_value_id' => $carVehicle->id],
        ]);

        // 1. Dynamic selections match only Room Fresh Air Unit (even though Airflow wasn't a legacy param)
        //    and skip values like "i_dont_know" do not exclude it.
        $response = $this->postJson(route('api.filter-step.query'), [
            'selections' => [
                'application_environment' => 'single_room',
                'airflow'                 => 'i_dont_know',
                'air_quality_needs'       => ['reduce_pm25'],
                'budget'                  => '1000_2500',
            ],
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'count'  => 1,
            ]);

        $this->assertEquals('Room Fresh Air Unit', $response->json('best_product.name'));
        $this->assertNotEmpty($response->json('best_product.filter_options'));

        // 2. Selecting specific airflow "100_300_m3_h" still matches Room Fresh Air Unit
        $responseWithFlow = $this->postJson(route('api.filter-step.query'), [
            'selections' => [
                'application_environment' => 'single_room',
                'airflow'                 => '100_300_m3_h',
            ],
        ]);

        $responseWithFlow->assertStatus(200)->assertJson(['count' => 1]);
    }

    public function test_saving_filter_option_invalidates_steps_v10_cache(): void
    {
        Cache::put(ProductFilterService::STEPS_CACHE_KEY, ['stale' => true], 3600);
        $this->assertTrue(Cache::has(ProductFilterService::STEPS_CACHE_KEY));

        FilterOption::create([
            'name'                  => 'Space Size',
            'type'                  => 'radio',
            'show_in_guided_finder' => 1,
            'guided_step_number'    => 3,
            'status'                => 1,
        ]);

        $this->assertFalse(Cache::has(ProductFilterService::STEPS_CACHE_KEY));
    }
}
