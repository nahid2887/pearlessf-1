<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Orders Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #333;
            font-size: 18px;
        }
        .header p {
            margin: 3px 0;
            color: #666;
            font-size: 11px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 9px;
            color: #666;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
<div class="header">
    <h1>Orders Report</h1>
    <p>Generated on: {{ date('F d, Y h:i A') }}</p>
    <p>Total Orders: {{ $orders->count() }} | Total Amount: ৳{{ number_format($orders->sum('total_amount'), 2) }}</p>
</div>

<table>
    <thead>
    <tr>
        <th>Order #</th>
        <th>Company</th>
        <th>Total</th>
        <th>Completed</th>
        <th>Ongoing</th>
        <th class="text-right">Total Amount</th>
        <th class="text-right">Paid Amount</th>
        <th>Payment Status</th>
        <th>Work Status</th>
        <th>Date</th>
    </tr>
    </thead>
    <tbody>
    @foreach($orders as $order)
        <tr>
            <td><strong>{{ $order->order_number }}</strong></td>
            <td>{{ $order->company->name ?? 'N/A' }}</td>
            <td>{{ $order->total_order }}</td>
            <td>{{ $order->completed_order }}</td>
            <td>{{ $order->ongoing_order }}</td>
            <td class="text-right">৳{{ number_format($order->total_amount, 2) }}</td>
            <td class="text-right">৳{{ number_format($order->paid_amount, 2) }}</td>
            <td>
                @if($order->payment_status == 'paid')
                    <span style="color: green;">Paid</span>
                @elseif($order->payment_status == 'pending')
                    <span style="color: orange;">Pending</span>
                @elseif($order->payment_status == 'partial')
                    <span style="color: blue;">Partial</span>
                @else
                    <span style="color: red;">Not Paid</span>
                @endif
            </td>
            <td>
                @if($order->work_status == 'completed')
                    <span style="color: green;">Completed</span>
                @elseif($order->work_status == 'ongoing')
                    <span style="color: blue;">Ongoing</span>
                @elseif($order->work_status == 'closed')
                    <span style="color: gray;">Closed</span>
                @else
                    <span style="color: red;">Not Paid</span>
                @endif
            </td>
            <td>{{ $order->order_date ? $order->order_date->format('Y-m-d') : 'N/A' }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="footer">
    <p>This is a system-generated report from Peerless EMS. All rights reserved.</p>
</div>
</body>
</html>
