<?php

namespace App\Exports;

use App\Models\Transaction;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TransactionsExport implements FromView, WithTitle, ShouldAutoSize
{
    protected $type;
    protected $dateFrom;
    protected $dateTo;

    public function __construct($type = null, $dateFrom = null, $dateTo = null)
    {
        $this->type = $type;
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
    }

    public function view(): View
    {
        $query = Transaction::with(['client', 'property']);

        if ($this->type) {
            $query->where('transaction_type', $this->type);
        }

        if ($this->dateFrom) {
            $query->where('transaction_date', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->where('transaction_date', '<=', $this->dateTo);
        }

        $transactions = $query->latest()->get();

        return view('exports.transactions', compact('transactions'));
    }

    public function title(): string
    {
        return 'Transactions Report';
    }
}
