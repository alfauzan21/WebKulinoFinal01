<?php

namespace App\Exports\Sheets;

use App\Models\Visitor;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VisitorsDetailSheet implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Visitor::whereDate('visited_at', '>=', $this->startDate)
            ->whereDate('visited_at', '<=', $this->endDate)
            ->latest('visited_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'IP Address',
            'City',
            'Country',
            'Device Type',
            'Browser',
            'Platform',
            'User Agent',
            'Visited At'
        ];
    }

    public function map($visitor): array
    {
        return [
            $visitor->id,
            $visitor->ip_address,
            $visitor->city,
            $visitor->country,
            $visitor->device_type,
            $visitor->browser,
            $visitor->platform,
            $visitor->user_agent,
            $visitor->visited_at,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4F46E5']]],
        ];
    }

    public function title(): string
    {
        return 'Detailed Data';
    }
}
