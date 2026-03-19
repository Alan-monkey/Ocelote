<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Inventario;
use App\Services\PythonApiService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ProductosController extends Controller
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
        return view('productos.crear', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric',
            'descripcion' => 'required|string',
            'imagen' => 'nullable|image|max:2048',
            'stock_inicial' => 'required|integer|min:0',
            'stock_minimo' => 'required|integer|min:0',
        ]);

        // Preparar datos para la API Python
        $imagePath = null;
        if ($request->hasFile('imagen')) {
            $imagePath = $request->imagen->store('productos', 'public');
        }

        $data = [
            'nombre' => $request->nombre,
            'precio' => (float)$request->precio,
            'descripcion' => $request->descripcion,
            'imagen' => $imagePath,
            'stock_inicial' => (int)$request->stock_inicial,
            'stock_minimo' => (int)$request->stock_minimo,
            'fecha_actualizacion' => now()->toIso8601String(),
        ];

        // Enviar ÚNICAMENTE a la API Python
        $response = $this->pythonApi->createProducto($data);

        if ($response['success']) {
            return redirect()->back()->with('success', 'Producto creado con éxito');
        } else {
            Log::error('Error al crear producto en API Python: ' . ($response['error'] ?? 'Unknown error'));
            return redirect()->back()->with('error', 'Error al crear producto: ' . ($response['error'] ?? 'Error desconocido'));
        }
    }

    public function leer()
    {
        $user = auth()->guard('usuarios')->user();
        
        // Obtener productos ÚNICAMENTE desde la API Python
        $response = $this->pythonApi->getProductos();

        if ($response['success']) {
            // Convertir los datos de la API a objetos stdClass para compatibilidad con la vista
            $productos = collect($response['data'])->map(function($item) {
                return (object) [
                    '_id' => $item['_id'] ?? null,
                    'nombre' => $item['nombre'] ?? '',
                    'precio' => $item['precio'] ?? 0,
                    'descripcion' => $item['descripcion'] ?? '',
                    'imagen' => $item['imagen'] ?? null,
                ];
            });
            
            return view('productos.leer', compact('productos', 'user'));
        } else {
            Log::error('Error al obtener productos de API Python: ' . ($response['error'] ?? 'Unknown error'));
            return back()->with('error', 'No se pudieron cargar los productos. Verifica que la API Python esté activa.');
        }
    }

    public function eliminar()
    {
        $user = auth()->guard('usuarios')->user();
        
        // Obtener productos ÚNICAMENTE desde la API Python
        $response = $this->pythonApi->getProductos();

        if ($response['success']) {
            // Convertir los datos de la API a objetos stdClass
            $productos = collect($response['data'])->map(function($item) {
                return (object) [
                    '_id' => $item['_id'] ?? null,
                    'nombre' => $item['nombre'] ?? '',
                    'precio' => $item['precio'] ?? 0,
                    'descripcion' => $item['descripcion'] ?? '',
                    'imagen' => $item['imagen'] ?? null,
                ];
            });
            
            return view('productos.eliminar', compact('productos', 'user'));
        } else {
            Log::error('Error al obtener productos de API Python');
            return back()->with('error', 'No se pudieron cargar los productos');
        }
    }

    // NUEVO MÉTODO: Ver inventario
    public function inventario()
    {
        $user = auth()->guard('usuarios')->user();

        $response = $this->pythonApi->getInventario();
        
        // Obtener insumos para el modal de ajuste
        $insumosResponse = $this->pythonApi->getInsumos();
        $insumos = $insumosResponse['success'] ? collect($insumosResponse['data'])->map(fn($i) => (object)[
            '_id'           => $i['_id'] ?? null,
            'nombre'        => $i['nombre'] ?? '',
            'cantidad'      => $i['cantidad'] ?? 0,
            'unidad_medida' => $i['unidad_medida'] ?? '',
        ]) : collect();

        if (!$response['success']) {
            Log::error('Error al obtener inventario de API Python');
            return back()->with('error', 'No se pudo cargar el inventario.');
        }
        
        // Obtener estadísticas
        $statsResponse = $this->pythonApi->getInventarioEstadisticas();
        $stats = $statsResponse['success'] ? $statsResponse['data'] : [
            'total_stock' => 0,
            'total_productos' => 0,
            'productos_bajo_stock' => 0
        ];
        
        // Convertir los datos de la API a objetos para la vista
        $productos_con_inventario = collect($response['data'])->map(function($item) {
            // Crear objeto producto
            $producto = (object) [
                '_id' => $item['producto']['_id'] ?? null,
                'nombre' => $item['producto']['nombre'] ?? 'Sin nombre',
                'precio' => $item['producto']['precio'] ?? 0,
                'descripcion' => $item['producto']['descripcion'] ?? '',
                'imagen' => $item['producto']['imagen'] ?? null,
            ];
            
            // Crear objeto inventario
            $inventario = (object) [
                '_id'                => $item['_id'] ?? null,
                'stock_actual'       => $item['stock_actual'] ?? 0,
                'stock_minimo'       => $item['stock_minimo'] ?? 0,
                'fecha_actualizacion' => $item['fecha_actualizacion'] ?? null,
                'actualizado_por'    => $item['actualizado_por'] ?? null,
                'bajo_stock'         => ($item['stock_actual'] ?? 0) <= ($item['stock_minimo'] ?? 0)
            ];
            
            // Asignar inventario al producto
            $producto->inventario = $inventario;
            
            return $producto;
        })->toArray();
        
        $total_stock = $stats['total_stock'];
        $productos_bajo_stock = $stats['productos_bajo_stock'];
        
        return view('inventario.index', compact('productos_con_inventario', 'user', 'total_stock', 'productos_bajo_stock', 'insumos'));

    }

    // NUEVO MÉTODO: Actualizar stock
    public function actualizarStock(Request $request)
        {
            $request->validate([
                'producto_id'  => 'required',
                'nuevo_stock'  => 'required|integer|min:1',
                'motivo'       => 'required|string',
                'insumos'      => 'nullable|array',
                'insumos.*'    => 'string',
            ]);

            $user = auth()->guard('usuarios')->user();
            $cantidadAgregada = (int)$request->nuevo_stock;

            // 1. Validar stock de insumos ANTES de hacer cualquier cambio
            $insumosSeleccionados = $request->input('insumos', []);
            foreach ($insumosSeleccionados as $insumoId) {
                $insumoResp = $this->pythonApi->getInsumo($insumoId);
                if (!$insumoResp['success']) {
                    return back()->with('error', "No se pudo verificar el insumo con ID: {$insumoId}");
                }
                $insumo = $insumoResp['data'];
                $disponible = (float)($insumo['cantidad'] ?? 0);
                if ($disponible < $cantidadAgregada) {
                    $nombre = $insumo['nombre'] ?? $insumoId;
                    return back()->with('error', "Insumo insuficiente: \"{$nombre}\" solo tiene {$disponible} unidades disponibles y se necesitan {$cantidadAgregada}.");
                }
            }

            // 2. Obtener stock actual y calcular nuevo total
            $stockActual = 0;
            $inventarioActual = $this->pythonApi->getInventarioByProducto($request->producto_id);
            if ($inventarioActual['success']) {
                $stockActual = $inventarioActual['data']['stock_actual'] ?? 0;
            }

            $nuevoStock = $stockActual + $cantidadAgregada;

            // 3. Actualizar inventario del producto
            $response = $this->pythonApi->updateInventarioByProducto($request->producto_id, [
                'stock_actual'    => $nuevoStock,
                'motivo'          => $request->motivo,
                'actualizado_por' => $user->nombre ?? $user->email ?? 'Desconocido',
            ]);

            if (!$response['success']) {
                Log::error('Error al actualizar stock en API Python: ' . ($response['error'] ?? 'Unknown error'));
                return back()->with('error', 'Error al actualizar stock: ' . ($response['error'] ?? 'Error desconocido'));
            }

            // 4. Descontar insumos seleccionados
            $erroresInsumos = [];
            foreach ($insumosSeleccionados as $insumoId) {
                $insumoResp = $this->pythonApi->getInsumo($insumoId);
                if (!$insumoResp['success']) {
                    $erroresInsumos[] = "No se pudo obtener el insumo {$insumoId}";
                    continue;
                }
                $insumo = $insumoResp['data'];
                $nuevaCantidad = max(0, (float)($insumo['cantidad'] ?? 0) - $cantidadAgregada);

                $updateResp = $this->pythonApi->updateInsumo($insumoId, [
                    'nombre'              => $insumo['nombre'],
                    'descripcion'         => $insumo['descripcion'] ?? '',
                    'unidad_medida'       => $insumo['unidad_medida'] ?? '',
                    'cantidad'            => $nuevaCantidad,
                    'cantidad_minima'     => $insumo['cantidad_minima'] ?? 0,
                    'fecha_actualizacion' => now()->toIso8601String(),
                ]);

                if (!$updateResp['success']) {
                    $erroresInsumos[] = "Error al descontar: " . ($insumo['nombre'] ?? $insumoId);
                }
            }

            if (!empty($erroresInsumos)) {
                return back()->with('warning', 'Stock actualizado, pero hubo errores en insumos: ' . implode(', ', $erroresInsumos));
            }

            $msg = count($insumosSeleccionados) > 0
                ? "Stock actualizado a {$nuevoStock} y " . count($insumosSeleccionados) . " insumo(s) descontados correctamente"
                : "Stock actualizado a {$nuevoStock} correctamente";

            return back()->with('success', $msg);
        }

    public function destroy(Request $request)
    {
        $id = $request->input('IdProducto');

        // Eliminar ÚNICAMENTE en la API Python (que maneja MongoDB Atlas)
        $response = $this->pythonApi->deleteProducto($id);

        if ($response['success']) {
            return redirect()->back()->with('success', 'Producto eliminado con éxito');
        } else {
            Log::error('Error al eliminar producto en API Python: ' . ($response['error'] ?? 'Unknown error'));
            return redirect()->back()->with('error', 'Error al eliminar producto: ' . ($response['error'] ?? 'Error desconocido'));
        }
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric',
            'descripcion' => 'required|string',
            'imagen' => 'nullable|image|max:2048',
        ]);

        // Preparar datos para la API Python
        $data = [
            'nombre' => $request->nombre,
            'precio' => (float)$request->precio,
            'descripcion' => $request->descripcion,
        ];

        if ($request->hasFile('imagen')) {
            $imagePath = $request->imagen->store('productos', 'public');
            $data['imagen'] = $imagePath;
        }

        // Actualizar ÚNICAMENTE en la API Python
        $response = $this->pythonApi->updateProducto($producto->_id, $data);

        if ($response['success']) {
            return redirect()->back()->with('success', 'Producto actualizado con éxito');
        } else {
            Log::error('Error al actualizar producto en API Python: ' . ($response['error'] ?? 'Unknown error'));
            return redirect()->back()->with('error', 'Error al actualizar producto: ' . ($response['error'] ?? 'Error desconocido'));
        }
    }
}