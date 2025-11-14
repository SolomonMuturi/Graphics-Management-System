<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Income;
use App\Models\Orders;
use App\Models\Customer;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $title = "Dashboard";

        // Total income from the last 30 days (manual entries)
        $total_income = DB::table('incomes')
            ->whereNull('deleted_at')
            ->whereDate('created_at', '>', Carbon::now()->subDays(30))
            ->sum("amount");

        // Total expense from the last 30 days
        $total_expense = DB::table('expenses')
            ->whereDate('created_at', '>', Carbon::now()->subDays(30))
            ->sum('price');

        // Total order payments in the last 30 days (actual revenue)
        $totalAmountPaid = Orders::whereDate('created_at', '>', Carbon::now()->subDays(30))
            ->sum('amount_paid');

        // Correct profit: revenue - expense
        $profit = $totalAmountPaid - $total_expense;

        // Pie chart for dashboard
       $pieChart = app()->chartjs
    ->name('pieChart')
    ->type('pie')
    ->size(['width' => 400, 'height' => 200])
    ->labels(['Revenue', 'Expenses', 'Profit'])
    ->datasets([[
        'backgroundColor' => ['#36A2EB', '#FF6384', '#4CAF50'],
        'hoverBackgroundColor' => ['#36A2EB', '#FF6384', '#4CAF50'],
        'data' => [
            $totalAmountPaid,  // Revenue
            $total_expense,    // Expenses
            $profit            // Profit = Revenue - Expenses
        ]
    ]])
    ->options([]);


        return view('dashboard', compact(
            'title',
            'total_income',
            'total_expense',
            'totalAmountPaid',
            'profit',
            'pieChart'
        ));
    }
}
