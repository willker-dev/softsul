<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        return Pedido::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome_cliente' => 'required|string|max:255',
            'data_pedido' => 'required|date',
            'data_entrega' => 'required|date',
            'status' => 'required|in:pendente,entregue,cancelado'
        ]);

        return Pedido::create($data);
    }

    public function show($id)
    {
        return Pedido::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);

        $data = $request->validate([
            'nome_cliente' => 'sometimes|string|max:255',
            'data_pedido' => 'sometimes|date',
            'data_entrega' => 'sometimes|date',
            'status' => 'sometimes|in:pendente,entregue,cancelado'
        ]);

        $pedido->update($data);

        return $pedido;
    }

    public function destroy($id)
    {
        Pedido::destroy($id);
        return response()->json(null, 204);
    }
}
