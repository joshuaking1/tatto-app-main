<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\DailyAnalytics;
use App\Models\Staff;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    /**
     * Display the main analytics dashboard
     */
    public function index()
    {
        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        // Today's analytics
        $todayAnalytics = $this->getDailyAnalytics($today);
        
        // This week's summary
        $weekAnalytics = $this->getWeeklyAnalytics($thisWeek);
        
        // This month's summary
        $monthAnalytics = $this->getMonthlyAnalytics($thisMonth);
        
        // Last month comparison
        $lastMonthAnalytics = $this->getMonthlyAnalytics($lastMonth);

        // Recent trends (last 30 days)
        $recentTrends = $this->getRecentTrends(30);

        // Top performing staff
        $topStaff = $this->getTopPerformingStaff(7);

        // Revenue breakdown
        $revenueBreakdown = $this->getRevenueBreakdown($thisMonth);

        // Customer analytics
        $customerAnalytics = $this->getCustomerAnalytics($thisMonth);

        return view('analytics.index', compact(
            'todayAnalytics',
            'weekAnalytics', 
            'monthAnalytics',
            'lastMonthAnalytics',
            'recentTrends',
            'topStaff',
            'revenueBreakdown',
            'customerAnalytics'
        ));
    }

    /**
     * Get daily analytics for a specific date
     */
    public function getDailyAnalytics($date)
    {
        $analytics = DailyAnalytics::where('date', $date)->first();
        
        if (!$analytics) {
            // Generate analytics if they don't exist
            $analytics = $this->generateDailyAnalytics($date);
        }

        return $analytics;
    }

    /**
     * Get weekly analytics
     */
    public function getWeeklyAnalytics($startDate)
    {
        $endDate = $startDate->copy()->endOfWeek();
        
        return DailyAnalytics::whereBetween('date', [$startDate, $endDate])
            ->selectRaw('
                SUM(total_revenue) as total_revenue,
                SUM(total_transactions) as total_transactions,
                SUM(new_customers) as new_customers,
                SUM(appointments_completed) as appointments_completed,
                AVG(average_transaction_value) as avg_transaction_value,
                SUM(net_profit) as net_profit
            ')
            ->first();
    }

    /**
     * Get monthly analytics
     */
    public function getMonthlyAnalytics($startDate)
    {
        $endDate = $startDate->copy()->endOfMonth();
        
        return DailyAnalytics::whereBetween('date', [$startDate, $endDate])
            ->selectRaw('
                SUM(total_revenue) as total_revenue,
                SUM(total_transactions) as total_transactions,
                SUM(new_customers) as new_customers,
                SUM(appointments_completed) as appointments_completed,
                AVG(average_transaction_value) as avg_transaction_value,
                SUM(net_profit) as net_profit,
                AVG(profit_margin) as avg_profit_margin
            ')
            ->first();
    }

    /**
     * Get recent trends data
     */
    public function getRecentTrends($days = 30)
    {
        $startDate = Carbon::now()->subDays($days);
        
        return DailyAnalytics::where('date', '>=', $startDate)
            ->orderBy('date')
            ->get(['date', 'total_revenue', 'total_transactions', 'new_customers', 'net_profit']);
    }

    /**
     * Get top performing staff
     */
    public function getTopPerformingStaff($days = 7)
    {
        $startDate = Carbon::now()->subDays($days);

        // Aggregate in a subquery and then join to staff to avoid ONLY_FULL_GROUP_BY
        $agg = DB::table('transactions')
            ->where('status', 'completed')
            ->where('type', 'booking')
            ->where('transaction_date', '>=', $startDate)
            ->whereNotNull('staff_id')
            ->groupBy('staff_id')
            ->select([
                'staff_id',
                DB::raw('COUNT(id) as bookings_count'),
                DB::raw('SUM(total_amount) as bookings_sum_total_amount'),
            ]);

        return DB::table('staff')
            ->joinSub($agg, 'tx', function($join) {
                $join->on('tx.staff_id', '=', 'staff.id');
            })
            ->orderByDesc('tx.bookings_sum_total_amount')
            ->limit(5)
            ->select([
                'staff.id', 'staff.name', 'staff.email', 'staff.phone', 'staff.role', 'staff.is_active',
                'tx.bookings_count', 'tx.bookings_sum_total_amount',
            ])
            ->get();
    }

    /**
     * Get revenue breakdown by type
     */
    public function getRevenueBreakdown($startDate)
    {
        $endDate = $startDate->copy()->endOfMonth();
        
        return Transaction::whereBetween('transaction_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->selectRaw('type, SUM(total_amount) as total_revenue, COUNT(*) as transaction_count')
            ->groupBy('type')
            ->get();
    }

    /**
     * Get customer analytics
     */
    public function getCustomerAnalytics($startDate)
    {
        $endDate = $startDate->copy()->endOfMonth();
        
        return [
            'total_customers' => Client::count(),
            'new_customers' => Client::whereBetween('created_at', [$startDate, $endDate])->count(),
            'returning_customers' => Client::whereHas('bookings', function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            })->count(),
            // Average booking value should come from transactions of type 'booking'
            'average_booking_value' => Transaction::whereBetween('transaction_date', [$startDate, $endDate])
                ->where('status', 'completed')
                ->where('type', 'booking')
                ->avg('total_amount') ?? 0,
        ];
    }

    /**
     * Generate daily analytics for a specific date
     */
    public function generateDailyAnalytics($date)
    {
        $startOfDay = $date->startOfDay();
        $endOfDay = $date->endOfDay();

        // Get transactions for the day
        $transactions = Transaction::whereBetween('transaction_date', [$startOfDay, $endOfDay])
            ->where('status', 'completed')
            ->get();

        // Calculate revenue breakdown
        $totalRevenue = $transactions->sum('total_amount');
        $bookingRevenue = $transactions->where('type', 'booking')->sum('total_amount');
        $productSalesRevenue = $transactions->where('type', 'sale')->sum('total_amount');
        $serviceRevenue = $transactions->where('type', 'booking')->sum('total_amount');
        $commissionPaid = $transactions->where('type', 'commission')->sum('total_amount');
        $refunds = $transactions->where('type', 'refund')->sum('total_amount');
        $taxCollected = $transactions->sum('tax_amount');
        $discountsGiven = $transactions->sum('discount_amount');

        // Transaction counts
        $totalTransactions = $transactions->count();
        $bookingTransactions = $transactions->where('type', 'booking')->count();
        $saleTransactions = $transactions->where('type', 'sale')->count();
        $refundTransactions = $transactions->where('type', 'refund')->count();
        $expenseTransactions = $transactions->where('type', 'expense')->count();

        // Customer analytics
        $newCustomers = Client::whereBetween('created_at', [$startOfDay, $endOfDay])->count();
        $totalCustomersServed = $transactions->pluck('client_id')->unique()->count();
        $returningCustomers = $totalCustomersServed - $newCustomers;

        // Staff performance
        $staffHoursWorked = Staff::where('is_active', true)->sum('availability') ?? 0;
        $staffCommissionEarned = $commissionPaid;
        $appointmentsCompleted = Booking::whereBetween('start_time', [$startOfDay, $endOfDay])
            ->where('status', 'completed')
            ->count();
        $appointmentsCancelled = Booking::whereBetween('start_time', [$startOfDay, $endOfDay])
            ->where('status', 'cancelled')
            ->count();
        $appointmentCompletionRate = $appointmentsCompleted + $appointmentsCancelled > 0 
            ? ($appointmentsCompleted / ($appointmentsCompleted + $appointmentsCancelled)) * 100 
            : 0;

        // Calculate averages
        $averageTransactionValue = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;
        $averageBookingValue = $bookingTransactions > 0 ? $bookingRevenue / $bookingTransactions : 0;

        // Service breakdown
        $serviceBreakdown = $transactions->where('type', 'booking')
            ->groupBy('metadata.service_name')
            ->map(function($group) {
                return [
                    'count' => $group->count(),
                    'revenue' => $group->sum('total_amount')
                ];
            });

        // Payment method breakdown
        $paymentMethodBreakdown = $transactions->groupBy('payment_method')
            ->map(function($group) {
                return [
                    'count' => $group->count(),
                    'revenue' => $group->sum('total_amount')
                ];
            });

        // Calculate net profit
        $operatingExpenses = $transactions->where('type', 'expense')->sum('total_amount');
        $netProfit = $totalRevenue - $operatingExpenses;
        $profitMargin = $totalRevenue > 0 ? ($netProfit / $totalRevenue) * 100 : 0;

        // Create or update daily analytics
        $analytics = DailyAnalytics::updateOrCreate(
            ['date' => $date],
            [
                'total_revenue' => $totalRevenue,
                'booking_revenue' => $bookingRevenue,
                'product_sales_revenue' => $productSalesRevenue,
                'service_revenue' => $serviceRevenue,
                'commission_paid' => $commissionPaid,
                'refunds' => $refunds,
                'tax_collected' => $taxCollected,
                'discounts_given' => $discountsGiven,
                'total_transactions' => $totalTransactions,
                'booking_transactions' => $bookingTransactions,
                'sale_transactions' => $saleTransactions,
                'refund_transactions' => $refundTransactions,
                'expense_transactions' => $expenseTransactions,
                'new_customers' => $newCustomers,
                'returning_customers' => $returningCustomers,
                'total_customers_served' => $totalCustomersServed,
                'average_transaction_value' => $averageTransactionValue,
                'average_booking_value' => $averageBookingValue,
                'staff_hours_worked' => $staffHoursWorked,
                'staff_commission_earned' => $staffCommissionEarned,
                'appointments_completed' => $appointmentsCompleted,
                'appointments_cancelled' => $appointmentsCancelled,
                'appointment_completion_rate' => $appointmentCompletionRate,
                'service_breakdown' => $serviceBreakdown,
                'payment_method_breakdown' => $paymentMethodBreakdown,
                'operating_expenses' => $operatingExpenses,
                'net_profit' => $netProfit,
                'profit_margin' => $profitMargin,
            ]
        );

        return $analytics;
    }

    /**
     * Get detailed transaction analysis
     */
    public function transactionAnalysis(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->subDays(30));
        $endDate = $request->get('end_date', Carbon::now());
        $type = $request->get('type');

        $query = Transaction::whereBetween('transaction_date', [$startDate, $endDate])
            ->where('status', 'completed');

        if ($type) {
            $query->where('type', $type);
        }

        $transactions = $query->with(['client', 'staff', 'booking'])
            ->orderBy('transaction_date', 'desc')
            ->paginate(50);

        $summary = $query->selectRaw('
            COUNT(*) as total_transactions,
            SUM(total_amount) as total_revenue,
            AVG(total_amount) as average_transaction,
            MIN(total_amount) as min_transaction,
            MAX(total_amount) as max_transaction
        ')->first();

        return view('analytics.transactions', compact('transactions', 'summary', 'startDate', 'endDate', 'type'));
    }

    /**
     * Export analytics data
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        $startDate = $request->get('start_date', Carbon::now()->subDays(30));
        $endDate = $request->get('end_date', Carbon::now());

        $analytics = DailyAnalytics::whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get();

        // Implementation for CSV/Excel export would go here
        // For now, return JSON
        return response()->json($analytics);
    }
}