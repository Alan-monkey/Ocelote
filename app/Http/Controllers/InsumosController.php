<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PythonApiService;
use Illuminate\Support\Facades\Log;

class InsumosController extends Controller
{
    protected $pythonApi;

    public function __construct(PythonApiService $pythonApi)
    {
        $this->middleware('auth:usuarios');
        $this->pythonApi = $pythonApi;
    }

    public function crear()
    {
        $user = auth()->guard('usuarios')->user();
        return view('insumos.crear', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'          => 'required|string|max:255',
            'descripcion'     => 'required|string',
            'unidad_medida'   => 'required|string|max:50',
            'cantidad'        => 'required|numeric|min:0',
            'cantidad_minima' => 'required|numeric|min:0',
        ]);

        $data = [
            'nombre'          => $request->nombre,
            'descripcion'     => $request->descripcion,
            'unidad_medida'   => $request->unidad_medida,
            'cantidad'        => (float) $request->cantidad,
            'cantidad_minima' => (float) $request->cantidad_minima,
            'fecha_actualizacion' => now()->toIso8601String(),
        ];

        $response = $this->pythonApi->createInsumo($data);

        if ($response['success']) {
            return redirect()->back()->with('success', 'Insumo creado con éxito');
        }

        Log::error('Error al crear insumo: ' . ($response['error'] ?? 'Unknown error'));
        return redirect()->back()->with('error', 'Error al crear insumo: ' . ($response['error'] ?? 'Error desconocido'));
    }

    public function leer()
    {
        $user = auth()->guard('usuarios')->user();
        $response = $this->pythonApi->getInsumos();

        if ($response['success']) {
            $insumos = collect($response['data'])->map(fn($item) => (object) [
                '_id'             => $item['_id'] ?? null,
                'nombre'          => $item['nombre'] ?? '',
                'descripcion'     => $item['descripcion'] ?? '',
                'unidad_medida'   => $item['unidad_medida'] ?? '',
                'cantidad'        => $item['cantidad'] ?? 0,
                'cantidad_minima' => $item['cantidad_minima'] ?? 0,
            ]);

            return view('insumos.leer', compact('insumos', 'user'));
        }

        Log::error('Error al obtener insumos: ' . ($response['error'] ?? 'Unknown error'));
        return back()->with('error', 'No se pudieron cargar los insumos. Verifica que la API Python esté activa.');
    }

    public function eliminar()
    {
        $user = auth()->guard('usuarios')->user();
        $response = $this->pythonApi->getInsumos();

        if ($response['success']) {
            $insumos = collect($response['data'])->map(fn($item) => (object) [
                '_id'             => $item['_id'] ?? null,
                'nombre'          => $item['nombre'] ?? '',
                'descripcion'     => $item['descripcion'] ?? '',
                'unidad_medida'   => $item['unidad_medida'] ?? '',
                'cantidad'        => $item['cantidad'] ?? 0,
                'cantidad_minima' => $item['cantidad_minima'] ?? 0,
            ]);

            return view('insumos.eliminar', compact('insumos', 'user'));
        }

        Log::error('Error al obtener insumos: ' . ($response['error'] ?? 'Unknown error'));
        return back()->with('error', 'No se pudieron cargar los insumos');
    }

    public function destroy(Request $request)
    {
        $id = $request->input('IdInsumo');
        $response = $this->pythonApi->deleteInsumo($id);

        if ($response['success']) {
            return redirect()->back()->with('success', 'Insumo eliminado con éxito');
        }

        Log::error('Error al eliminar insumo: ' . ($response['error'] ?? 'Unknown error'));
        return redirect()->back()->with('error', 'Error al eliminar insumo: ' . ($response['error'] ?? 'Error desconocido'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre'          => 'required|string|max:255',
            'descripcion'     => 'required|string',
            'unidad_medida'   => 'required|string|max:50',
            'cantidad'        => 'required|numeric|min:0',
            'cantidad_minima' => 'required|numeric|min:0',
        ]);

        $data = [
            'nombre'          => $request->nombre,
            'descripcion'     => $request->descripcion,
            'unidad_medida'   => $request->unidad_medida,
            'cantidad'        => (float) $request->cantidad,
            'cantidad_minima' => (float) $request->cantidad_minima,
        ];

        $response = $this->pythonApi->updateInsumo($id, $data);

        if ($response['success']) {
            return redirect()->back()->with('success', 'Insumo actualizado con éxito');
        }

        Log::error('Error al actualizar insumo: ' . ($response['error'] ?? 'Unknown error'));
        return redirect()->back()->with('error', 'Error al actualizar insumo: ' . ($response['error'] ?? 'Error desconocido'));
    }
}
