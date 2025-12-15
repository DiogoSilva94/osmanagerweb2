<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrdemServico;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;


class OrdemServicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(OrdemServico::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $data = $request->validate([
            'nome'           => 'required|string|max:255',
            'tecnico_nome'   => 'required|string|max:255',
            'descricao'      => 'nullable|string',
            'status'         => 'nullable|string',
            'data_abertura'  => 'nullable|date',
            'data_conclusao' => 'nullable|date',
            'solucao'        => 'nullable|string',
            'observacoes'    => 'nullable|string',
        ]);

        $os = OrdemServico::create($data);

        return response()->json($os, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $os = OrdemServico::find($id);

        if (!$os) {
            return response()->json(['erro' => 'OS não encontrada'], 404);
        }

        return response()->json($os);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $os = OrdemServico::find($id);

        if (!$os) {
            return response()->json(['erro' => 'OS não encontrada'], 404);
        }

        $data = $request->validate([
            'nome'           => 'nullable|string|max:255',
            'titulo'         => 'nullable|string|max:255',
            'tecnico_nome'   => 'nullable|string|max:255',
            'descricao'      => 'nullable|string',
            'status'         => 'nullable|string',
            'data_abertura'  => 'nullable|date',
            'data_conclusao' => 'nullable|date',
            'solucao'        => 'nullable|string',
            'observacoes'    => 'nullable|string',
        ]);

        $os->update($data);

        return response()->json($os);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $os = OrdemServico::find($id);

        if (!$os) {
            return response()->json(['erro' => 'OS não encontrada'], 404);
        }

        $os->delete();

        return response()->json(['status' => 'ok']);
    }
}
