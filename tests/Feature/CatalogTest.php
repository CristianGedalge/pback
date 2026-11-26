<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_catalog_lifecycle(): void
    {
        $category = $this->postJson('/api/categories', ['name' => 'Tecnología', 'description' => 'Equipos'])->assertCreated()->json();
        $this->getJson('/api/categories')->assertOk()->assertJsonCount(1)->assertJsonPath('0.products_count', 0);
        $this->putJson('/api/categories/'.$category['id'], ['name' => 'Equipos', 'description' => 'Nueva descripción'])->assertOk()->assertJsonPath('name', 'Equipos');
        $payload = ['name' => 'Teclado', 'sku' => 'TEC-001', 'category_id' => $category['id'], 'price' => 120.50, 'stock' => 10, 'active' => true];
        $product = $this->postJson('/api/products', $payload)->assertCreated()->assertJsonPath('category.name', 'Equipos')->assertJsonPath('price', '120.50')->json();
        $this->getJson('/api/products')->assertOk()->assertJsonCount(1);
        $this->getJson('/api/products/'.$product['id'])->assertOk();
        $this->getJson('/api/categories/'.$category['id'])->assertOk()->assertJsonPath('products_count', 1);
        $this->deleteJson('/api/categories/'.$category['id'])->assertStatus(409);
        $this->putJson('/api/products/'.$product['id'], [...$payload, 'stock' => 3, 'active' => false])->assertOk()->assertJsonPath('stock', 3)->assertJsonPath('active', false);
        $this->deleteJson('/api/products/'.$product['id'])->assertNoContent();
        $this->deleteJson('/api/categories/'.$category['id'])->assertNoContent();
        $this->assertDatabaseCount('products', 0);
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_invalid_data_and_duplicates_are_rejected(): void
    {
        $this->postJson('/api/categories', [])->assertUnprocessable()->assertJsonValidationErrors('name');
        $category = $this->postJson('/api/categories', ['name' => 'Oficina'])->assertCreated()->json();
        $this->postJson('/api/categories', ['name' => 'Oficina'])->assertUnprocessable()->assertJsonValidationErrors('name');
        $payload = ['name' => 'Cuaderno', 'sku' => 'OFI-001', 'category_id' => $category['id'], 'price' => 20, 'stock' => 5, 'active' => true];
        $this->postJson('/api/products', $payload)->assertCreated();
        $this->postJson('/api/products', $payload)->assertUnprocessable()->assertJsonValidationErrors('sku');
        $this->postJson('/api/products', [...$payload, 'sku' => 'OFI-002', 'category_id' => 999, 'price' => -1, 'stock' => -2])->assertUnprocessable()->assertJsonValidationErrors(['category_id', 'price', 'stock']);
        $this->postJson('/api/products', [...$payload, 'sku' => 'OFI-003', 'price' => '20.999', 'stock' => 1.5])->assertUnprocessable()->assertJsonValidationErrors(['price', 'stock']);
        $this->getJson('/api/products/999')->assertNotFound();
    }

    public function test_frontend_origin_is_allowed(): void
    {
        $this->options('/api/products', [], ['Origin' => 'http://localhost:5173', 'Access-Control-Request-Method' => 'POST'])->assertSuccessful()->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173');
    }
}
