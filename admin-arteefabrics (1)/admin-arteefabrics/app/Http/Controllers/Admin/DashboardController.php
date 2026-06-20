<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Cards - with error handling for missing tables
            $newOrders = 0;
            $totalOrders = 0;
            $totalProducts = 0;
            $salesData = collect();

            // Try to get orders data if table exists
            try {
                $newOrders = \App\Models\Order::whereDate('created_at', today())->count();
                $totalOrders = \App\Models\Order::count();
                
                // Sales chart data (last 7 months)
                $salesData = \App\Models\Order::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(final_amount) as total")
                    ->groupBy('month')
                    ->orderBy('month')
                    ->take(7)
                    ->get();
            } catch (\Exception $e) {
                // Orders table doesn't exist, use default values
                $newOrders = 0;
                $totalOrders = 0;
                $salesData = collect();
            }

            // Try to get products data if table exists
            try {
                $totalProducts = \App\Models\Product::count();
            } catch (\Exception $e) {
                $totalProducts = 0;
            }

            // Users should work since we created the table
            $userRegistrations = \App\Models\User::whereDate('created_at', today())->count();
            $totalUsers = \App\Models\User::count();

            $chartLabels = $salesData->pluck('month')->toArray();
            $chartValues = $salesData->pluck('total')->toArray();

            return view('admin.dashboard', compact(
                'newOrders', 'totalOrders', 'userRegistrations', 'totalUsers', 'totalProducts',
                'chartLabels', 'chartValues'
            ));
        } catch (\Exception $e) {
            // If anything fails, show a basic dashboard with minimal data
            return view('admin.dashboard', [
                'newOrders' => 0,
                'totalOrders' => 0, 
                'userRegistrations' => 0,
                'totalUsers' => 1, // At least the admin user exists
                'totalProducts' => 0,
                'chartLabels' => [],
                'chartValues' => []
            ]);
        }
    }
} 