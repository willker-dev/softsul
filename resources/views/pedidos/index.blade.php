@extends('adminlte::page')

@section('title', 'Pedidos')

@section('content_header')
    <h1>Lista de Pedidos</h1>
@stop

@section('content')
    <a href="{{ route('pedidos.create') }}" class="btn btn-primary mb-3">Novo Pedido</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Data Pedido</th>
                <th>Data Entrega</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pedidos as $pedido)
                <tr>
                    <td>{{ $pedido->nome_cliente }}</td>
                    <td>{{ $pedido->data_pedido }}</td>
                    <td>{{ $pedido->data_entrega }}</td>
                    <td>{{ $pedido->status }}</td>
                    <td>
                        <a href="{{ route('pedidos.edit', $pedido->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form method="POST" action="{{ route('pedidos.destroy', $pedido->id) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@stop
