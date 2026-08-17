<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuItemApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_puede_listar_elementos_del_menu(): void
    {
        MenuItem::factory()->count(3)->create();

        $response = $this->getJson('/api/menu-items');

        $response->assertOk()
            ->assertJsonStructure(['success', 'data', 'meta'])
            ->assertJsonCount(3, 'data');
    }

    public function test_puede_crear_un_elemento_del_menu(): void
    {
        $payload = [
            'name' => 'Tacos de Camarón',
            'description' => 'Tacos con camarón empanizado y salsa chipotle.',
            'price' => 7.99,
            'category' => 'entrada',
            'is_available' => true,
        ];

        $response = $this->postJson('/api/menu-items', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Tacos de Camarón');

        $this->assertDatabaseHas('menu_items', ['name' => 'Tacos de Camarón']);
    }

    public function test_falla_la_creacion_con_datos_invalidos(): void
    {
        $response = $this->postJson('/api/menu-items', [
            'name' => '',
            'price' => -5,
            'category' => 'categoria_inexistente',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'price', 'category']);
    }

    public function test_puede_ver_un_elemento_especifico(): void
    {
        $menuItem = MenuItem::factory()->create();

        $response = $this->getJson("/api/menu-items/{$menuItem->id}");

        $response->assertOk()->assertJsonPath('data.id', $menuItem->id);
    }

    public function test_retorna_404_para_elemento_inexistente(): void
    {
        $response = $this->getJson('/api/menu-items/9999');

        $response->assertStatus(404);
    }

    public function test_puede_actualizar_un_elemento_parcialmente(): void
    {
        $menuItem = MenuItem::factory()->create(['price' => 10]);

        $response = $this->patchJson("/api/menu-items/{$menuItem->id}", ['price' => 12.5]);

        $response->assertOk()->assertJsonPath('data.price', 12.5);
        $this->assertEquals(12.5, $menuItem->fresh()->price);
    }

    public function test_puede_eliminar_un_elemento(): void
    {
        $menuItem = MenuItem::factory()->create();

        $response = $this->deleteJson("/api/menu-items/{$menuItem->id}");

        $response->assertOk();
        $this->assertSoftDeleted('menu_items', ['id' => $menuItem->id]);
    }

    public function test_puede_filtrar_por_categoria(): void
    {
        MenuItem::factory()->create(['category' => 'postre']);
        MenuItem::factory()->create(['category' => 'bebida']);

        $response = $this->getJson('/api/menu-items/category/postre');

        $response->assertOk()->assertJsonPath('count', 1);
    }
}
