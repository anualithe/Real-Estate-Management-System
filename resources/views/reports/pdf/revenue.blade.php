<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Revenue Report - {{ $year }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #667eea; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .footer { text-align: center; font-size: 10px; color: #666; margin-top: 20px; }
        .total { font-weight: bold; background-color: #e8f0fe; }
        .month-name { font-weight: bold; }
    </style>
</head>
<body>
    <h1>Revenue Report - {{ $year }}</h1>
    <p>Generated on: {{ now()->format('d F Y H:i') }}</p>

    <h3>Total Revenue: RWF {{ number_format($totalRevenue, 0, '.', ',') }}</h3>

    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th>Revenue</th>
            </tr>
        </thead>
        <tbody>
            @php $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']; @endphp
            @foreach(range(1, 12) as $monthNum)
                @php
                    $monthData = $monthlyRevenue->firstWhere('month', $monthNum);
                @endphp
                <tr>
                    <td class="month-name">{{ $months[$monthNum - 1] }}</td>
                    <td>RWF {{ number_format($monthData->total ?? 0, 0, '.', ',') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td>Total</td>
                <td>RWF {{ number_format($totalRevenue, 0, '.', ',') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Real Estate Management System &copy; {{ date('Y') }}
    </div>
</body>
</html>
