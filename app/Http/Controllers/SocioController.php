<?php

namespace App\Http\Controllers;

use App\Http\Requests\SocioRequest;
use App\Http\Resources\SocioCollection;
use App\Http\Resources\SocioResource;
use App\Http\Responses\ApiResponse;
use App\Models\Socio;
use Exception;
use Illuminate\Support\Facades\Log;

class SocioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $socios = new SocioCollection(Socio::orderBy('nombre', 'asc')->paginate(15));
            return ApiResponse::success('Listado de socios', 200, $socios);
        } catch (Exception $e) {
            Log::error('Error al listar socios', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de socios', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SocioRequest $request)
    {
        try {
            $socio = Socio::create($request->validated())->refresh();
            return ApiResponse::success('Socio creado correctamente', 201, new SocioResource($socio->load(['ficha', 'apartados'])));
        } catch (Exception $e) {
            Log::error('Error al crear socio', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear el socio', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Socio $socio)
    {
        try {
            return ApiResponse::success('Información del socio', 200, new SocioResource($socio->load(['ficha', 'apartados'])));
        } catch (Exception $e) {
            Log::error('Error al consultar socio', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el socio', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SocioRequest $request, Socio $socio)
    {
        try {
            $socio->update($request->validated());
            return ApiResponse::success('Socio actualizado correctamente', 200, new SocioResource($socio->refresh()));
        } catch (Exception $e) {
            Log::error('Error al actualizar socio', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el socio', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Socio $socio)
    {
        try {
            if ($socio->apartados()->exists()) {
                return ApiResponse::error('No se puede eliminar un socio con apartados registrados', 409);
            }
            $socio->delete();
            return ApiResponse::success('Socio eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar socio', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el socio', 500);
        }
    }
}
