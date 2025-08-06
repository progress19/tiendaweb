<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Config;
use Illuminate\Http\Request;

class PaqueteController extends Controller
{
    /**
     * Mostrar lista de paquetes activos
     */
    public function index()
    {
        $paquetes = Paquete::activos()
            ->ordenados()
            ->get();

        return response()->json($paquetes);
    }

    /**
     * Mostrar un paquete específico
     */
    public function show($id)
    {
        $paquete = Paquete::where('id', $id)
            ->where('estado', 1)
            ->firstOrFail();

        return response()->json($paquete);
    }

    /**
     * Obtener paquetes por tipo
     */
    public function porTipo($tipo)
    {
        $paquetes = Paquete::activos()
            ->porTipo($tipo)
            ->ordenados()
            ->get();

        return response()->json($paquetes);
    }

    /**
     * Vista para mostrar paquetes en el frontend
     */
    public function vista()
    {
        return view('paquetes.index');
    }

    /**
     * Obtener texto de checkout desde configuración
     */
    public function getTextoCheckout(Request $request)
    {
        $language = $request->get('lang', 'es');
        $textoCheckout = Config::getTextoCheckout($language);

        return response()->json([
            'textoCheckout' => $textoCheckout
        ]);
    }
}
