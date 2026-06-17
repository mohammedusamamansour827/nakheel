<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::withCount(['properties', 'favorites'])
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['properties.primaryImage', 'favorites.property']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'phone'    => 'nullable|string|max:20',
            'is_active'=> 'boolean',
        ]);

        $user->update($validated);
        return redirect()->route('admin.users.index')->with('success', 'تم تحديث المستخدم');
    }

    public function destroy(User $user)
    {
        abort_if($user->is_admin, 403, 'لا يمكن حذف مدير');
        $user->delete();
        return back()->with('success', 'تم حذف المستخدم');
    }

    public function toggleAdmin(User $user)
    {
        $user->update(['is_admin' => !$user->is_admin]);
        return back()->with('success', 'تم تحديث صلاحيات المستخدم');
    }
}
