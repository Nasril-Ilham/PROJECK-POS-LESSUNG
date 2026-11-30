<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_menu', 'kategori', 'deskripsi', 'harga', 'foto', 'status_tersedia'])]
class Menu extends Model
{
    protected $table = 'menus';
    protected $primaryKey = 'id_menu';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'status_tersedia' => 'boolean',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'id_menu', 'id_menu');
    }

    public function scopeTersedia(Builder $query): Builder
    {
        return $query->where('status_tersedia', true);
    }
}
