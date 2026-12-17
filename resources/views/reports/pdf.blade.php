
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Equipment Inventory Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #343a40;
            color: white;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <h2>Pickleball Equipment Inventory Report</h2>

    <p class="subtitle">
        Generated on: {{ now()->format('F d, Y h:i A') }}
    </p>

    <p>Total Equipment Records: {{ $equipment->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Equipment Name</th>
                <th>Category</th>
                <th>Unit Price</th>
                <th>Description</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($equipment as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->equipment_name }}</td>
                    <td>{{ $item->category }}</td>
                    <td>PHP {{ number_format($item->unit_price, 2) }}</td>
                    <td>{{ $item->description }}</td>
                    <td>{{ $item->availability_status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No equipment records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Pickleball Inventory Management System
    </div>

</body>
</html>
