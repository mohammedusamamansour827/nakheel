<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\User;
use App\Models\PropertyView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_properties'  => Property::count(),
            'active_properties' => Property::where('is_active', true)->count(),
            'for_sale'          => Property::where('purpose', 'sale')->count(),
            'for_rent'          => Property::where('purpose', 'rent')->count(),
            'total_users'       => User::count(),
            'total_views'       => PropertyView::count(),
            'featured'          => Property::where('is_featured', true)->count(),
        ];

        $recentProperties = Property::with('user')
            ->latest()
            ->limit(8)
            ->get();

        $typeDistribution = Property::select('type', DB::raw('COUNT(*) as count'))
            ->where('is_active', true)
            ->groupBy('type')
            ->get();

        $monthlyData = Property::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('created_at', now()->year)
            ->groupBy('year', 'month')
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentProperties', 'typeDistribution', 'monthlyData'));
    }

    public function monthlyStats()
    {
        $data = Property::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('count', 'month');

        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = $data[$i] ?? 0;
        }

        return response()->json(['data' => $months]);
    }
}
