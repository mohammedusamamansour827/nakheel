@extends('layouts.admin')
@section('title', 'إدارة المستخدمين')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="admin-page-title mb-0">إدارة <em>المستخدمين</em></h1>
</div>

<div class="admin-card mb-4">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="nk-input flex-grow-1"
               placeholder="ابحث بالاسم أو البريد..." value="{{ request('search') }}">
        <button type="submit" class="nk-btn-gold">بحث</button>
    </form>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الهاتف</th>
                    <th>العقارات</th>
                    <th>المفضلة</th>
                    <th>الصلاحية</th>
                    <th>الحالة</th>
                    <th>تاريخ التسجيل</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="text-muted">{{ $user->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="nk-avatar sm">{{ mb_substr($user->name, 0, 1) }}</div>
                            {{ $user->name }}
                        </div>
                    </td>
                    <td class="text-muted small">{{ $user->email }}</td>
                    <td class="text-muted small">{{ $user->phone ?? '—' }}</td>
                    <td>{{ $user->properties_count }}</td>
                    <td>{{ $user->favorites_count }}</td>
                    <td>
                        @if($user->is_admin)
                            <span class="admin-status admin-status-available">مدير</span>
                        @else
                            <span class="admin-status" style="background:rgba(255,255,255,0.05);color:#A89E88">مستخدم</span>
                        @endif
                    </td>
                    <td>
                        <span class="admin-status {{ $user->is_active ? 'admin-status-available' : 'admin-status-sold' }}">
                            {{ $user->is_active ? 'نشط' : 'موقوف' }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ $user->created_at->format('Y/m/d') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.users.edit', $user) }}" class="admin-action-btn">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @unless($user->is($user) || $user->is_admin)
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                  onsubmit="return confirm('هل أنت متأكد؟')">
                                @csrf @method('DELETE')
                                <button class="admin-action-btn danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endunless
                            <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST">
                                @csrf
                                <button class="admin-action-btn" title="{{ $user->is_admin ? 'إزالة صلاحية الإدارة' : 'منح صلاحية الإدارة' }}">
                                    <i class="bi bi-shield{{ $user->is_admin ? '-fill' : '' }}"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center text-muted py-5">لا توجد مستخدمون</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $users->links('components.pagination') }}</div>
</div>
@endsection
