<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Compra;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CompraController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'fornecedor' => 'required|string|max:100',
                'produtos' => 'required|array|min:1',
                'produtos.*.id' => 'required|exists:produtos,id',
                'produtos.*.quantidade' => 'required|integer|min:1',
                'produtos.*.preco_unitario' => 'required|numeric|min:0.01',
            ]);

            return DB::transaction(function () use ($validated) {
                $compra = Compra::create([
                    'fornecedor' => $validated['fornecedor'],
                    'total' => 0,
                ]);

                $total = 0;
                $produtosAttach = [];

                foreach ($validated['produtos'] as $produtoData) {
                    $produto = Produto::find($produtoData['id']);
                    $subtotal = $produtoData['quantidade'] * $produtoData['preco_unitario'];
                    $total += $subtotal;

                    $produtosAttach[$produtoData['id']] = [
                        'quantidade' => $produtoData['quantidade'],
                        'preco_unitario' => $produtoData['preco_unitario'],
                        'subtotal' => $subtotal,
                    ];

                    $produto->atualizarCustoMedio($produtoData['preco_unitario'], $produtoData['quantidade']);
                }

                $compra->produtos()->attach($produtosAttach);
                $compra->total = $total;
                $compra->save();

                $compra->load('produtos');

                return response()->json([
                    'message' => 'Compra registrada com sucesso',
                    'compra' => $compra
                ], 201);
            });

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao registrar compra',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $compras = Compra::with('produtos:id,nome')->get();

        return response()->json($compras);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $compra = Compra::with('produtos:id,nome')->find($id);

        if (!$compra) {
            return response()->json(['message' => 'Compra não encontrada'], 404);
        }

        return response()->json($compra);
    }
}
