<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    /**
     * Display a listing of orders - All authenticated users can view.
     */
    public function index(Request $request)
    {
        $query = Order::with('company');

        // Apply search if provided
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('company', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Apply payment status filter
        if ($request->has('payment_status') && !empty($request->payment_status)) {
            $query->where('payment_status', $request->payment_status);
        }

        // Apply work status filter
        if ($request->has('work_status') && !empty($request->work_status)) {
            $query->where('work_status', $request->work_status);
        }

        // Apply company filter (from company view page card links)
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);
        $orders->appends($request->only(['search', 'payment_status', 'work_status', 'company_id']));

        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new order - Admin only.
     */
    public function create()
    {
        $this->authorizeAdmin();
        $companies = Company::orderBy('name')->get();
        $nextOrderNumber = Order::getNextOrderNumber();
        return view('orders.create', compact('companies', 'nextOrderNumber'));
    }

    /**
     * Store a newly created order - Admin only.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        if (!$request->filled('order_number')) {
            $request->merge(['order_number' => Order::getNextOrderNumber()]);
        }

        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'order_number' => 'required|unique:orders,order_number',
            'total_order' => 'required|integer|min:0',
            'completed_order' => 'required|integer|min:0',
            'ongoing_order' => 'required|integer|min:0',
            'total_amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:pending,paid,partial,not_paid',
            'work_status' => 'required|in:ongoing,completed,not_paid,closed',
            'order_date' => 'nullable|date',
            'due_date' => 'required|date',
            'calibrated_at' => 'nullable|date',
            'last_calibration_date' => 'nullable|date',
            'next_calibration_date' => 'nullable|date',
            'description' => 'nullable|string',
            'calibration_notes' => 'nullable|string',
            'certificate_number' => 'nullable|string',
            'receipt_no' => 'nullable|string',
        ]);

        $receiptNo = $request->receipt_no;
        if (empty($receiptNo)) {
            $receiptNo = \App\Services\CertificateNumberService::generateReceiptNumber(
                $request->company_id,
                $request->order_date
            );
        }

        $orderData = $request->all();
        $orderData['receipt_no'] = $receiptNo;
        $order = Order::create($orderData);

        return redirect()->route('orders.index')->with('success', 'Order created successfully with Order #' . $order->order_number . '!');
    }

    /**
     * Display the specified order - All authenticated users can view.
     */
    public function show($id)
    {
        $order = Order::with('company')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified order - Admin only.
     */
    public function edit($id)
    {
        $this->authorizeAdmin();
        $order = Order::findOrFail($id);
        $companies = Company::orderBy('name')->get();
        return view('orders.edit', compact('order', 'companies'));
    }

    /**
     * Update the specified order - Admin only.
     */
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();
        $order = Order::findOrFail($id);

        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'order_number' => 'required|unique:orders,order_number,' . $id,
            'total_order' => 'required|integer|min:0',
            'completed_order' => 'required|integer|min:0',
            'ongoing_order' => 'required|integer|min:0',
            'total_amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:pending,paid,partial,not_paid',
            'work_status' => 'required|in:ongoing,completed,not_paid,closed',
            'order_date' => 'nullable|date',
            'due_date' => 'required|date',
            'calibrated_at' => 'nullable|date',
            'last_calibration_date' => 'nullable|date',
            'next_calibration_date' => 'nullable|date',
            'description' => 'nullable|string',
            'calibration_notes' => 'nullable|string',
            'certificate_number' => 'nullable|string',
            'receipt_no' => 'nullable|string',
        ]);

        $orderData = $request->all();
        if (empty($orderData['receipt_no'])) {
            $orderData['receipt_no'] = \App\Services\CertificateNumberService::generateReceiptNumber(
                $request->company_id,
                $request->order_date,
                $order->id
            );
        }

        $order->update($orderData);

        return redirect()->route('orders.index')->with('success', 'Order updated successfully!');
    }

    /**
     * Remove the specified order - Admin only.
     */
    public function destroy($id)
    {
        $this->authorizeAdmin();
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully!');
    }

    /**
     * Update order status - Admin only.
     */
    public function updateStatus(Request $request, $id)
    {
        $this->authorizeAdmin();
        $order = Order::findOrFail($id);
        $order->updateOrderQuantities();

        return redirect()->route('orders.show', $id)->with('success', 'Order status updated!');
    }

    /**
     * Mark order as paid - Admin only.
     */
    public function markAsPaid($id)
    {
        $this->authorizeAdmin();
        $order = Order::findOrFail($id);
        $order->markAsPaid();

        return redirect()->route('orders.show', $id)->with('success', 'Order marked as paid!');
    }

    /**
     * Mark order as completed - Admin only.
     */
    public function markAsCompleted($id)
    {
        $this->authorizeAdmin();
        $order = Order::findOrFail($id);
        $order->markAsCompleted();

        return redirect()->route('orders.show', $id)->with('success', 'Order marked as completed!');
    }

    /**
     * Mark order as closed - Admin only.
     */
    public function markAsClosed($id)
    {
        $this->authorizeAdmin();
        $order = Order::findOrFail($id);
        $order->markAsClosed();

        return redirect()->route('orders.show', $id)->with('success', 'Order marked as closed!');
    }

    /**
     * Export orders as CSV - Admin only.
     */
    public function exportCsv()
    {
        $this->authorizeAdmin();
        $orders = Order::with('company')->get();

        $filename = "orders_" . date('Y-m-d_His') . ".csv";
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        fputcsv($handle, ['ID', 'Order Number', 'Company', 'Total Orders', 'Completed', 'Ongoing', 'Total Amount', 'Paid Amount', 'Payment Status', 'Work Status', 'Order Date', 'Due Date']);

        foreach ($orders as $order) {
            fputcsv($handle, [
                $order->id,
                $order->order_number,
                $order->company->name,
                $order->total_order,
                $order->completed_order,
                $order->ongoing_order,
                $order->total_amount,
                $order->paid_amount,
                $order->payment_status,
                $order->work_status,
                $order->order_date,
                $order->due_date,
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * Export orders as PDF - Admin only.
     */
    public function exportPdf()
    {
        $this->authorizeAdmin();
        $orders = Order::with('company')->get();
        $pdf = Pdf::loadView('orders.export_pdf', compact('orders'));
        return $pdf->download('orders_' . date('Y-m-d_His') . '.pdf');
    }

    // Authorization helper methods
    private function authorizeAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Only administrators can perform this action.');
        }
    }
}
