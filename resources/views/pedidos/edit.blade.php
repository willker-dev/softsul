@extends('adminlte::page')

@section('title', 'Editar Pedido')

@section('content_header')
    <h1>Editar Pedido</h1>
@stop

@section('content')
    <form action="{{ route('pedidos.update', $pedido->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nome do Cliente</label>
            <input type="text" name="nome_cliente" class="form-control" value="{{ $pedido->nome_cliente }}" required>
        </div>
        <div class="form-group">
            <label>Data do Pedido</label>
            <input type="date" name="data_pedido" class="form-control" value="{{ $pedido->data_pedido }}" required>
        </div>
        <div class="form-group">
            <label>Data da Entrega</label>
            <input type="date" name="data_entrega" class="form-control" value="{{ $pedido->data_entrega }}" required>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pendente" {{ $pedido->status == 'pendente' ? 'selected' : '' }}>Pendente</option>
                <option value="entregue" {{ $pedido->status == 'entregue' ? 'selected' : '' }}>Entregue</option>
                <option value="cancelado" {{ $pedido->status == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>
@stop
