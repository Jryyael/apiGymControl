<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticuloRequest;
use App\Http\Resources\ArticuloCollection;
use App\Http\Resources\ArticuloResource;
use App\Http\Responses\ApiResponse;
use App\Models\Articulo;
use Exception;
use Illuminate\Support\Facades\Log;

class ArticuloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $articulos = new ArticuloCollection(Articulo::orderBy('codigo', 'asc')->paginate(15));
            return ApiResponse::success('Listado de artículos', 200, $articulos);
        } catch (Exception $e) {
            Log::error('Error al listar artículos', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de artículos', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ArticuloRequest $request)
    {
        try {
            $articulo = Articulo::create($request->validated())->refresh();
            return ApiResponse::success('Artículo creado correctamente', 201, new ArticuloResource($articulo));
        } catch (Exception $e) {
            Log::error('Error al crear artículo', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear el artículo', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Articulo $articulo)
    {
        try {
            return ApiResponse::success('Información del artículo', 200, new ArticuloResource($articulo));
        } catch (Exception $e) {
            Log::error('Error al consultar artículo', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el artículo', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ArticuloRequest $request, Articulo $articulo)
    {
        try {
            if ($articulo->estado === Articulo::APARTADO) {
                return ApiResponse::error('No se puede modificar un artículo que está apartado', 409);
            }
            $articulo->update($request->validated());
            return ApiResponse::success('Artículo actualizado correctamente', 200, new ArticuloResource($articulo->refresh()));
        } catch (Exception $e) {
            Log::error('Error al actualizar artículo', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el artículo', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Articulo $articulo)
    {
        try {
            if ($articulo->apartados()->exists()) {
                return ApiResponse::error('No se puede eliminar un artículo con apartados registrados', 409);
            }
            $articulo->delete();
            return ApiResponse::success('Artículo eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar artículo', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el artículo', 500);
        }
    }
}
