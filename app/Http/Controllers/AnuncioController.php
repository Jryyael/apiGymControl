<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnuncioRequest;
use App\Http\Resources\AnuncioCollection;
use App\Http\Resources\AnuncioResource;
use App\Http\Responses\ApiResponse;
use App\Models\Anuncio;
use Exception;
use Illuminate\Support\Facades\Log;

class AnuncioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $anuncios = new AnuncioCollection(Anuncio::orderBy('fecha', 'desc')->paginate(15));
            return ApiResponse::success('Listado de anuncios', 200, $anuncios);
        } catch (Exception $e) {
            Log::error('Error al listar anuncios', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de anuncios', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AnuncioRequest $request)
    {
        try {
            $anuncio = Anuncio::create($request->validated())->refresh();
            return ApiResponse::success('Anuncio creado correctamente', 201, new AnuncioResource($anuncio));
        } catch (Exception $e) {
            Log::error('Error al crear anuncio', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear el anuncio', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Anuncio $anuncio)
    {
        try {
            return ApiResponse::success('Información del anuncio', 200, new AnuncioResource($anuncio));
        } catch (Exception $e) {
            Log::error('Error al consultar anuncio', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el anuncio', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AnuncioRequest $request, Anuncio $anuncio)
    {
        try {
            $anuncio->update($request->validated());
            return ApiResponse::success('Anuncio actualizado correctamente', 200, new AnuncioResource($anuncio->refresh()));
        } catch (Exception $e) {
            Log::error('Error al actualizar anuncio', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el anuncio', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Anuncio $anuncio)
    {
        try {
            $anuncio->delete();
            return ApiResponse::success('Anuncio eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar anuncio', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el anuncio', 500);
        }
    }
}
