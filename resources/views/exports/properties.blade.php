<table>
    <thead>
        <tr>
            <th>Code</th>
            <th>Title</th>
            <th>Type</th>
            <th>Price</th>
            <th>Location</th>
            <th>Bedrooms</th>
            <th>Bathrooms</th>
            <th>Size (sqm)</th>
            <th>Status</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody>
        @foreach($properties as $property)
        <tr>
            <td>{{ $property->property_code }}</td>
            <td>{{ $property->title }}</td>
            <td>{{ $property->type }}</td>
            <td>{{ $property->price }}</td>
            <td>{{ $property->location }}</td>
            <td>{{ $property->bedrooms ?? 0 }}</td>
            <td>{{ $property->bathrooms ?? 0 }}</td>
            <td>{{ $property->size ?? 0 }}</td>
            <td>{{ $property->status }}</td>
            <td>{{ $property->created_at->format('Y-m-d') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
