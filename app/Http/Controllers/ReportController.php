<?php

namespace App\Http\Controllers;

use App\Exports\PropertiesExport;
use App\Exports\RevenueExport;
use App\Exports\TransactionsExport;
use App\Http\Controllers\Traits\HasDateExpressions;
use App\Models\Client;
use App\Models\Property;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    use HasDateExpressions;

    /**
     * Display the reports dashboard.
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Property reports.
     */
    public function properties(Request $request)
    {
        $query = Property::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $properties = $query->latest()->get();

        return view('reports.properties', compact('properties'));
    }

    /**
     * Client reports.
     */
    public function clients(Request $request)
    {
        $query = Client::withCount('transactions');

        if ($request->filled('active_only')) {
            $query->having('transactions_count', '>', 0);
        }

        $clients = $query->latest()->get();

        return view('reports.clients', compact('clients'));
    }

    /**
     * Sales reports grouped by period.
     */
    public function sales(Request $request)
    {
        $period = $request->get('period', 'monthly');

        $salesQuery = Transaction::where('transaction_type', 'Sale')
            ->where('payment_status', 'Paid');

        $groupBy = $this->periodExpr($period);
        $sales = $salesQuery->select(
            DB::raw($groupBy . ' as period'),
            DB::raw('SUM(amount) as total_amount'),
            DB::raw('COUNT(*) as total_count')
        )
        ->groupBy('period')
        ->orderBy('period', 'desc')
        ->get();

        $totalSalesAmount = $sales->sum('total_amount');
        $totalSalesCount = $sales->sum('total_count');

        return view('reports.sales', compact('sales', 'period', 'totalSalesAmount', 'totalSalesCount'));
    }

    /**
     * Rental reports grouped by period.
     */
    public function rentals(Request $request)
    {
        $period = $request->get('period', 'monthly');

        $rentalQuery = Transaction::where('transaction_type', 'Rental')
            ->where('payment_status', 'Paid');

        $groupBy = $this->periodExpr($period);
        $rentals = $rentalQuery->select(
            DB::raw($groupBy . ' as period'),
            DB::raw('SUM(amount) as total_amount'),
            DB::raw('COUNT(*) as total_count')
        )
        ->groupBy('period')
        ->orderBy('period', 'desc')
        ->get();

        $totalRentalsAmount = $rentals->sum('total_amount');
        $totalRentalsCount = $rentals->sum('total_count');

        return view('reports.rentals', compact('rentals', 'period', 'totalRentalsAmount', 'totalRentalsCount'));
    }

    /**
     * Revenue reports.
     */
    public function revenue(Request $request)
    {
        $year = $request->get('year', Carbon::now()->year);

        $monthlyRevenue = Transaction::where('payment_status', 'Paid')
            ->whereYear('transaction_date', $year)
            ->select(
                DB::raw($this->monthExpr() . ' as month'),
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $totalRevenue = $monthlyRevenue->sum('total');
        $yearlyRevenue = Transaction::where('payment_status', 'Paid')
            ->select(
                DB::raw($this->yearExpr() . ' as year'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->get();

        return view('reports.revenue', compact('monthlyRevenue', 'totalRevenue', 'yearlyRevenue', 'year'));
    }

    /**
     * Export properties report to PDF.
     */
    public function exportPropertiesPdf(Request $request)
    {
        $query = Property::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $properties = $query->latest()->get();
        $pdf = Pdf::loadView('reports.pdf.properties', compact('properties'));

        return $pdf->download('properties-report.pdf');
    }

    /**
     * Export transactions report to PDF.
     */
    public function exportTransactionsPdf(Request $request)
    {
        $query = Transaction::with(['client', 'property']);

        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }

        if ($request->filled('date_from')) {
            $query->where('transaction_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('transaction_date', '<=', $request->date_to);
        }

        $transactions = $query->latest()->get();
        $pdf = Pdf::loadView('reports.pdf.transactions', compact('transactions'));

        return $pdf->download('transactions-report.pdf');
    }

    /**
     * Export revenue report to PDF.
     */
    public function exportRevenuePdf(Request $request)
    {
        $year = $request->get('year', Carbon::now()->year);

        $monthlyRevenue = Transaction::where('payment_status', 'Paid')
            ->whereYear('transaction_date', $year)
            ->select(
                DB::raw($this->monthExpr() . ' as month'),
                DB::raw('SUM(amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $totalRevenue = $monthlyRevenue->sum('total');
        $pdf = Pdf::loadView('reports.pdf.revenue', compact('monthlyRevenue', 'totalRevenue', 'year'));

        return $pdf->download('revenue-report-' . $year . '.pdf');
    }

    /**
     * Export properties report to Excel.
     */
    public function exportPropertiesExcel(Request $request)
    {
        return Excel::download(new PropertiesExport($request->get('status'), $request->get('type')), 'properties-report.xlsx');
    }

    /**
     * Export transactions report to Excel.
     */
    public function exportTransactionsExcel(Request $request)
    {
        return Excel::download(new TransactionsExport(
            $request->get('transaction_type'),
            $request->get('date_from'),
            $request->get('date_to')
        ), 'transactions-report.xlsx');
    }

    /**
     * Export revenue report to Excel.
     */
    public function exportRevenueExcel(Request $request)
    {
        return Excel::download(new RevenueExport($request->get('year', Carbon::now()->year)), 'revenue-report-' . $request->get('year', Carbon::now()->year) . '.xlsx');
    }

}
