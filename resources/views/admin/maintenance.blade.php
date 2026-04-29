@extends('layouts.admin')

@section('title', 'Maintenance')
@section('header', 'Maintenance Requests')

@section('content')
    <div class="admin-card">
        <div
            style="padding: 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0;">All Requests</h3>
            <a href="#" class="btn btn-primary" style="padding: 10px 20px;">
                <i data-lucide="plus" style="width: 18px;"></i> New Request
            </a>
        </div>
        <div style="padding: 60px; text-align: center;">
            <i data-lucide="wrench" style="width: 80px; height: 80px; color: var(--gray); margin-bottom: 20px;"></i>
            <h3 style="color: var(--gray); margin-bottom: 10px;">Maintenance Management Coming Soon</h3>
            <p style="color: var(--gray);">This module will allow you to track and manage maintenance requests with priority
                levels and status updates.</p>
        </div>
    </div>
@endsection
