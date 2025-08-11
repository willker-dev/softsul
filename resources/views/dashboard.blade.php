@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content')

<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">Clientes</h3>
    </div>

    <!-- CDN de D3 e NVD3 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/nvd3/1.8.6/nv.d3.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/d3/3.5.17/d3.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/nvd3/1.8.6/nv.d3.min.js"></script>

    <div class="card-body">
        <div class="panel">
            <div class="panel-heading">
                <h4>Pedidos por Mês e Status</h4>
            </div>
            <div class="panel-body">
                <svg id="graficoPedidos" style="height: 500px;"></svg>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var dadosGrafico = @json($graficoDados);

            nv.addGraph(function () {
                var chart = nv.models.multiBarChart()
                .margin({left: 75, bottom: 100})
                .reduceXTicks(false)
                .rotateLabels(-45)
                .showControls(true)
                .groupSpacing(0.1);


                chart.xAxis
                    .axisLabel('Mês')
                    .tickFormat(function(d) {
                        return d;
                    });

                chart.yAxis
                    .axisLabel('Total de Pedidos')
                    .tickFormat(d3.format('d'));

                d3.select('#graficoPedidos')
                    .datum(dadosGrafico)
                    .call(chart);

                nv.utils.windowResize(chart.update);

                return chart;
            });
        });
    </script>

@endsection
