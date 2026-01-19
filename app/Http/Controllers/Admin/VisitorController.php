<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Visitor;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Exports\VisitorsExport;
use Maatwebsite\Excel\Facades\Excel;

class VisitorController extends Controller
{
    public function index(Request $request)
    {
        // Date Filter (Default: This Month)
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        // Base Query
        $query = Visitor::whereDate('visited_at', '>=', $startDate)
            ->whereDate('visited_at', '<=', $endDate);

        // 1. Visitor Stats over time (for Line Chart)
        $visitorsOverTime = (clone $query)
            ->select(DB::raw('DATE(visited_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 2. Device Stats (for Pie Chart)
        $deviceStats = (clone $query)
            ->select('device_type', DB::raw('count(*) as count'))
            ->groupBy('device_type')
            ->get();

        // 3. Location/Country Stats (for Bar Chart)
        // If country is null/unknown, group as 'Unknown'
        $locationStats = (clone $query)
            ->select('country', DB::raw('count(*) as count'))
            ->groupBy('country')
            ->orderByDesc('count')
            ->limit(10) // Top 10 countries
            ->get();

        // Summary Cards
        $totalVisitors = $query->count();

        // Latest Visitor
        $latestVisitor = Visitor::latest('visited_at')->first();

        // 4. Detailed History Table
        $visitorsTable = (clone $query)
            ->latest('visited_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.visitors.index', compact(
            'startDate',
            'endDate',
            'visitorsOverTime',
            'deviceStats',
            'locationStats',
            'totalVisitors',
            'latestVisitor',
            'visitorsTable'
        ));
    }
    public function export(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        return Excel::download(new VisitorsExport($startDate, $endDate), 'visitors_report_' . $startDate . '_to_' . $endDate . '.xlsx');
    }
}
