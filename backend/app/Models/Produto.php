<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Produto extends Model
{
    protected $fillable = [
        'nome',
        'custo_medio',
        'preco_venda',
        'estoque',
    ];

    protected $casts = [
        'custo_medio' => 'decimal:2',
        'preco_venda' => 'decimal:2',
    ];

    public function compras(): BelongsToMany
    {
        return $this->belongsToMany(Compra::class, 'compra_produto')
            ->withPivot(['quantidade', 'preco_unitario', 'subtotal'])
            ->withTimestamps();
    }

    public function vendas(): BelongsToMany
    {
        return $this->belongsToMany(Venda::class, 'venda_produto')
            ->withPivot(['quantidade', 'preco_unitario', 'subtotal'])
            ->withTimestamps();
    }

    public function atualizarCustoMedio(float $novoCusto, int $quantidade): void
    {
        $estoqueAtual = $this->estoque;
        $custoMedioAtual = $this->custo_medio;

        if ($estoqueAtual == 0) {
            $this->custo_medio = $novoCusto;
        } else {
            $totalCustoAtual = $estoqueAtual * $custoMedioAtual;
            $totalCustoNovo = $quantidade * $novoCusto;
            $novoEstoque = $estoqueAtual + $quantidade;

            $this->custo_medio = ($totalCustoAtual + $totalCustoNovo) / $novoEstoque;
        }

        $this->estoque += $quantidade;
        $this->save();
    }

    public function baixarEstoque(int $quantidade): bool
    {
        if ($this->estoque < $quantidade) {
            return false;
        }

        $this->estoque -= $quantidade;
        $this->save();

        return true;
    }
}
