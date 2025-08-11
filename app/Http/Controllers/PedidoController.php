<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::all();
        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        return view('pedidos.create');
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'nome_cliente' => 'required|string|max:255',
        'data_pedido' => 'required|date',
        'data_entrega' => 'required|date',
        'status' => 'required|string'
    ]);

    Pedido::create($validated);

    return redirect()->route('pedidos.index')->with('success', 'Pedido criado com sucesso!');
}


    public function edit($id)
    {
        $pedido = Pedido::findOrFail($id);
        return view('pedidos.edit', compact('pedido'));
    }

    public function update(Request $request, $id)
    {
        Pedido::findOrFail($id)->update($request->all());
        return redirect()->route('pedidos.index');
    }

    public function destroy($id)
    {
        Pedido::findOrFail($id)->delete();
        return redirect()->route('pedidos.index');
    }
}
