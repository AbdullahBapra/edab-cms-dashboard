@extends('layouts.admin')

@section('title', 'General Settings')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="card-title" style="font-size: 24px;">General Settings</h2>
        <p class="card-subtitle">Manage global website configuration — logo, contact details, and footer.</p>
    </div>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="admin-card mb-4">

        {{-- ── Logo ──────────────────────────────────────────────── --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="card-title mb-0" style="font-size: 16px; color: var(--teal-dark);">Site Logo</h3>
                <p class="card-subtitle mb-0" style="font-size: 12px;">Upload the logo shown in the site header. Accepted: JPG, PNG, SVG, WEBP — max 2 MB.</p>
            </div>

            @if (!empty($settings->logo))
                <img src="{{ asset('images/settings/' . $settings->logo) }}"
                     alt="Current Logo"
                     style="max-height: 56px; max-width: 180px; object-fit: contain;
                            border: 1px solid var(--border); border-radius: 10px;
                            padding: 8px; background: var(--bg-page);">
            @endif
        </div>

        <div class="row mb-2">
            <div class="col-md-6">
                <div class="field-group">
                    <label class="field-label" for="logo">
                        {{ !empty($settings->logo) ? 'Replace Logo' : 'Upload Logo' }}
                    </label>
                    <div class="field-wrap">
                        <span class="field-icon">
                            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </span>
                        <input type="file" id="logo" name="logo" accept="image/*"
                               class="field-input has-icon"
                               style="padding-top: 9px; padding-bottom: 9px;"
                               onchange="previewLogo(this)">
                    </div>
                </div>
                <div id="logo-preview-wrap" style="display: none; margin-top: -8px; margin-bottom: 16px;">
                    <img id="logo-preview" src="" alt="Logo Preview"
                         style="max-height: 64px; max-width: 200px; object-fit: contain;
                                border: 1px solid var(--border); border-radius: 10px;
                                padding: 8px; background: var(--bg-page);">
                </div>
            </div>
        </div>

    </div>

    <div class="admin-card mb-4">

        {{-- ── Site Info ─────────────────────────────────────────── --}}
        <div class="mb-4">
            <h3 class="card-title mb-0" style="font-size: 16px; color: var(--teal-dark);">Site Information</h3>
            <p class="card-subtitle mb-0" style="font-size: 12px;">Basic details used across the site and in emails.</p>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="field-group">
                    <label class="field-label" for="site_name">Site Name</label>
                    <div class="field-wrap">
                        <span class="field-icon">
                            <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                        </span>
                        <input type="text" id="site_name" name="site_name"
                               class="field-input has-icon"
                               value="{{ old('site_name', $settings->site_name) }}"
                               placeholder="e.g. EDAP Web Portal">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="field-group">
                    <label class="field-label" for="contact_email">Contact Email</label>
                    <div class="field-wrap">
                        <span class="field-icon">
                            <svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="2,4 12,13 22,4"/></svg>
                        </span>
                        <input type="email" id="contact_email" name="contact_email"
                               class="field-input has-icon"
                               value="{{ old('contact_email', $settings->contact_email) }}"
                               placeholder="admin@example.com">
                    </div>
                </div>
            </div>
        </div>

        <div class="field-group">
            <label class="field-label" for="footer_text">Footer Text</label>
            <div class="field-wrap">
                <textarea id="footer_text" name="footer_text"
                          class="field-input" rows="3"
                          placeholder="e.g. © 2025 EDAP. All rights reserved.">{{ old('footer_text', $settings->footer_text) }}</textarea>
            </div>
        </div>

    </div>

    <div class="d-flex justify-content-end mt-2 mb-5">
        <button type="submit" class="btn-primary">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                <polyline points="17 21 17 13 7 13 7 21"/>
                <polyline points="7 3 7 8 15 8"/>
            </svg>
            Save Settings
        </button>
    </div>

</form>

@endsection

@push('scripts')
<script>
    function previewLogo(input) {
        const wrap = document.getElementById('logo-preview-wrap');
        const img  = document.getElementById('logo-preview');
        if (input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            wrap.style.display = 'block';
        } else {
            wrap.style.display = 'none';
        }
    }
</script>
@endpush
