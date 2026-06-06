<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Property;
use App\Models\Transaction;
use App\Http\Controllers\Traits\HasDateExpressions;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use HasDateExpressions;

    /**
     * Display the dashboard with statistics and charts.
     */
    public function index()
    {
        // Summary Statistics
        $totalProperties = Property::count();
        $totalClients = Client::count();
        $totalSales = Transaction::where('transaction_type', 'Sale')->count();
        $totalRentals = Transaction::where('transaction_type', 'Rental')->count();
        $totalRevenue = Transaction::where('payment_status', 'Paid')->sum('amount');
        $availableProperties = Property::where('status', 'Available')->count();
        $soldProperties = Property::where('status', 'Sold')->count();
        $rentedProperties = Property::where('status', 'Rented')->count();

        // Monthly Sales Data (Last 12 Months) - database agnostic
        $monthlySales = $this->getMonthlySummary('Sale');

        // Monthly Rentals Data (Last 12 Months) - database agnostic
        $monthlyRentals = $this->getMonthlySummary('Rental');

        // Revenue Data (Last 12 Months) - database agnostic
        $monthlyRevenue = Transaction::select(
            DB::raw($this->monthExpr() . ' as month'),
            DB::raw($this->yearExpr() . ' as year'),
            DB::raw('SUM(amount) as total')
        )
        ->where('payment_status', 'Paid')
        ->where('transaction_date', '>=', Carbon::now()->subYear())
        ->groupBy('year', 'month')
        ->orderBy('year', 'asc')
        ->orderBy('month', 'asc')
        ->get();

        // Recent Transactions
        $recentTransactions = Transaction::with(['client', 'property'])
            ->latest()
            ->take(10)
            ->get();

        // Properties by Type
        $propertiesByType = Property::select('type', DB::raw('COUNT(*) as count'))
            ->groupBy('type')
            ->get();

        // Recent Activities
        $recentProperties = Property::latest()->take(5)->get();
        $recentClients = Client::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalProperties',
            'totalClients',
            'totalSales',
            'totalRentals',
            'totalRevenue',
            'availableProperties',
            'soldProperties',
            'rentedProperties',
            'monthlySales',
            'monthlyRentals',
            'monthlyRevenue',
            'recentTransactions',
            'propertiesByType',
            'recentProperties',
            'recentClients'
        ));
    }

    /**
     * Get monthly summary for a transaction type.
     */
    private function getMonthlySummary(string $type)
    {
        return Transaction::select(
            DB::raw($this->monthExpr() . ' as month'),
            DB::raw($this->yearExpr() . ' as year'),
            DB::raw('SUM(amount) as total'),
            DB::raw('COUNT(*) as count')
        )
        ->where('transaction_type', $type)
        ->where('transaction_date', '>=', Carbon::now()->subYear())
        ->groupBy('year', 'month')
        ->orderBy('year', 'asc')
        ->orderBy('month', 'asc')
        ->get();
    }
}
