<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Properties Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #667eea; color: white; font-weight: bold; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .footer { text-align: center; font-size: 10px; color: #666; margin-top: 20px; }
        .status-available { color: #28a745; font-weight: bold; }
        .status-sold { color: #6c757d; font-weight: bold; }
        .status-rented { color: #17a2b8; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Properties Report</h1>
    <p>Generated on: {{ now()->format('d F Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Title</th>
                <th>Type</th>
                <th>Price</th>
                <th>Location</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($properties as $property)
            <tr>
                <td>{{ $property->property_code }}</td>
                <td>{{ $property->title }}</td>
                <td>{{ $property->type }}</td>
                <td>RWF {{ number_format($property->price, 0, '.', ',') }}</td>
                <td>{{ $property->location }}</td>
                <td class="status-{{ strtolower($property->status) }}">{{ $property->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Real Estate Management System &copy; {{ date('Y') }}
    </div>
</body>
</html>
