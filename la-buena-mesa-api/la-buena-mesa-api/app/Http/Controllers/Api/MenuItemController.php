<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controlador REST para la gestión del menú del restaurante "La Buena Mesa".
 *
 * Responsabilidades:
 *  - Recibir la petición HTTP y delegar la validación a los Form Requests.
 *  - Orquestar las operaciones sobre el modelo Eloquent MenuItem.
 *  - Delegar la serialización de la respuesta al API Resource.
 *
 * La lógica de negocio se mantiene deliberadamente simple porque el dominio
 * (gestión de un menú) no lo requiere; si creciera (p. ej. reglas de
 * disponibilidad por sucursal, sincronización con POS), se recomienda
 * extraerla a una capa de Servicios/Actions para mantener el controlador
 * delgado.
 */
class MenuItemController extends Controller
{
    /**
     * GET /api/menu-items
     * Lista todos los elementos del menú, con soporte opcional de filtros
     * por query string (?category=, ?available=1, ?search=) y paginación.
     */
    public function index(Request $request): JsonResponse
    {
        $query = MenuItem::query();

        if ($request->filled('category')) {
            $query->category($request->string('category'));
        }

        if ($request->has('available')) {
            $query->where('is_available', $request->boolean('available'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where('name', 'like', "%{$search}%");
        }

        $perPage = min((int) $request->integer('per_page', 15), 100);
        $menuItems = $query->orderBy('category')->orderBy('name')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => MenuItemResource::collection($menuItems->items()),
            'meta' => [
                'current_page' => $menuItems->currentPage(),
                'last_page' => $menuItems->lastPage(),
                'per_page' => $menuItems->perPage(),
                'total' => $menuItems->total(),
            ],
        ]);
    }

    /**
     * POST /api/menu-items
     * Crea un nuevo elemento del menú.
     */
    public function store(StoreMenuItemRequest $request): JsonResponse
    {
        $menuItem = MenuItem::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Elemento del menú creado correctamente.',
            'data' => new MenuItemResource($menuItem),
        ], 201);
    }

    /**
     * GET /api/menu-items/{menuItem}
     * Muestra el detalle de un elemento específico.
     * Gracias al Route Model Binding, Laravel resuelve automáticamente el
     * modelo o lanza un 404 si no existe.
     */
    public function show(MenuItem $menuItem): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new MenuItemResource($menuItem),
        ]);
    }

    /**
     * PUT/PATCH /api/menu-items/{menuItem}
     * Actualiza un elemento existente (total o parcialmente).
     */
    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem): JsonResponse
    {
        $menuItem->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Elemento del menú actualizado correctamente.',
            'data' => new MenuItemResource($menuItem->fresh()),
        ]);
    }

    /**
     * DELETE /api/menu-items/{menuItem}
     * Elimina (soft delete) un elemento del menú.
     */
    public function destroy(MenuItem $menuItem): JsonResponse
    {
        $menuItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Elemento del menú eliminado correctamente.',
        ], 200);
    }

    /**
     * GET /api/menu-items/category/{category}
     * Filtra los elementos del menú por categoría.
     */
    public function byCategory(string $category): JsonResponse
    {
        $menuItems = MenuItem::query()
            ->category($category)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'category' => $category,
            'count' => $menuItems->count(),
            'data' => MenuItemResource::collection($menuItems),
        ]);
    }
}
