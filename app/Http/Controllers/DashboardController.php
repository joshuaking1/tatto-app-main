<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // KPI 1: Today's Sales
        $todaysSales = Sale::whereDate('created_at', $today)->sum('total_amount');

        // KPI 2: Today's Bookings
        $todaysBookingsCount = Booking::whereDate('start_time', $today)->count();
        
        // KPI 3: Total Outstanding Revenue from upcoming confirmed bookings
        // This is a more complex query. It joins bookings with services to get the price.
        $upcomingRevenue = Booking::where('start_time', '>', now())
            ->where('status', 'confirmed')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->sum('services.price');

        // KPI 4: Low Stock Items
        $lowStockItemsCount = DB::table('products')
            ->where('quantity', '<=', DB::raw('reorder_threshold'))
            ->count();
            
        // Data for the Sales Chart (Last 7 Days)
        $salesChartData = Sale::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('created_at', '>=', Carbon::today()->subDays(6))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // Format data for the chart library
        $chartLabels = $salesChartData->pluck('date')->map(function ($date) {
            return Carbon::parse($date)->format('D, M j');
        });
        $chartValues = $salesChartData->pluck('total');
        
        return view('dashboard', [
            'todaysSales' => $todaysSales,
            'todaysBookingsCount' => $todaysBookingsCount,
            'upcomingRevenue' => $upcomingRevenue,
            'lowStockItemsCount' => $lowStockItemsCount,
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
        ]);
    }
}
