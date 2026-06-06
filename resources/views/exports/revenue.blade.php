@php
    $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
@endphp
<table>
    <thead>
        <tr>
            <th>Month</th>
            <th>Revenue</th>
            <th>Transaction Count</th>
        </tr>
    </thead>
    <tbody>
        @foreach($monthlyRevenue as $rev)
        <tr>
            <td>{{ $months[$rev->month - 1] }} {{ $year }}</td>
            <td>{{ $rev->total }}</td>
            <td>{{ $rev->count }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th>Total</th>
            <th>{{ $totalRevenue }}</th>
            <th>{{ $monthlyRevenue->sum('count') }}</th>
        </tr>
    </tfoot>
</table>
