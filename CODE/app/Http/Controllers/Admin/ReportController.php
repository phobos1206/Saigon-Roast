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
        [$fromDate, $toDate] = $this->dateRange($request);

        $baseQuery = Order::betweenDates($fromDate, $toDate);

        $totalOrders     = (clone $baseQuery)->count();
        $completedOrders = (clone $baseQuery)->status(OrderStatus::Completed->value)->count();
        $cancelledOrders = (clone $baseQuery)->status(OrderStatus::Cancelled->value)->count();
        $totalRevenue    = (clone $baseQuery)->revenue()->sum('total');

        // Doanh thu theo ngày (không tính đơn đã hủy)
        $dailySales = (clone $baseQuery)
            ->revenue()
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('SUM(total) as revenue')
            )
            ->groupBy(DB::raw('DATE(created_at)'))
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
        [$fromDate, $toDate] = $this->dateRange($request);

        $orders = Order::betweenDates($fromDate, $toDate)->latest()->cursor(); // không nạp hết vào RAM

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            // BOM để Excel mở tiếng Việt không lỗi font
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['Order number', 'Customer', 'Email', 'Type', 'Total (VND)', 'Status', 'Placed at']);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $this->csvSafe($order->customer_name),
                    $this->csvSafe($order->customer_email),
                    $order->user_id ? 'Member' : 'Guest',
                    $order->total,
                    $order->status->label(),
                    $order->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($handle);
        }, "saigon-roast-orders-{$fromDate}-to-{$toDate}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /** Validate khoảng ngày; mặc định từ đầu tháng đến hôm nay. */
    private function dateRange(Request $request): array
    {
        $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date'   => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        return [
            $request->input('from_date') ?: now()->startOfMonth()->toDateString(),
            $request->input('to_date') ?: now()->toDateString(),
        ];
    }

    /** Chống CSV/Excel formula injection: ô bắt đầu bằng = + - @ sẽ bị Excel chạy như công thức. */
    private function csvSafe(?string $value): ?string
    {
        return $value !== null && preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }
}
