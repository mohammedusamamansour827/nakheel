<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    private const MAX_COMPARE = 3;
    private const SESSION_KEY = 'compare_ids';

    public function index()
    {
        $ids = session(self::SESSION_KEY, []);
        $properties = Property::with('primaryImage')
            ->whereIn('id', $ids)
            ->get();

        return view('pages.compare', compact('properties'));
    }

    public function add(Property $property)
    {
        $ids = session(self::SESSION_KEY, []);

        if (count($ids) >= self::MAX_COMPARE) {
            return back()->with('error', 'يمكنك مقارنة 3 وحدات كحد أقصى');
        }

        if (!in_array($property->id, $ids)) {
            $ids[] = $property->id;
            session([self::SESSION_KEY => $ids]);
        }

        if (request()->wantsJson()) {
            return response()->json(['count' => count($ids)]);
        }

        return back()->with('success', 'تمت إضافة الوحدة للمقارنة');
    }

    public function remove(Property $property)
    {
        $ids = session(self::SESSION_KEY, []);
        $ids = array_values(array_diff($ids, [$property->id]));
        session([self::SESSION_KEY => $ids]);

        return back()->with('success', 'تم إزالة الوحدة من المقارنة');
    }

    public function clear()
    {
        session()->forget(self::SESSION_KEY);
        return redirect()->route('compare.index');
    }
}
