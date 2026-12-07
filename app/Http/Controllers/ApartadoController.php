<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApartadoRequest;
use App\Http\Requests\EntregaRequest;
use App\Http\Resources\ApartadoCollection;
use App\Http\Resources\ApartadoResource;
use App\Http\Responses\ApiResponse;
use App\Models\Apartado;
use App\Models\Articulo;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApartadoController extends Controller
{
    const RELACIONES = ['socio', 'detalles.articulo', 'detalles.apartado'];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $apartados = new ApartadoCollection(
                Apartado::with(self::RELACIONES)->orderBy('fecha_apartado', 'desc')->paginate(15)
            );
            return ApiResponse::success('Listado de apartados', 200, $apartados);
        } catch (Exception $e) {
            Log::error('Error al listar apartados', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de apartados', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ApartadoRequest $request)
    {
        try {
            $datos = $request->validated();
            $apartado = DB::transaction(function () use ($datos) {
                $articulos = Articulo::whereIn('id', $datos['articulos'])->lockForUpdate()->get();
                if ($articulos->contains(fn ($articulo) => $articulo->estado !== Articulo::DISPONIBLE)) {
                    return null;
                }
                $apartado = Apartado::create([
                    'socio_id' => $datos['socio_id'],
                    'fecha_apartado' => $datos['fecha_apartado'],
                    'fecha_entrega_esperada' => $datos['fecha_entrega_esperada']
                ]);
                $apartado->articulos()->attach($articulos->pluck('id'));
                Articulo::whereIn('id', $articulos->pluck('id'))->update(['estado' => Articulo::APARTADO]);
                return $apartado;
            });
            if ($apartado === null) {
                return ApiResponse::error('Uno o más artículos ya no están disponibles', 422);
            }
            return ApiResponse::success('Apartado registrado correctamente', 201, new ApartadoResource($apartado->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al registrar apartado', ['exception' => $e]);
            return ApiResponse::error('No se pudo registrar el apartado', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Apartado $apartado)
    {
        try {
            return ApiResponse::success('Información del apartado', 200, new ApartadoResource($apartado->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al consultar apartado', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el apartado', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ApartadoRequest $request, Apartado $apartado)
    {
        try {
            $apartado->update($request->validated());
            return ApiResponse::success('Apartado actualizado correctamente', 200, new ApartadoResource($apartado->refresh()->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al actualizar apartado', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el apartado', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Apartado $apartado)
    {
        try {
            DB::transaction(function () use ($apartado) {
                $pendientes = $apartado->detalles()->whereNull('fecha_entrega_real')->pluck('articulo_id');
                Articulo::whereIn('id', $pendientes)->update(['estado' => Articulo::DISPONIBLE]);
                $apartado->delete();
            });
            return ApiResponse::success('Apartado eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar apartado', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el apartado', 500);
        }
    }

    /**
     * Register the delivery of the items of a reservation.
     */
    public function entrega(EntregaRequest $request, Apartado $apartado)
    {
        try {
            $datos = $request->validated();
            DB::transaction(function () use ($apartado, $datos) {
                $pendientes = $apartado->detalles()->whereNull('fecha_entrega_real');
                if (isset($datos['articulos'])) {
                    $pendientes->whereIn('articulo_id', $datos['articulos']);
                }
                $articuloIds = $pendientes->pluck('articulo_id');
                $cambios = ['fecha_entrega_real' => now()->toDateString()];
                if (array_key_exists('observaciones', $datos)) {
                    $cambios['observaciones'] = $datos['observaciones'];
                }
                $apartado->detalles()
                    ->whereNull('fecha_entrega_real')
                    ->whereIn('articulo_id', $articuloIds)
                    ->update($cambios);
                Articulo::whereIn('id', $articuloIds)->update(['estado' => Articulo::DISPONIBLE]);
            });
            return ApiResponse::success('Entrega registrada correctamente', 200, new ApartadoResource($apartado->refresh()->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al registrar entrega', ['exception' => $e]);
            return ApiResponse::error('No se pudo registrar la entrega', 500);
        }
    }
}
