@extends('layouts.admin')

@section('title', 'User Management')
@section('header', 'User Management')

@section('content')
    <div class="admin-card">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <div style="font-weight: 600;">All Users</div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">
                <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Add New User
            </a>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Properties Managed</th>
                    <th>Joined</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div
                                    style="width: 32px; height: 32px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 12px;">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <div style="font-weight: 500;">{{ $user->name }}</div>
                                    <div style="font-size: 12px; color: var(--gray);">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span
                                style="font-size: 12px; font-weight: 600; background: #e3f2fd; color: #0d6efd; padding: 4px 8px; border-radius: 4px;">{{ $user->role->name ?? 'User' }}</span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $user->status === 'active' ? 'success' : 'danger' }}">
                                {{ $user->status }}
                            </span>
                        </td>
                        <td>
                            {{ $user->managedProperties()->count() }}
                        </td>
                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 5px;">
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-action">
                                    <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
                                </a>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                    onsubmit="return confirm('Delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action" style="color: #dc3545; background: #fff5f5;">
                                        <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="padding: 20px;">
            {{ $users->links() }}
        </div>
    </div>
@endsection
