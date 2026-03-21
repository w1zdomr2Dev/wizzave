@extends('layouts.app')

@section('content')

<div style="margin-bottom:28px">
    <h1 style="font-size:18px;font-weight:600;color:#f1f5f9">My Profile</h1>
    <p style="font-size:13px;color:#475569;margin-top:3px">Manage your personal information</p>
</div>

@if($errors->any())
    <div style="margin-bottom:20px;padding:12px 16px;background:#1a0404;border:1px solid #991b1b;border-radius:8px">
        <ul style="margin:0;padding-left:16px">
            @foreach($errors->all() as $error)
                <li style="font-size:13px;color:#f87171">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card" style="max-width:560px">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        {{-- Avatar row --}}
        <div style="display:flex;align-items:center;gap:20px;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid #1e293b">
            <div style="width:72px;height:72px;border-radius:50%;background:#1d4ed8;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:700;color:#fff;flex-shrink:0;overflow:hidden">
                @if($user->avatar)
                    <img id="avatarPreview" src="{{ Storage::url($user->avatar) }}"
                         style="width:72px;height:72px;object-fit:cover" alt="Avatar">
                @else
                    <span id="avatarInitials">{{ $user->initials }}</span>
                @endif
            </div>
            <div>
                <div style="font-size:16px;font-weight:600;color:#f1f5f9">{{ $user->full_name }}</div>
                <div style="font-size:12px;color:#475569;margin-top:3px">{{ $user->email }}</div>
                <label style="margin-top:10px;display:inline-block;background:#161d2d;border:1px solid #1e293b;color:#94a3b8;padding:6px 14px;border-radius:8px;font-size:12px;cursor:pointer">
                    Change Photo
                    <input type="file" name="avatar" accept="image/*" style="display:none"
                           onchange="previewAvatar(this)">
                </label>
            </div>
        </div>

        {{-- First name + Last name --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
            <div>
                <label class="form-label">First Name</label>
                <input class="form-input" type="text" name="first_name"
                       value="{{ old('first_name', $user->first_name) }}" required>
            </div>
            <div>
                <label class="form-label">Last Name</label>
                <input class="form-input" type="text" name="last_name"
                       value="{{ old('last_name', $user->last_name) }}" required>
            </div>
        </div>

        {{-- Bio --}}
        <div style="margin-bottom:16px">
            <label class="form-label">Bio</label>
            <textarea class="form-input" name="bio" rows="3"
                      placeholder="Tell us about yourself..."
                      style="resize:vertical;min-height:80px">{{ old('bio', $user->bio) }}</textarea>
        </div>

        {{-- Phone --}}
        <div style="margin-bottom:24px">
            <label class="form-label">Phone Number</label>
            <input class="form-input" type="text" name="phone"
                   placeholder="+63 9XX XXX XXXX"
                   value="{{ old('phone', $user->phone) }}">
        </div>

        <button type="submit" class="btn-primary">
            Save Changes
        </button>

    </form>
</div>

@endsection

@push('scripts')
<script>
    function previewAvatar(input) {
        if (!input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            const container = input.closest('form').querySelector('[style*="border-radius:50%"]');
            container.innerHTML = `<img src="${e.target.result}" style="width:72px;height:72px;object-fit:cover;border-radius:50%">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
</script>
@endpush