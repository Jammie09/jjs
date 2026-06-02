<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesExportController extends Controller
{
    public function export(Request $request): StreamedResponse
    {
        $start = Carbon::parse($request->input('start', now()->startOfMonth()))->startOfDay();
        $end   = Carbon::parse($request->input('end',   now()))->endOfDay();

        $filename = 'reconciliation_' . $start->format('Ymd') . '_' . $end->format('Ymd') . '.csv';

        $orders = Order::whereBetween('created_at', [$start, $end])
            ->with('bill.customer:id,name')
            ->get();

        return response()->streamDownload(function () use ($orders, $start, $end) {
            $handle = fopen('php://output', 'w');

            // Summary header
            fputcsv($handle, ['JJS Bar — Sales Reconciliation']);
            fputcsv($handle, ['Period', $start->format('d M Y') . ' – ' . $end->format('d M Y')]);
            fputcsv($handle, ['Generated', now()->format('d M Y H:i')]);
            fputcsv($handle, []);

            // Column headers
            fputcsv($handle, ['Order #', 'Customer', 'Bill #', 'Status', 'Amount (MWK)', 'Date']);

            $total = 0;
            foreach ($orders as $order) {
                fputcsv($handle, [
                    '#' . $order->id,
                    $order->bill?->customer?->name ?? 'N/A',
                    '#' . ($order->bill_id ?? ''),
                    ucfirst($order->status),
                    number_format($order->subtotal, 2),
                    $order->created_at->format('d M Y H:i'),
                ]);
                $total += (float) $order->subtotal;
            }

            fputcsv($handle, []);
            fputcsv($handle, ['', '', '', 'TOTAL', number_format($total, 2), '']);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
