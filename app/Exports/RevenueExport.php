<?php

namespace App\Exports;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RevenueExport implements FromView, WithTitle, ShouldAutoSize
{
    protected $year;

    public function __construct($year = null)
    {
        $this->year = $year ?? Carbon::now()->year;
    }

    public function view(): View
    {
        $driver = DB::connection()->getDriverName();
        $monthExpr = $driver === 'sqlite'
            ? "CAST(strftime('%m', transaction_date) AS INTEGER)"
            : 'MONTH(transaction_date)';

        $monthlyRevenue = Transaction::where('payment_status', 'Paid')
            ->whereYear('transaction_date', $this->year)
            ->select(
                DB::raw("{$monthExpr} as month"),
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $totalRevenue = $monthlyRevenue->sum('total');
        $year = $this->year;

        return view('exports.revenue', compact('monthlyRevenue', 'totalRevenue', 'year'));
    }

    public function title(): string
    {
        return "Revenue Report {$this->year}";
    }
}
