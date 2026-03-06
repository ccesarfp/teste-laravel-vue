<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Venda;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VendaController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'cliente' => 'required|string|max:100',
                'produtos' => 'required|array|min:1',
                'produtos.*.id' => 'required|exists:produtos,id',
                'produtos.*.quantidade' => 'required|integer|min:1',
                'produtos.*.preco_unitario' => 'required|numeric|min:0.01',
            ]);

            return DB::transaction(function () use ($validated) {
                foreach ($validated['produtos'] as $produtoData) {
                    $produto = Produto::find($produtoData['id']);
                    if ($produto->estoque < $produtoData['quantidade']) {
                        return response()->json([
                            'message' => "Estoque insuficiente para o produto: {$produto->nome}",
                            'produto' => $produto->nome,
                            'estoque_disponivel' => $produto->estoque,
                            'quantidade_solicitada' => $produtoData['quantidade']
                        ], 422);
                    }
                }

                $venda = Venda::create([
                    'cliente' => $validated['cliente'],
                    'total' => 0,
                    'lucro' => 0,
                ]);

                $total = 0;
                $lucro = 0;
                $produtosAttach = [];

                foreach ($validated['produtos'] as $produtoData) {
                    $produto = Produto::find($produtoData['id']);
                    $subtotal = $produtoData['quantidade'] * $produtoData['preco_unitario'];
                    $total += $subtotal;
                    $lucro += ($produtoData['preco_unitario'] - $produto->custo_medio) * $produtoData['quantidade'];

                    $produtosAttach[$produtoData['id']] = [
                        'quantidade' => $produtoData['quantidade'],
                        'preco_unitario' => $produtoData['preco_unitario'],
                        'subtotal' => $subtotal,
                    ];

                    $produto->baixarEstoque($produtoData['quantidade']);
                }

                $venda->produtos()->attach($produtosAttach);
                $venda->total = $total;
                $venda->lucro = $lucro;
                $venda->save();

                $venda->load('produtos');

                return response()->json([
                    'message' => 'Venda registrada com sucesso',
                    'venda' => $venda,
                    'total_venda' => $total,
                    'lucro_calculado' => $lucro
                ], 201);
            });

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao registrar venda',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancelar venda (reverter estoque)
     */
    public function cancelar(string $id): JsonResponse
    {
        return DB::transaction(function () use ($id) {
            $venda = Venda::with('produtos')->find($id);

            if (!$venda) {
                return response()->json(['message' => 'Venda não encontrada'], 404);
            }

            foreach ($venda->produtos as $produto) {
                $produto->estoque += $produto->pivot->quantidade;
                $produto->save();
            }

            $venda->produtos()->detach();
            $venda->delete();

            return response()->json(['message' => 'Venda cancelada e estoque revertido com sucesso']);
        });
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $vendas = Venda::with('produtos:id,nome')->get();

        return response()->json($vendas);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $venda = Venda::with('produtos:id,nome')->find($id);

        if (!$venda) {
            return response()->json(['message' => 'Venda não encontrada'], 404);
        }

        return response()->json($venda);
    }
}
