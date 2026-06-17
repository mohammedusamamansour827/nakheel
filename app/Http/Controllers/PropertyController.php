<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyView;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['primaryImage', 'images'])
            ->active()
            ->filter($request->only(['purpose', 'type', 'bedrooms', 'min_price', 'max_price', 'min_area', 'max_area', 'finishing', 'furnished']))
            ->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc');

        $properties = $query->paginate(12)->withQueryString();

        return view('properties.index', [
            'properties' => $properties,
            'filters'    => $request->all(),
        ]);
    }

    public function show(string $slug)
{
    $property = Property::where('slug', $slug)->firstOrFail();

    abort_if(!$property->is_active, 404);

    $property->load(['images', 'user']);
    $property->incrementViews();

    PropertyView::create([
        'property_id' => $property->id,
        'user_id'     => auth()->id(),
        'ip_address'  => request()->ip(),
    ]);

    $similar = Property::with('primaryImage')
        ->active()
        ->where('id', '!=', $property->id)
        ->where('type', $property->type)
        ->where('purpose', $property->purpose)
        ->limit(3)
        ->get();

    $isFavorited = auth()->check() && $property->isFavoritedBy(auth()->user());

    return view('properties.show', compact('property', 'similar', 'isFavorited'));
}

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function ajaxSearch(Request $request)
    {
        $properties = Property::with('primaryImage')
            ->active()
            ->filter($request->only(['purpose', 'type', 'bedrooms', 'min_price', 'max_price', 'finishing', 'furnished']))
            ->orderBy('is_featured', 'desc')
            ->paginate(9);

        return response()->json([
            'properties' => $properties->items(),
            'total'      => $properties->total(),
            'has_more'   => $properties->hasMorePages(),
        ]);
    }

    public function count()
    {
        return response()->json(['count' => Property::active()->count()]);
    }
}
