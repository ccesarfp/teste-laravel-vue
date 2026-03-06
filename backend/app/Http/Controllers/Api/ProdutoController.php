<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $produtos = Produto::select('id', 'nome', 'custo_medio', 'preco_venda', 'estoque')->get();

        return response()->json($produtos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'nome' => 'required|string|min:3|max:100|unique:produtos',
                'preco_venda' => 'required|numeric|min:0.01',
            ]);

            $produto = Produto::create([
                'nome' => $validated['nome'],
                'preco_venda' => $validated['preco_venda'],
                'custo_medio' => 0,
                'estoque' => 0,
            ]);

            return response()->json($produto, 201);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao criar produto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $produto = Produto::select('id', 'nome', 'custo_medio', 'preco_venda', 'estoque')->find($id);

        if (!$produto) {
            return response()->json(['message' => 'Produto não encontrado'], 404);
        }

        return response()->json($produto);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $produto = Produto::find($id);

        if (!$produto) {
            return response()->json(['message' => 'Produto não encontrado'], 404);
        }

        try {
            $validated = $request->validate([
                'nome' => 'sometimes|string|min:3|max:100|unique:produtos,nome,' . $id,
                'preco_venda' => 'sometimes|numeric|min:0.01',
            ]);

            $produto->update($validated);

            return response()->json($produto);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao atualizar produto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $produto = Produto::find($id);

        if (!$produto) {
            return response()->json(['message' => 'Produto não encontrado'], 404);
        }

        if ($produto->estoque > 0) {
            return response()->json([
                'message' => 'Não é possível excluir produto com estoque'
            ], 422);
        }

        $produto->delete();

        return response()->json(['message' => 'Produto excluído com sucesso']);
    }
}
