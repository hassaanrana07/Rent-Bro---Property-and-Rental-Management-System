@extends('layouts.admin')

@section('title', 'Team Management')
@section('header', 'Team & Staff Management')

@section('content')
    <div class="admin-card">
        <div style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <div style="font-weight: 700; font-size: 17px; color: var(--text-primary);">All Team Members</div>
                <div style="font-size: 12.5px; color: var(--text-muted); margin-top: 3px;">Property managers, agents, and staff accounts</div>
            </div>
            <a href="{{ route('admin.team.create') }}" class="btn btn-primary" style="padding: 9px 18px; font-size: 13.5px; display: inline-flex; align-items: center; gap: 8px;">
                <i data-lucide="user-plus" style="width: 16px; height: 16px;"></i>
                <span>Add Team Member</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Team Member</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Properties Assigned</th>
                        <th>Joined Date</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($team as $member)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 36px; height: 36px; background: rgba(244,196,48,0.15); border: 1px solid rgba(244,196,48,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; color: var(--primary);">
                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: var(--text-primary);">{{ $member->name }}</div>
                                        <div style="font-size: 12px; color: var(--text-muted);">{{ $member->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-info" style="font-size: 11.5px; text-transform: capitalize;">
                                    {{ $member->role->name ?? 'Staff' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $member->status === 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($member->status) }}
                                </span>
                            </td>
                            <td>
                                <span style="font-weight: 600; color: var(--text-primary);">{{ $member->managedProperties()->count() }}</span>
                                <span style="font-size: 12px; color: var(--text-muted);">Estates</span>
                            </td>
                            <td>
                                <div style="font-size: 13px; color: var(--text-primary);">{{ $member->created_at->format('M d, Y') }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $member->created_at->diffForHumans() }}</div>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    <a href="{{ route('admin.team.edit', $member->id) }}" class="btn-action" title="Edit Team Member">
                                        <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
                                    </a>
                                    <form action="{{ route('admin.team.destroy', $member->id) }}" method="POST"
                                        onsubmit="return confirm('Permanently remove this team member?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action" style="color: #ef4444; background: rgba(239,68,68,0.1);" title="Delete Team Member">
                                            <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 50px; color: var(--text-muted);">
                                No team members found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($team->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border); display: flex; justify-content: center;">
                {{ $team->links('vendor.pagination.custom') }}
            </div>
        @endif
    </div>
@endsection
