<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = auth()->user()->alerts()->latest()->get();
        return view('pages.alerts', compact('alerts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'         => 'required|in:apartment,villa,duplex,penthouse,studio,townhouse,any',
            'purpose'      => 'required|in:sale,rent,any',
            'min_price'    => 'nullable|numeric|min:0',
            'max_price'    => 'nullable|numeric|min:0',
            'min_bedrooms' => 'nullable|integer|min:0',
            'finishing'    => 'nullable|in:super_lux,lux,semi_finished,core_shell,any',
        ]);

        auth()->user()->alerts()->create($validated);

        return back()->with('success', 'تم إنشاء التنبيه بنجاح. سنُخطرك فور توفّر وحدة مناسبة.');
    }

    public function destroy(Alert $alert)
    {
        $this->authorize('delete', $alert);
        $alert->delete();
        return back()->with('success', 'تم حذف التنبيه');
    }
}
