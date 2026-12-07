<?php

namespace App\Http\Controllers;

use App\Http\Requests\FichaRequest;
use App\Http\Resources\FichaCollection;
use App\Http\Resources\FichaResource;
use App\Http\Responses\ApiResponse;
use App\Models\Ficha;
use Exception;
use Illuminate\Support\Facades\Log;

class FichaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $fichas = new FichaCollection(Ficha::with('socio')->orderBy('id', 'desc')->paginate(15));
            return ApiResponse::success('Listado de fichas', 200, $fichas);
        } catch (Exception $e) {
            Log::error('Error al listar fichas', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de fichas', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FichaRequest $request)
    {
        try {
            $ficha = Ficha::create($request->validated())->refresh();
            return ApiResponse::success('Ficha creada correctamente', 201, new FichaResource($ficha->load('socio')));
        } catch (Exception $e) {
            Log::error('Error al crear ficha', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear la ficha', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Ficha $ficha)
    {
        try {
            return ApiResponse::success('Información de la ficha', 200, new FichaResource($ficha->load('socio')));
        } catch (Exception $e) {
            Log::error('Error al consultar ficha', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener la ficha', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FichaRequest $request, Ficha $ficha)
    {
        try {
            $ficha->update($request->validated());
            return ApiResponse::success('Ficha actualizada correctamente', 200, new FichaResource($ficha->refresh()->load('socio')));
        } catch (Exception $e) {
            Log::error('Error al actualizar ficha', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar la ficha', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ficha $ficha)
    {
        try {
            $ficha->delete();
            return ApiResponse::success('Ficha eliminada correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar ficha', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar la ficha', 500);
        }
    }
}
