<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movimentacao;
use App\Models\Material;
use App\Models\Usuario;
use App\Exports\MovimentacoesExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class RelatoriosController extends Controller
{
    public function index(Request $request)
    {
        $query = Movimentacao::with(['material', 'usuario', 'usuarioRetirada']);

        if ($request->filled('dataInicio')) {
            $query->whereDate('dataMovimentacao', '>=', $request->dataInicio);
        }
        if ($request->filled('dataFim')) {
            $query->whereDate('dataMovimentacao', '<=', $request->dataFim);
        }
        if ($request->filled('tipoMovimentacao')) {
            $query->where('tipoMovimentacao', $request->tipoMovimentacao);
        }
        if ($request->filled('status')) {
            $query->where('statusMovimentacao', $request->status);
        }
        if ($request->filled('busca')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('material', fn($mq) => $mq->where('nomeMaterial', 'like', '%'.$request->busca.'%'))
                  ->orWhere('observacaoMovimentacao', 'like', '%'.$request->busca.'%');
            });
        }

        $movimentacoes = $query->orderBy('dataMovimentacao', 'desc')->get();

        // Estatísticas do período filtrado
        $totalMovimentacoes    = $movimentacoes->count();
        $totalEntradas         = $movimentacoes->where('tipoMovimentacao', 'ENTRADA')->count();
        $totalSaidas           = $movimentacoes->where('tipoMovimentacao', 'SAIDA')->count();
        $totalPendentes        = $movimentacoes->where('statusMovimentacao', 'PENDENTE')->count();
        $totalConcluidas       = $movimentacoes->where('statusMovimentacao', 'CONCLUIDA')->count();

        return view('relatorios.index', compact(
            'movimentacoes',
            'totalMovimentacoes',
            'totalEntradas',
            'totalSaidas',
            'totalPendentes',
            'totalConcluidas'
        ));
    }

    public function exportarExcel(Request $request)
    {
        $filtros = $request->only(['dataInicio', 'dataFim', 'tipoMovimentacao', 'status']);
        $nome = 'movimentacoes_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new MovimentacoesExport($filtros), $nome);
    }

    public function exportarPDF(Request $request)
    {
        $query = Movimentacao::with(['material', 'usuario', 'usuarioRetirada']);

        if ($request->filled('dataInicio')) {
            $query->whereDate('dataMovimentacao', '>=', $request->dataInicio);
        }
        if ($request->filled('dataFim')) {
            $query->whereDate('dataMovimentacao', '<=', $request->dataFim);
        }
        if ($request->filled('tipoMovimentacao')) {
            $query->where('tipoMovimentacao', $request->tipoMovimentacao);
        }
        if ($request->filled('status')) {
            $query->where('statusMovimentacao', $request->status);
        }

        $movimentacoes = $query->orderBy('dataMovimentacao', 'desc')->get();
        $filtros = $request->only(['dataInicio', 'dataFim', 'tipoMovimentacao', 'status']);

        $pdf = Pdf::loadView('relatorios.pdf', compact('movimentacoes', 'filtros'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('relatorio_movimentacoes_' . now()->format('Ymd_His') . '.pdf')
                   ->withHeaders([
                       'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                       'Pragma'        => 'no-cache',
                       'Expires'       => '0',
                   ]);
    }
}
