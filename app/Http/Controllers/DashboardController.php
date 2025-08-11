<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $dados = DB::table('pedidos')
            ->selectRaw("strftime('%Y-%m', data_pedido) as mes, status, COUNT(*) as total")

            ->groupBy('mes', 'status')
            ->orderBy('mes')
            ->get();

        // Reorganizar os dados para o formato do gráfico (NVD3 multi-bar chart)
        $agrupado = [];

        foreach ($dados as $dado) {
            $agrupado[$dado->status][] = [
                'x' => $dado->mes,
                'y' => $dado->total
            ];
        }

        // Transformar para o formato aceito pelo gráfico
        $graficos = [];

        foreach ($agrupado as $status => $valores) {
            $graficos[] = [
                'key' => $status,
                'values' => $valores
            ];
        }

        return view('dashboard', ['graficoDados' => $graficos]);

    }
}
