<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Client Name</th>
            <th>Client Email</th>
            <th>Property</th>
            <th>Property Code</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Payment Status</th>
            <th>Notes</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $transaction)
        <tr>
            <td>{{ $transaction->trans_id }}</td>
            <td>{{ $transaction->client->name ?? 'N/A' }}</td>
            <td>{{ $transaction->client->email ?? 'N/A' }}</td>
            <td>{{ $transaction->property->title ?? 'N/A' }}</td>
            <td>{{ $transaction->property->property_code ?? 'N/A' }}</td>
            <td>{{ $transaction->transaction_type }}</td>
            <td>{{ $transaction->amount }}</td>
            <td>{{ $transaction->transaction_date->format('Y-m-d') }}</td>
            <td>{{ $transaction->payment_status }}</td>
            <td>{{ $transaction->notes ?? '' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
