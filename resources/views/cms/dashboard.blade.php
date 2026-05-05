@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

{{-- Page header --}}
<div style="margin-bottom:32px;">
    <p style="font-size:12px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;color:var(--teal);margin-bottom:6px;">Overview</p>
    <h1 style="font-size:22px;font-weight:800;color:var(--navy);margin-bottom:0;line-height:1.2;">
        {{ Auth::user()->name ?? 'Admin' }}'s Dashboard
    </h1>
    <p style="font-size:13px;color:var(--text-muted);margin-top:5px;">
        Live content summary for all CMS sections.
    </p>
</div>

{{-- Stat Cards --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px;">

    <a href="{{ route('admin.home-page') }}" class="dash-stat">
        <div class="dash-stat__icon">
            {{-- image / banners --}}
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
        </div>
        <div class="dash-stat__body">
            <div class="dash-stat__val">{{ $bannerCount }}</div>
            <div class="dash-stat__label">Banners</div>
        </div>
        <span class="dash-stat__arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></span>
    </a>

    <a href="{{ route('admin.home-page') }}" class="dash-stat">
        <div class="dash-stat__icon">
            {{-- layout / choice cards --}}
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
        </div>
        <div class="dash-stat__body">
            <div class="dash-stat__val">{{ $cardCount }}</div>
            <div class="dash-stat__label">Choice Cards</div>
        </div>
        <span class="dash-stat__arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></span>
    </a>

    <a href="{{ route('admin.home-page') }}" class="dash-stat">
        <div class="dash-stat__icon">
            {{-- message-square / testimonials --}}
            <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <div class="dash-stat__body">
            <div class="dash-stat__val">{{ $testimonialCount }}</div>
            <div class="dash-stat__label">Testimonials</div>
        </div>
        <span class="dash-stat__arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></span>
    </a>

    <a href="{{ route('admin.modules') }}" class="dash-stat">
        <div class="dash-stat__icon">
            {{-- package / modules --}}
            <svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
        </div>
        <div class="dash-stat__body">
            <div class="dash-stat__val">{{ $moduleCount }}</div>
            <div class="dash-stat__label">Modules</div>
        </div>
        <span class="dash-stat__arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></span>
    </a>

</div>

{{-- Two-column body --}}
<div class="row g-4">

    {{-- Recent Content --}}
    <div class="col-lg-7">
        <div class="admin-card" style="padding:28px;height:100%;">

            <div style="display:flex;align-items:baseline;justify-content:space-between;margin-bottom:22px;">
                <div>
                    <h2 style="font-size:15px;font-weight:700;color:var(--navy);margin-bottom:3px;">Recent Content</h2>
                    <p style="font-size:12px;color:var(--text-muted);">Latest additions across all sections</p>
                </div>
            </div>

            @if ($recentContent->isEmpty())
                <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;padding:48px 24px;gap:12px;text-align:center;">
                    <div style="width:48px;height:48px;border-radius:12px;background:var(--teal-light);display:grid;place-items:center;">
                        <svg viewBox="0 0 24 24" width="22" height="22" stroke="var(--teal)" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:700;color:var(--navy);margin-bottom:4px;">No content yet</div>
                        <div style="font-size:12.5px;color:var(--text-muted);">Start by adding banners or testimonials.</div>
                    </div>
                </div>
            @else
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th style="width:120px;">Type</th>
                                <th>Title</th>
                                <th style="width:130px;">Added</th>
                                <th style="width:80px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentContent as $item)
                                @php
                                    $dots = [
                                        'teal'   => 'var(--teal)',
                                        'navy'   => 'var(--navy-mid)',
                                        'green'  => '#16a34a',
                                        'purple' => 'var(--teal-dark)',
                                    ];
                                    $dot = $dots[$item['color']] ?? 'var(--teal)';
                                @endphp
                                <tr>
                                    <td>
                                        <span style="display:inline-flex;align-items:center;font-size:12.5px;font-weight:600;color:var(--text-body);">
                                            <span class="type-dot" style="background:{{ $dot }};"></span>
                                            {{ $item['type'] }}
                                        </span>
                                    </td>
                                    <td style="font-weight:600;color:var(--navy);max-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                        {{ $item['title'] }}
                                    </td>
                                    <td style="font-size:12px;color:var(--text-muted);white-space:nowrap;">
                                        {{ $item['date']->diffForHumans() }}
                                    </td>
                                    <td>
                                        <a href="{{ $item['url'] }}"
                                           style="font-size:12px;font-weight:700;color:var(--teal);text-decoration:none;white-space:nowrap;display:inline-flex;align-items:center;gap:3px;">
                                            Manage
                                            <svg viewBox="0 0 24 24" width="12" height="12" stroke="currentColor" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>

    {{-- Site Sections --}}
    <div class="col-lg-5">
        <div class="admin-card" style="padding:28px;height:100%;">

            <div style="margin-bottom:22px;">
                <h2 style="font-size:15px;font-weight:700;color:var(--navy);margin-bottom:3px;">Site Sections</h2>
                <p style="font-size:12px;color:var(--text-muted);">Jump to any section to manage content</p>
            </div>

            <div style="display:flex;flex-direction:column;gap:8px;">

                <a href="{{ route('admin.home-page') }}" class="dash-section">
                    <div class="dash-section__icon">
                        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="dash-section__title">Home Page</div>
                        <div class="dash-section__meta">
                            {{ $bannerCount }} banner{{ $bannerCount != 1 ? 's' : '' }}
                            &middot; {{ $cardCount }} card{{ $cardCount != 1 ? 's' : '' }}
                            &middot; {{ $testimonialCount }} testimonial{{ $testimonialCount != 1 ? 's' : '' }}
                        </div>
                    </div>
                    <span class="dash-section__arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></span>
                </a>

                <a href="{{ route('admin.modules') }}" class="dash-section">
                    <div class="dash-section__icon">
                        <svg viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="dash-section__title">Modules</div>
                        <div class="dash-section__meta">
                            {{ $moduleCount }} module{{ $moduleCount != 1 ? 's' : '' }} configured
                        </div>
                    </div>
                    <span class="dash-section__arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></span>
                </a>

                <a href="{{ route('admin.story-page') }}" class="dash-section">
                    <div class="dash-section__icon">
                        <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="dash-section__title">Story Page</div>
                        <div class="dash-section__meta">Brand story &amp; about content</div>
                    </div>
                    <span class="dash-section__arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></span>
                </a>

                <a href="{{ route('admin.settings') }}" class="dash-section">
                    <div class="dash-section__icon">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9"/></svg>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="dash-section__title">General Settings</div>
                        <div class="dash-section__meta">Site-wide configuration</div>
                    </div>
                    <span class="dash-section__arrow"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></span>
                </a>

            </div>
        </div>
    </div>

</div>

@endsection
