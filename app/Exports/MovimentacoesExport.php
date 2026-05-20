<?php

namespace App\Exports;

use App\Models\Movimentacao;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MovimentacoesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $filtros;

    public function __construct(array $filtros = [])
    {
        $this->filtros = $filtros;
    }

    public function collection()
    {
        $query = Movimentacao::with(['material', 'usuario', 'usuarioRetirada']);

        if (!empty($this->filtros['dataInicio'])) {
            $query->whereDate('dataMovimentacao', '>=', $this->filtros['dataInicio']);
        }
        if (!empty($this->filtros['dataFim'])) {
            $query->whereDate('dataMovimentacao', '<=', $this->filtros['dataFim']);
        }
        if (!empty($this->filtros['tipoMovimentacao'])) {
            $query->where('tipoMovimentacao', $this->filtros['tipoMovimentacao']);
        }
        if (!empty($this->filtros['status'])) {
            $query->where('statusMovimentacao', $this->filtros['status']);
        }

        return $query->orderBy('dataMovimentacao', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tipo',
            'Material',
            'Quantidade',
            'Operador',
            'Usuário Retirada',
            'Status',
            'Data Movimentação',
            'Observação',
        ];
    }

    public function map($mov): array
    {
        return [
            $mov->idMovimentacao,
            $mov->tipoMovimentacao,
            $mov->material->nomeMaterial ?? '—',
            $mov->quantidadeMovimentacao,
            $mov->usuario->nomeUsuario ?? '—',
            $mov->usuarioRetirada->nomeUsuario ?? '—',
            $mov->statusMovimentacao,
            \Carbon\Carbon::parse($mov->dataMovimentacao)->format('d/m/Y H:i'),
            $mov->observacaoMovimentacao ?? '',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1a3c5e']],
            ],
        ];
    }
}
