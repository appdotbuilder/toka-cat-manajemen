<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with summary statistics.
     */
    public function index()
    {
        // Get summary statistics
        $totalProducts = Product::active()->count();
        $totalRawMaterials = RawMaterial::active()->count();
        $totalCustomers = Customer::active()->count();
        $totalSuppliers = Supplier::active()->count();
        
        // Get low stock alerts
        $lowStockProducts = Product::active()->lowStock()->with('category')->limit(5)->get();
        $lowStockRawMaterials = RawMaterial::active()->lowStock()->with('unit')->limit(5)->get();
        
        // Get recent sales
        $recentSales = Sale::with(['customer', 'user'])
            ->latest()
            ->limit(5)
            ->get();
        
        // Get sales summary for today
        $todaySales = Sale::whereDate('sale_date', today())
            ->completed()
            ->sum('total_amount');
        
        // Get sales summary for this month
        $monthlySales = Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->completed()
            ->sum('total_amount');
        
        return Inertia::render('dashboard', [
            'stats' => [
                'totalProducts' => $totalProducts,
                'totalRawMaterials' => $totalRawMaterials,
                'totalCustomers' => $totalCustomers,
                'totalSuppliers' => $totalSuppliers,
                'todaySales' => $todaySales,
                'monthlySales' => $monthlySales,
            ],
            'lowStockProducts' => $lowStockProducts,
            'lowStockRawMaterials' => $lowStockRawMaterials,
            'recentSales' => $recentSales,
        ]);
    }
}