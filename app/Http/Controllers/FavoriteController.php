<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = auth()->user()->favoriteProperties()
            ->with('primaryImage')
            ->paginate(12);

        return view('pages.favorites', compact('favorites'));
    }

    public function toggle(Property $property)
    {
        $existing = Favorite::where('user_id', auth()->id())
            ->where('property_id', $property->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
        } else {
            Favorite::create([
                'user_id'     => auth()->id(),
                'property_id' => $property->id,
            ]);
            $status = 'added';
        }

        if (request()->wantsJson()) {
            return response()->json(['status' => $status]);
        }

        return back()->with('success', $status === 'added' ? 'تم الحفظ في المفضلة' : 'تم الحذف من المفضلة');
    }
}
