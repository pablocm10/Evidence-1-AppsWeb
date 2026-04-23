<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Lista general de órdenes (de la más reciente a la más antigua)
    public function index()
    {
        $orders = Order::orderBy('created_at', 'desc')->get();
        return view('orders.index', compact('orders'));
    }

    // Guardar nueva orden (Rol: Ventas)
    public function store(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required|unique:orders',
            'customer_number' => 'required',
            'customer_name' => 'required',
            'delivery_address' => 'required',
        ]);

        $order = new Order($request->all());
        $order->user_id = Auth::id(); // Asigna el empleado que la crea
        $order->status = 'Ordered';
        $order->save();

        return redirect()->route('orders.index')->with('success', 'Orden creada.');
    }

    // Actualizar estado y subir fotos (Rol: Almacén / Ruta)
    public function update(Request $request, Order $order)
    {
        $order->status = $request->status;

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('evidences', 'public');
            
            // Si el estado es "En ruta", guardamos la foto de carga
            if ($request->status == 'In route') {
                $order->loading_photo = $path;
            }
            // Si el estado es "Entregado", guardamos la evidencia final
            if ($request->status == 'Delivered') {
                $order->delivery_photo = $path;
            }
        }

        $order->save();
        return back()->with('success', 'Estado actualizado.');
    }

    // Borrado lógico (Archivar)
    public function destroy(Order $order)
    {
        $order->delete(); 
        return back()->with('success', 'Orden enviada al archivo.');
    }

    // Ver órdenes archivadas
    public function archived()
    {
        $orders = Order::onlyTrashed()->get();
        return view('orders.archived', compact('orders'));
    }

    // Restaurar orden archivada
    public function restore($id)
    {
        Order::withTrashed()->find($id)->restore();
        return back()->with('success', 'Orden restaurada.');
    }

    // Muestra la vista principal de búsqueda para el cliente
public function trackForm()
{
    return view('welcome'); // O el nombre de tu vista principal
}

// Procesa la búsqueda del cliente
public function trackResult(Request $request)
{
    // Validamos que el cliente envíe ambos datos
    $request->validate([
        'invoice_number' => 'required',
        'customer_number' => 'required',
    ]);

    // Buscamos la orden que coincida con ambos campos
    $order = Order::where('invoice_number', $request->invoice_number)
                  ->where('customer_number', $request->customer_number)
                  ->first();

    // Retornamos la misma vista pero con el resultado de la orden
    return view('welcome', compact('order'));
}
}