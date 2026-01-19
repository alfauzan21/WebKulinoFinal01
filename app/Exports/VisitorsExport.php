<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\Sheets\VisitorsDetailSheet;
use App\Exports\Sheets\VisitorsSummarySheet;

class VisitorsExport implements WithMultipleSheets
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function sheets(): array
    {
        return [
            new VisitorsSummarySheet($this->startDate, $this->endDate),
            new VisitorsDetailSheet($this->startDate, $this->endDate),
        ];
    }
}
