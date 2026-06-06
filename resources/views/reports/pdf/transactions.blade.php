<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Transactions Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #667eea; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .footer { text-align: center; font-size: 10px; color: #666; margin-top: 20px; }
        .text-success { color: #28a745; }
        .text-warning { color: #ffc107; }
        .text-info { color: #17a2b8; }
        .summary { margin-bottom: 20px; }
        .summary-item { display: inline-block; margin-right: 20px; }
    </style>
</head>
<body>
    <h1>Transactions Report</h1>
    <p>Generated on: {{ now()->format('d F Y H:i') }}</p>

    <div class="summary">
        <h3>Summary</h3>
        <p>Total Transactions: {{ $transactions->count() }}</p>
        <p>Total Amount: RWF {{ number_format($transactions->sum('amount'), 0, '.', ',') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Property</th>
                <th>Type</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
            <tr>
                <td>#{{ $transaction->trans_id }}</td>
                <td>{{ $transaction->client->name ?? 'N/A' }}</td>
                <td>{{ $transaction->property->title ?? 'N/A' }}</td>
                <td>{{ $transaction->transaction_type }}</td>
                <td>RWF {{ number_format($transaction->amount, 0, '.', ',') }}</td>
                <td>{{ $transaction->transaction_date->format('d M Y') }}</td>
                <td>{{ $transaction->payment_status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Real Estate Management System &copy; {{ date('Y') }}
    </div>
</body>
</html>
