<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Alert;
use App\Mail\PropertyAlertMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AdminPropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['user', 'primaryImage'])
            ->when($request->search, fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->purpose, fn($q) => $q->where('purpose', $request->purpose))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest();

        $properties = $query->paginate(15)->withQueryString();

        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateProperty($request);
        $data['user_id'] = auth()->id();

        $property = Property::create($data);

        $this->handleImages($request, $property);
        $this->notifyAlerts($property);

        return redirect()->route('admin.properties.index')
            ->with('success', 'تم إضافة العقار بنجاح');
    }

    public function edit(Property $property)
    {
        $property->load('images');
        return view('admin.properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $data = $this->validateProperty($request, $property);
        $property->update($data);

        $this->handleImages($request, $property);

        return redirect()->route('admin.properties.index')
            ->with('success', 'تم تحديث العقار بنجاح');
    }

    public function destroy(Property $property)
    {
        // Delete images from storage
        foreach ($property->images as $img) {
            Storage::disk('public')->delete($img->path);
        }
        $property->delete();

        return back()->with('success', 'تم حذف العقار');
    }

    public function toggleFeatured(Property $property)
    {
        $property->update(['is_featured' => !$property->is_featured]);
        return back()->with('success', 'تم تحديث حالة العرض المميّز');
    }

    public function destroyImage(Property $property, PropertyImage $image)
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();
        return back()->with('success', 'تم حذف الصورة');
    }

    private function validateProperty(Request $request, ?Property $property = null): array
    {
        return $request->validate([
            'title'            => 'required|string|max:255',
            'title_en'         => 'nullable|string|max:255',
            'description'      => 'required|string',
            'description_en'   => 'nullable|string',
            'type'             => 'required|in:apartment,villa,duplex,penthouse,studio,townhouse',
            'purpose'          => 'required|in:sale,rent',
            'status'           => 'required|in:available,sold,rented,reserved',
            'price'            => 'required|numeric|min:0',
            'price_type'       => 'required|in:total,monthly,yearly',
            'area'             => 'required|numeric|min:0',
            'bedrooms'         => 'required|integer|min:0',
            'bathrooms'        => 'required|integer|min:0',
            'floor'            => 'nullable|integer',
            'total_floors'     => 'nullable|integer',
            'finishing'        => 'required|in:super_lux,lux,semi_finished,core_shell',
            'furnished'        => 'required|in:furnished,semi_furnished,unfurnished',
            'age_years'        => 'required|integer|min:0',
            'has_garden'       => 'boolean',
            'has_roof'         => 'boolean',
            'has_elevator'     => 'boolean',
            'has_parking'      => 'boolean',
            'has_security'     => 'boolean',
            'has_club_access'  => 'boolean',
            'has_pool'         => 'boolean',
            'has_gym'          => 'boolean',
            'has_balcony'      => 'boolean',
            'has_storage'      => 'boolean',
            'contact_name'     => 'nullable|string|max:100',
            'contact_phone'    => 'nullable|string|max:20',
            'contact_whatsapp' => 'nullable|string|max:20',
            'is_featured'      => 'boolean',
            'is_active'        => 'boolean',
            'is_verified'      => 'boolean',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
        ]);
    }

    private function handleImages(Request $request, Property $property): void
    {
        if (!$request->hasFile('images')) return;

        $isPrimarySet = $property->primaryImage()->exists();

        foreach ($request->file('images') as $index => $file) {
            $path = $file->store("properties/{$property->id}", 'public');
            $image = PropertyImage::create([
                'property_id' => $property->id,
                'path'        => $path,
                'is_primary'  => !$isPrimarySet && $index === 0,
                'sort_order'  => $property->images()->count() + $index,
            ]);
            if (!$isPrimarySet && $index === 0) {
                $isPrimarySet = true;
            }
        }
    }

    private function notifyAlerts(Property $property): void
{
    $alerts = Alert::with('user')
        ->where('is_active', true)
        ->get()
        ->filter(fn($alert) => $alert->matches($property));

    foreach ($alerts as $alert) {
        try {
            Mail::to($alert->user->email)
                ->send(new PropertyAlertMail($property, $alert->user));

            $alert->update(['last_notified_at' => now()]);

            \Log::info("Alert email sent to: " . $alert->user->email);
        } catch (\Exception $e) {
            \Log::error("Alert email failed for " . $alert->user->email . ": " . $e->getMessage());
        }
    }
}
}
