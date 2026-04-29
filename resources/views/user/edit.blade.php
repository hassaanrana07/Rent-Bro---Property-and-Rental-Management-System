@extends('layouts.app')

@section('title', 'Edit Profile - Rent Pro')

@section('content')
    <div style="background: #f8f9fa; min-height: 100vh; padding: 120px 20px 60px;">
        <div class="container" style="max-width: 600px; margin: 0 auto;">

            <div style="margin-bottom: 20px;">
                <a href="{{ route('profile') }}"
                    style="color: var(--gray); text-decoration: none; display: flex; align-items: center; gap: 5px;">
                    &larr; Back to Profile
                </a>
            </div>

            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 30px;">
                <h1 style="margin: 0 0 20px; font-size: 24px;">Edit Profile</h1>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                        @error('name') <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                            placeholder="+1 (555) 000-0000"
                            style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                        @error('phone') <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email is read-only for security, usually requires separate process to change -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email Address</label>
                        <input type="email" value="{{ $user->email }}" disabled
                            style="width: 100%; padding: 12px; border: 1px solid #eee; background: #f9f9f9; border-radius: 8px; color: #666;">
                        <small style="color: #999;">Email cannot be changed directly.</small>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">Save Changes</button>
                </form>
            </div>

        </div>
    </div>
@endsection
