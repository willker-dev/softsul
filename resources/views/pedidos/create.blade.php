@extends('adminlte::page')

@section('title', 'Criar Pedido')

@section('content_header')
    <h1>Novo Pedido</h1>
@stop


@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    <form action="{{ route('pedidos.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nome do Cliente</label>
            <input type="text" name="nome_cliente" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Data do Pedido</label>
            <input type="date" name="data_pedido" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Data da Entrega</label>
            <input type="date" name="data_entrega" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pendente">Pendente</option>
                <option value="entregue">Entregue</option>
                <option value="cancelado">Cancelado</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Salvar</button>
    </form>
@stop
