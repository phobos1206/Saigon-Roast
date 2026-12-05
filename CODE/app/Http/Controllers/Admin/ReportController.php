<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfMonth()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $baseQuery = Order::betweenDates($fromDate, $toDate);

        $totalOrders = (clone $baseQuery)->count();
        $completedOrders = (clone $baseQuery)->status(OrderStatus::Completed->value)->count();
        $cancelledOrders = (clone $baseQuery)->status(OrderStatus::Cancelled->value)->count();
        $totalRevenue = (clone $baseQuery)->revenue()->sum('total_amount');

        $dailySales = (clone $baseQuery)
            ->revenue()
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        return view('admin.reports.index', compact(
            'fromDate',
            'toDate',
            'totalOrders',
            'completedOrders',
            'cancelledOrders',
            'totalRevenue',
            'dailySales'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $fromDate = $request->input('from_date', now()->startOfMonth()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $orders = Order::betweenDates($fromDate, $toDate)->latest()->get();
        $fileName = "saigon-roast-orders-{$fromDate}-to-{$toDate}.csv";

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            // Thêm BOM để Excel mở tiếng Việt không bị lỗi font
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['Mã đơn', 'Khách hàng', 'Email', 'Loại khách', 'Tổng tiền (VND)', 'Trạng thái', 'Ngày đặt']);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_code,
                    $order->customer_name,
                    $order->customer_email,
                    $order->user_id ? 'Member' : 'Guest',
                    $order->total_amount,
                    $order->status->label(),
                    $order->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($handle);
        }, $fileName);
    }
}
