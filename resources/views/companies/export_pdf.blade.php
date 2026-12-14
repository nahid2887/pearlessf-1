<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Companies Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
<div class="header">
    <h1>Companies Report</h1>
    <p>Generated on: {{ date('F d, Y h:i A') }}</p>
    <p>Total Companies: {{ $companies->count() }}</p>
</div>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Company Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>City</th>
        <th>Payment Status</th>
    </tr>
    </thead>
    <tbody>
    @foreach($companies as $company)
        <tr>
            <td>{{ $company->id }}</td>
            <td>{{ $company->name }}</td>
            <td>{{ $company->email_primary ?? 'N/A' }}</td>
            <td>{{ $company->contact_primary ?? 'N/A' }}</td>
            <td>{{ $company->city ?? 'N/A' }}</td>
            <td>
                @if($company->payment_status == 'paid')
                    <span style="color: green;">Paid</span>
                @elseif($company->payment_status == 'pending')
                    <span style="color: orange;">Pending</span>
                @elseif($company->payment_status == 'partial')
                    <span style="color: blue;">Partial</span>
                @else
                    <span style="color: red;">Not Paid</span>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="footer">
    <p>This is a system-generated report. All rights reserved.</p>
</div>
</body>
</html>
