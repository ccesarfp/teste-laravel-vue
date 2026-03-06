<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Venda extends Model
{
    protected $fillable = [
        'cliente',
        'total',
        'lucro',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'lucro' => 'decimal:2',
    ];

    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(Produto::class, 'venda_produto')
            ->withPivot(['quantidade', 'preco_unitario', 'subtotal'])
            ->withTimestamps();
    }

    public function calcularTotalELucro(): void
    {
        $this->total = $this->produtos()->sum('subtotal');

        $lucro = 0;
        foreach ($this->produtos as $produto) {
            $lucro += ($produto->pivot->preco_unitario - $produto->custo_medio) * $produto->pivot->quantidade;
        }

        $this->lucro = $lucro;
        $this->save();
    }
}
