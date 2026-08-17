<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class MenuItem
 *
 * Representa un elemento (platillo) del menú del restaurante "La Buena Mesa".
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property float $price
 * @property string $category
 * @property bool $is_available
 * @property string|null $image_url
 * @property int|null $branch_id
 */
class MenuItem extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Categorías permitidas para el menú. Centralizadas aquí para que las
     * validaciones (Form Requests) y otras capas reutilicen la misma fuente
     * de verdad.
     */
    public const CATEGORIES = [
        'entrada',
        'plato_fuerte',
        'postre',
        'bebida',
        'acompañamiento',
    ];

    /**
     * Atributos asignables de forma masiva.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'category',
        'is_available',
        'image_url',
        'branch_id',
    ];

    /**
     * Casts de atributos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
            'branch_id' => 'integer',
        ];
    }

    /**
     * Scope para filtrar elementos por categoría.
     */
    public function scopeCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    /**
     * Scope para filtrar solo los elementos disponibles.
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }
}
