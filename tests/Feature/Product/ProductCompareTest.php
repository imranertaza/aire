<?php

namespace Tests\Feature\Product;

use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeGroup;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ProductCompareTest extends TestCase
{
    use RefreshDatabase;

    public function test_compare_page_shows_only_compare_group_attributes(): void
    {
        $compareGroup = ProductAttributeGroup::create([
            'name'       => 'Compare',
            'sort_order' => 0,
            'status'     => 1,
        ]);

        $techGroup = ProductAttributeGroup::create([
            'name'       => 'Technical Specifications',
            'sort_order' => 1,
            'status'     => 1,
        ]);

        $store = Store::create([
            'name'   => 'Default Store',
            'status' => 1,
        ]);

        $product = Product::create([
            'name'       => 'Aire Test Purifier',
            'slug'       => 'aire-test-purifier',
            'store_id'   => $store->id,
            'price'      => 499.00,
            'quantity'   => 10,
            'status'     => 1,
            'sort_order' => 1,
        ]);

        ProductAttribute::create([
            'product_id'         => $product->id,
            'attribute_group_id' => $compareGroup->id,
            'name'               => 'CADR Compare Spec',
            'details'            => '450 m3/h',
            'sort_order'         => 1,
            'status'             => 1,
        ]);

        ProductAttribute::create([
            'product_id'         => $product->id,
            'attribute_group_id' => $techGroup->id,
            'name'               => 'Internal Tech Only Spec',
            'details'            => 'Hidden from compare',
            'sort_order'         => 1,
            'status'             => 1,
        ]);

        $response = $this->withSession(['compare' => [$product->id]])->get('/compare');

        $response->assertStatus(200);
        $response->assertSee('CADR Compare Spec');
        $response->assertSee('450 m3/h');
        $response->assertDontSee('Internal Tech Only Spec');
        $response->assertDontSee('Hidden from compare');
    }

    public function test_system_compare_group_cannot_be_deleted_or_deactivated(): void
    {
        $user = User::factory()->create();
        $deletePerm = Permission::firstOrCreate(['name' => 'delete-attribute-groups', 'guard_name' => 'user']);
        $editPerm = Permission::firstOrCreate(['name' => 'edit-attribute-groups', 'guard_name' => 'user']);
        $user->givePermissionTo([$deletePerm, $editPerm]);

        $compareGroup = ProductAttributeGroup::create([
            'name'       => 'Compare',
            'sort_order' => 0,
            'status'     => 1,
        ]);

        $generalSpecsGroup = ProductAttributeGroup::create([
            'name'       => 'General Specifications',
            'sort_order' => 1,
            'status'     => 1,
        ]);

        foreach ([$compareGroup, $generalSpecsGroup] as $protectedGroup) {
            $this->actingAs($user, 'user')
                ->deleteJson("/api/product-attribute-groups/{$protectedGroup->id}")
                ->assertStatus(422);

            $this->actingAs($user, 'user')
                ->patchJson("/api/product-attribute-groups/{$protectedGroup->id}/toggle-status")
                ->assertStatus(422);

            $this->assertDatabaseHas('product_attribute_groups', [
                'id'     => $protectedGroup->id,
                'name'   => $protectedGroup->name,
                'status' => 1,
            ]);
        }
    }
}
