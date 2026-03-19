<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CargaRepartidor;
use App\Models\Usuarios;
use App\Services\PythonApiService;
use Illuminate\Support\Facades\Log;

class CargaRepartidorController extends Controller
{
    protected $pythonApi;

    public function __construct(PythonApiService $pythonApi)
    {
        $this->middleware('auth:usuarios');
        $this->pythonApi = $pythonApi;
    }

    // Vista principal: seleccionar repartidor y productos
    public function index()
    {
        $user = auth()->guard('usuarios')->user();

        // Obtener repartidores (user_tipo = 1), cubrir int y string por si MongoDB los guarda diferente
        $repartidores = Usuarios::where(function($q) {
            $q->where('user_tipo', 1)->orWhere('user_tipo', '1');
        })->get();

        Log::info('Repartidores encontrados: ' . $repartidores->count());
        Log::info('Todos los usuarios: ' . Usuarios::all()->pluck('nombre', 'user_tipo')->toJson());

        // Obtener productos con stock disponible
        $productosResp = $this->pythonApi->getInventario();
        $productos = [];
        if ($productosResp['success']) {
            $productos = collect($productosResp['data'])
                ->filter(fn($i) => ($i['stock_actual'] ?? 0) > 0)
                ->map(fn($i) => (object)[
                    '_id'         => $i['producto']['_id'] ?? null,
                    'nombre'      => $i['producto']['nombre'] ?? '',
                    'precio'      => $i['producto']['precio'] ?? 0,
                    'imagen'      => $i['producto']['imagen'] ?? null,
                    'stock'       => $i['stock_actual'] ?? 0,
                ])->values();
        }

        // Historial de cargas recientes
        $cargas = CargaRepartidor::orderBy('fecha_carga', 'desc')->take(20)->get();

        return view('cargas.index', compact('user', 'repartidores', 'productos', 'cargas'));
    }

    // Procesar la carga
    public function store(Request $request)
    {
        $request->validate([
            'repartidor_id'       => 'required|string',
            'productos'           => 'required|array|min:1',
            'productos.*.id'      => 'required|string',
            'productos.*.cantidad'=> 'required|integer|min:1',
        ]);

        $user = auth()->guard('usuarios')->user();
        $repartidor = Usuarios::find($request->repartidor_id);

        if (!$repartidor) {
            return back()->with('error', 'Repartidor no encontrado');
        }

        // Validar stock de cada producto antes de hacer cambios
        $productosValidados = [];
        foreach ($request->productos as $item) {
            if (empty($item['id']) || empty($item['cantidad'])) continue;

            $invResp = $this->pythonApi->getInventarioByProducto($item['id']);
            if (!$invResp['success']) {
                return back()->with('error', "No se pudo verificar el stock del producto {$item['id']}");
            }

            $stockActual = $invResp['data']['stock_actual'] ?? 0;
            if ($stockActual < (int)$item['cantidad']) {
                $prodResp = $this->pythonApi->getProducto($item['id']);
                $nombre = $prodResp['success'] ? ($prodResp['data']['nombre'] ?? $item['id']) : $item['id'];
                return back()->with('error', "Stock insuficiente para \"{$nombre}\". Disponible: {$stockActual}, solicitado: {$item['cantidad']}.");
            }

            $prodResp = $this->pythonApi->getProducto($item['id']);
            $productosValidados[] = [
                'producto_id' => $item['id'],
                'nombre'      => $prodResp['success'] ? ($prodResp['data']['nombre'] ?? '') : '',
                'precio'      => $prodResp['success'] ? ($prodResp['data']['precio'] ?? 0) : 0,
                'cantidad'    => (int)$item['cantidad'],
            ];
        }

        if (empty($productosValidados)) {
            return back()->with('error', 'No se seleccionaron productos válidos');
        }

        // Descontar stock de cada producto
        foreach ($productosValidados as $item) {
            $invResp = $this->pythonApi->getInventarioByProducto($item['producto_id']);
            $stockActual = $invResp['data']['stock_actual'] ?? 0;
            $nuevoStock  = $stockActual - $item['cantidad'];

            $this->pythonApi->updateInventarioByProducto($item['producto_id'], [
                'stock_actual'    => $nuevoStock,
                'motivo'          => 'carga_repartidor',
                'actualizado_por' => $user->nombre ?? $user->email,
            ]);
        }

        // Crear registro de carga
        CargaRepartidor::create([
            'repartidor_id'      => $request->repartidor_id,
            'repartidor_nombre'  => $repartidor->nombre,
            'productos'          => $productosValidados,
            'estado'             => 'cargado',
            'fecha_carga'        => now(),
            'creado_por'         => $user->nombre ?? $user->email,
        ]);

        return back()->with('success', "Carga asignada a {$repartidor->nombre} correctamente");
    }
}
