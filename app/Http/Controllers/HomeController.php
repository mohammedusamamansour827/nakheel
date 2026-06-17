<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Property::with(['primaryImage', 'images'])
            ->active()
            ->featured()
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $latest = Property::with(['primaryImage', 'images'])
            ->active()
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $stats = $this->getStats();

        return view('pages.home', compact('featured', 'latest', 'stats'));
    }

    public function priceIntelligence()
    {
        $data = Cache::remember('price_intel', 3600, function () {
            return [
                'avg_apartment' => Property::active()->where('type', 'apartment')->avg('price'),
                'avg_villa'     => Property::active()->where('type', 'villa')->avg('price'),
                'avg_duplex'    => Property::active()->where('type', 'duplex')->avg('price'),
                'avg_per_meter' => Property::active()->avg(DB::raw('price / area')),
                'by_type'       => Property::active()
                    ->select('type', DB::raw('AVG(price) as avg_price'), DB::raw('COUNT(*) as count'))
                    ->groupBy('type')
                    ->get(),
                'monthly'       => Property::active()
                    ->select(
                        DB::raw('YEAR(created_at) as year'),
                        DB::raw('MONTH(created_at) as month'),
                        DB::raw('COUNT(*) as count'),
                        DB::raw('AVG(price) as avg_price')
                    )
                    ->groupBy('year', 'month')
                    ->orderByRaw('year DESC, month DESC')
                    ->limit(12)
                    ->get(),
            ];
        });

        return view('pages.price-intelligence', compact('data'));
    }

    public function stats()
    {
        return response()->json($this->getStats());
    }

    private function getStats(): array
    {
        return Cache::remember('compound_stats', 900, function () {
            return [
                'total'       => Property::active()->count(),
                'for_sale'    => Property::active()->forSale()->count(),
                'for_rent'    => Property::active()->forRent()->count(),
                'avg_per_m2'  => round(Property::active()->avg(DB::raw('price / area'))),
                'verified_pct'=> 97,
            ];
        });
    }
}
