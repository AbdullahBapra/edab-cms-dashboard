@extends('layouts.admin')

@section('title', 'Story Page Editor')

@section('content')

{{-- ═══════════════════════════════════════════════════════
     SECTION 1 — OUR STORY
═══════════════════════════════════════════════════════ --}}

<form action="{{ route('story-section.update') }}" method="POST">
    @csrf

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="card-title" style="font-size: 24px;">Our Story</h2>
            <p class="card-subtitle">Set the heading and two description paragraphs for the story section.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success mb-4" style="background:var(--teal-light);border:1px solid var(--teal);color:var(--teal-dark);padding:12px 16px;border-radius:10px;font-size:13.5px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-card mb-4">
        <div class="field-group">
            <label class="field-label">Section Heading</label>
            <div class="field-wrap">
                <input type="text" class="field-input" name="heading" value="{{ old('heading', $story->heading) }}" placeholder="e.g. Our Story">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="field-group">
                    <label class="field-label">Description — Paragraph 1</label>
                    <div class="field-wrap">
                        <textarea class="field-input" name="description_1" placeholder="First paragraph of the story..." style="height:140px;resize:none;">{{ old('description_1', $story->description_1) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="field-group">
                    <label class="field-label">Description — Paragraph 2</label>
                    <div class="field-wrap">
                        <textarea class="field-input" name="description_2" placeholder="Second paragraph of the story..." style="height:140px;resize:none;">{{ old('description_2', $story->description_2) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end mb-5">
        <button type="submit" class="btn-primary">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            Save Story Section
        </button>
    </div>
</form>

<hr class="my-5" style="border-color: rgba(0, 180, 200, 0.2); border-width: 2px;">

{{-- ═══════════════════════════════════════════════════════
     SECTION 2 — MISSION & VISION CARDS
═══════════════════════════════════════════════════════ --}}

<form action="{{ route('mv-cards.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="card-title" style="font-size: 24px;">Mission &amp; Vision Cards</h2>
            <p class="card-subtitle">Add dynamic cards for Mission, Vision, or Values — each with an icon, heading, and description.</p>
        </div>
        <button type="button" id="add-mv-card-btn" class="btn-outline-teal">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Card
        </button>
    </div>

    <div id="mv-cards-container"></div>

    <div class="d-flex justify-content-end mt-4 mb-5" id="save-mv-cards-wrap" style="display:none;">
        <button type="submit" class="btn-primary">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            Save Cards
        </button>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="card-title" style="font-size: 24px;">Saved Mission &amp; Vision Cards</h2>
        <p class="card-subtitle">Cards currently on the story page.</p>
    </div>
</div>

<div class="admin-table-wrap mb-5">
    <table class="admin-table">
        <thead>
            <tr>
                <th width="70">Icon</th>
                <th>Heading</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mvCards as $card)
                <tr>
                    <td>
                        @if ($card->icon)
                            <img src="{{ asset('images/mission_vision_cards/' . $card->icon) }}" alt="Icon" style="width:40px;height:40px;object-fit:contain;border-radius:4px;background:var(--teal-light);padding:4px;">
                        @else
                            <div style="width:40px;height:40px;border-radius:4px;background:var(--teal-light);display:flex;align-items:center;justify-content:center;color:var(--teal-dark);font-size:18px;">—</div>
                        @endif
                    </td>
                    <td style="font-weight:600;color:var(--navy);">{{ $card->heading }}</td>
                    <td class="text-muted text-truncate" style="max-width:250px;">{{ $card->description ?? 'N/A' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <button type="button" class="edit-action-btn edit-mv-card-btn"
                                data-id="{{ $card->id }}"
                                data-heading="{{ $card->heading }}"
                                data-description="{{ $card->description ?? '' }}"
                                data-icon="{{ $card->icon ?? '' }}">Edit</button>
                            <form action="{{ route('mv-cards.destroy', $card->id) }}" method="POST" data-confirm="Are you sure you want to delete this card?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:8px;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-4 text-muted">No cards saved yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<hr class="my-5" style="border-color: rgba(0, 180, 200, 0.2); border-width: 2px;">

{{-- ═══════════════════════════════════════════════════════
     SECTION 3 — CORE LEADERSHIP
═══════════════════════════════════════════════════════ --}}

<form action="{{ route('core-leaderships.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="card-title" style="font-size: 24px;">Core Leadership</h2>
            <p class="card-subtitle">Add leadership team members with name, role, description, and photo.</p>
        </div>
        <button type="button" id="add-leader-btn" class="btn-outline-teal">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Leader
        </button>
    </div>

    <div id="leaders-container"></div>

    <div class="d-flex justify-content-end mt-4 mb-5" id="save-leaders-wrap" style="display:none;">
        <button type="submit" class="btn-primary">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            Save Leaders
        </button>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="card-title" style="font-size: 24px;">Saved Core Leadership</h2>
        <p class="card-subtitle">Leadership members currently listed on the story page.</p>
    </div>
</div>

<div class="admin-table-wrap mb-5">
    <table class="admin-table">
        <thead>
            <tr>
                <th width="70">Photo</th>
                <th>Name / Role</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($leaders as $leader)
                <tr>
                    <td>
                        @if ($leader->image)
                            <img src="{{ asset('images/core_leaderships/' . $leader->image) }}" alt="Photo" style="width:40px;height:40px;object-fit:cover;border-radius:50%;">
                        @else
                            <div style="width:40px;height:40px;border-radius:50%;background:var(--teal-light);display:flex;align-items:center;justify-content:center;font-weight:bold;color:var(--teal-dark);">
                                {{ substr($leader->name, 0, 1) }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600;color:var(--navy);">{{ $leader->name }}</div>
                        <div style="font-size:12px;color:var(--text-muted);">{{ $leader->role ?? 'N/A' }}</div>
                    </td>
                    <td class="text-muted text-truncate" style="max-width:220px;">{{ $leader->description ?? 'N/A' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <button type="button" class="edit-action-btn edit-leader-btn"
                                data-id="{{ $leader->id }}"
                                data-name="{{ $leader->name }}"
                                data-role="{{ $leader->role ?? '' }}"
                                data-description="{{ $leader->description ?? '' }}"
                                data-image="{{ $leader->image ?? '' }}">Edit</button>
                            <form action="{{ route('core-leaderships.destroy', $leader->id) }}" method="POST" data-confirm="Are you sure you want to delete this leader?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:8px;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-4 text-muted">No leadership members saved yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<hr class="my-5" style="border-color: rgba(0, 180, 200, 0.2); border-width: 2px;">

{{-- ═══════════════════════════════════════════════════════
     SECTION 4 — CORE TEAM
═══════════════════════════════════════════════════════ --}}

<form action="{{ route('core-team-members.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="card-title" style="font-size: 24px;">Core Team</h2>
            <p class="card-subtitle">Add core team members with name, role, photo, and years of experience.</p>
        </div>
        <button type="button" id="add-team-btn" class="btn-outline-teal">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Member
        </button>
    </div>

    <div id="team-container"></div>

    <div class="d-flex justify-content-end mt-4 mb-5" id="save-team-wrap" style="display:none;">
        <button type="submit" class="btn-primary">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            Save Team
        </button>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="card-title" style="font-size: 24px;">Saved Core Team</h2>
        <p class="card-subtitle">Team members currently listed on the story page.</p>
    </div>
</div>

<div class="admin-table-wrap mb-5">
    <table class="admin-table">
        <thead>
            <tr>
                <th width="70">Photo</th>
                <th>Name / Role</th>
                <th>Experience</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($teamMembers as $member)
                <tr>
                    <td>
                        @if ($member->image)
                            <img src="{{ asset('images/core_team_members/' . $member->image) }}" alt="Photo" style="width:40px;height:40px;object-fit:cover;border-radius:50%;">
                        @else
                            <div style="width:40px;height:40px;border-radius:50%;background:var(--teal-light);display:flex;align-items:center;justify-content:center;font-weight:bold;color:var(--teal-dark);">
                                {{ substr($member->name, 0, 1) }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:600;color:var(--navy);">{{ $member->name }}</div>
                        <div style="font-size:12px;color:var(--text-muted);">{{ $member->role ?? 'N/A' }}</div>
                    </td>
                    <td class="text-muted">{{ $member->experience ?? 'N/A' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <button type="button" class="edit-action-btn edit-team-btn"
                                data-id="{{ $member->id }}"
                                data-name="{{ $member->name }}"
                                data-role="{{ $member->role ?? '' }}"
                                data-image="{{ $member->image ?? '' }}"
                                data-experience="{{ $member->experience ?? '' }}">Edit</button>
                            <form action="{{ route('core-team-members.destroy', $member->id) }}" method="POST" data-confirm="Are you sure you want to delete this team member?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius:8px;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-4 text-muted">No team members saved yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>


{{-- ═══════════════════════════════════════════════════════
     EDIT DRAWERS
═══════════════════════════════════════════════════════ --}}

{{-- Mission & Vision Card Edit Drawer --}}
<div class="edap-drawer-overlay" id="mv-card-drawer-overlay">
    <div class="edap-drawer">
        <div class="edap-drawer-header">
            <div>
                <div style="font-size:15px;font-weight:700;color:var(--navy);">Edit Card</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Update the card details or replace the icon.</div>
            </div>
            <button type="button" class="edap-drawer-close mv-card-drawer-close" aria-label="Close">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="edap-drawer-body">
            <form id="edit-mv-card-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="field-group">
                    <label class="field-label">Heading <span class="text-danger">*</span></label>
                    <div class="field-wrap">
                        <input type="text" class="field-input" id="emvc-heading" name="heading" placeholder="e.g. Our Mission">
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Description</label>
                    <div class="field-wrap">
                        <textarea class="field-input" id="emvc-description" name="description" placeholder="Card description..." style="height:110px;resize:none;"></textarea>
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Current Icon</label>
                    <div id="emvc-icon-preview" style="margin-bottom:10px;"></div>
                    <label class="field-label" style="font-size:11.5px;color:var(--text-muted);font-weight:500;margin-bottom:6px;">Replace Icon <span style="font-style:italic;">(leave empty to keep current)</span></label>
                    <div class="field-wrap">
                        <input type="file" class="field-input" name="icon" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml">
                    </div>
                </div>
            </form>
        </div>
        <div class="edap-drawer-footer">
            <button type="button" class="edap-drawer-cancel mv-card-drawer-close">Cancel</button>
            <button type="button" class="edap-drawer-save" onclick="document.getElementById('edit-mv-card-form').submit()">Save Changes</button>
        </div>
    </div>
</div>

{{-- Core Leadership Edit Drawer --}}
<div class="edap-drawer-overlay" id="leader-drawer-overlay">
    <div class="edap-drawer">
        <div class="edap-drawer-header">
            <div>
                <div style="font-size:15px;font-weight:700;color:var(--navy);">Edit Leader</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Update leadership member details or replace photo.</div>
            </div>
            <button type="button" class="edap-drawer-close leader-drawer-close" aria-label="Close">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="edap-drawer-body">
            <form id="edit-leader-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">Name <span class="text-danger">*</span></label>
                            <div class="field-wrap">
                                <input type="text" class="field-input" id="el-name" name="name" placeholder="Full name">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">Role</label>
                            <div class="field-wrap">
                                <input type="text" class="field-input" id="el-role" name="role" placeholder="e.g. CEO">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Description</label>
                    <div class="field-wrap">
                        <textarea class="field-input" id="el-description" name="description" placeholder="Brief bio..." style="height:100px;resize:none;"></textarea>
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Current Photo</label>
                    <div id="el-img-preview" style="margin-bottom:10px;"></div>
                    <label class="field-label" style="font-size:11.5px;color:var(--text-muted);font-weight:500;margin-bottom:6px;">Replace Photo <span style="font-style:italic;">(leave empty to keep current)</span></label>
                    <div class="field-wrap">
                        <input type="file" class="field-input" name="image" accept="image/png,image/jpeg,image/jpg,image/webp">
                    </div>
                </div>
            </form>
        </div>
        <div class="edap-drawer-footer">
            <button type="button" class="edap-drawer-cancel leader-drawer-close">Cancel</button>
            <button type="button" class="edap-drawer-save" onclick="document.getElementById('edit-leader-form').submit()">Save Changes</button>
        </div>
    </div>
</div>

{{-- Core Team Member Edit Drawer --}}
<div class="edap-drawer-overlay" id="team-drawer-overlay">
    <div class="edap-drawer">
        <div class="edap-drawer-header">
            <div>
                <div style="font-size:15px;font-weight:700;color:var(--navy);">Edit Team Member</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Update team member details or replace photo.</div>
            </div>
            <button type="button" class="edap-drawer-close team-drawer-close" aria-label="Close">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="edap-drawer-body">
            <form id="edit-team-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">Name <span class="text-danger">*</span></label>
                            <div class="field-wrap">
                                <input type="text" class="field-input" id="etm-name" name="name" placeholder="Full name">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">Role</label>
                            <div class="field-wrap">
                                <input type="text" class="field-input" id="etm-role" name="role" placeholder="e.g. Developer">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Experience</label>
                    <div class="field-wrap">
                        <input type="text" class="field-input" id="etm-experience" name="experience" placeholder="e.g. 5 years">
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Current Photo</label>
                    <div id="etm-img-preview" style="margin-bottom:10px;"></div>
                    <label class="field-label" style="font-size:11.5px;color:var(--text-muted);font-weight:500;margin-bottom:6px;">Replace Photo <span style="font-style:italic;">(leave empty to keep current)</span></label>
                    <div class="field-wrap">
                        <input type="file" class="field-input" name="image" accept="image/png,image/jpeg,image/jpg,image/webp">
                    </div>
                </div>
            </form>
        </div>
        <div class="edap-drawer-footer">
            <button type="button" class="edap-drawer-cancel team-drawer-close">Cancel</button>
            <button type="button" class="edap-drawer-save" onclick="document.getElementById('edit-team-form').submit()">Save Changes</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // ── Mission & Vision Cards ─────────────────────────────────────
    let mvCardIndex = 0;

    function updateMvCardNumbers() {
        const container = document.getElementById('mv-cards-container');
        const saveWrap  = document.getElementById('save-mv-cards-wrap');
        if (!container || !saveWrap) return;
        container.querySelectorAll('.mv-card-item').forEach((item, idx) => {
            const t = item.querySelector('.mv-card-title-text');
            if (t) t.textContent = 'Card #' + (idx + 1);
        });
        saveWrap.style.display = container.querySelectorAll('.mv-card-item').length > 0 ? 'flex' : 'none';
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('#add-mv-card-btn')) {
            const container  = document.getElementById('mv-cards-container');
            if (!container) return;
            const visualIdx  = container.querySelectorAll('.mv-card-item').length + 1;
            const html = `
                <div class="admin-card mb-4 mv-card-item" style="animation:riseUp 0.3s ease-out;">
                    <div class="card-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="card-title mb-0 mv-card-title-text" style="font-size:16px;color:var(--teal-dark);">Card #${visualIdx}</h3>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-mv-card-btn" style="border-radius:8px;">Remove</button>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Heading <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="mv_cards[${mvCardIndex}][heading]" placeholder="e.g. Our Mission">
                                </div>
                            </div>
                            <div class="field-group">
                                <label class="field-label">Icon / Image</label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="mv_cards[${mvCardIndex}][icon]" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group h-100">
                                <label class="field-label">Description</label>
                                <div class="field-wrap">
                                    <textarea class="field-input" name="mv_cards[${mvCardIndex}][description]" placeholder="Card description..." style="height:142px;resize:none;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            mvCardIndex++;
            updateMvCardNumbers();
        }

        if (e.target.closest('.remove-mv-card-btn')) {
            const item = e.target.closest('.mv-card-item');
            if (item) { item.remove(); updateMvCardNumbers(); }
        }
    });

    // ── Core Leadership ────────────────────────────────────────────
    let leaderIndex = 0;

    function updateLeaderNumbers() {
        const container = document.getElementById('leaders-container');
        const saveWrap  = document.getElementById('save-leaders-wrap');
        if (!container || !saveWrap) return;
        container.querySelectorAll('.leader-item').forEach((item, idx) => {
            const t = item.querySelector('.leader-title-text');
            if (t) t.textContent = 'Leader #' + (idx + 1);
        });
        saveWrap.style.display = container.querySelectorAll('.leader-item').length > 0 ? 'flex' : 'none';
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('#add-leader-btn')) {
            const container = document.getElementById('leaders-container');
            if (!container) return;
            const visualIdx = container.querySelectorAll('.leader-item').length + 1;
            const html = `
                <div class="admin-card mb-4 leader-item" style="animation:riseUp 0.3s ease-out;">
                    <div class="card-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="card-title mb-0 leader-title-text" style="font-size:16px;color:var(--teal-dark);">Leader #${visualIdx}</h3>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-leader-btn" style="border-radius:8px;">Remove</button>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Name <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="leaders[${leaderIndex}][name]" placeholder="Full name">
                                </div>
                            </div>
                            <div class="field-group">
                                <label class="field-label">Role</label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="leaders[${leaderIndex}][role]" placeholder="e.g. CEO">
                                </div>
                            </div>
                            <div class="field-group">
                                <label class="field-label">Photo</label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="leaders[${leaderIndex}][image]" accept="image/png,image/jpeg,image/jpg,image/webp">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group h-100">
                                <label class="field-label">Description</label>
                                <div class="field-wrap">
                                    <textarea class="field-input" name="leaders[${leaderIndex}][description]" placeholder="Brief bio or role description..." style="height:200px;resize:none;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            leaderIndex++;
            updateLeaderNumbers();
        }

        if (e.target.closest('.remove-leader-btn')) {
            const item = e.target.closest('.leader-item');
            if (item) { item.remove(); updateLeaderNumbers(); }
        }
    });

    // ── Core Team Members ──────────────────────────────────────────
    let teamIndex = 0;

    function updateTeamNumbers() {
        const container = document.getElementById('team-container');
        const saveWrap  = document.getElementById('save-team-wrap');
        if (!container || !saveWrap) return;
        container.querySelectorAll('.team-item').forEach((item, idx) => {
            const t = item.querySelector('.team-title-text');
            if (t) t.textContent = 'Member #' + (idx + 1);
        });
        saveWrap.style.display = container.querySelectorAll('.team-item').length > 0 ? 'flex' : 'none';
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('#add-team-btn')) {
            const container = document.getElementById('team-container');
            if (!container) return;
            const visualIdx = container.querySelectorAll('.team-item').length + 1;
            const html = `
                <div class="admin-card mb-4 team-item" style="animation:riseUp 0.3s ease-out;">
                    <div class="card-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="card-title mb-0 team-title-text" style="font-size:16px;color:var(--teal-dark);">Member #${visualIdx}</h3>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-team-btn" style="border-radius:8px;">Remove</button>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Name <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="team[${teamIndex}][name]" placeholder="Full name">
                                </div>
                            </div>
                            <div class="field-group">
                                <label class="field-label">Role</label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="team[${teamIndex}][role]" placeholder="e.g. Developer">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Photo</label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="team[${teamIndex}][image]" accept="image/png,image/jpeg,image/jpg,image/webp">
                                </div>
                            </div>
                            <div class="field-group">
                                <label class="field-label">Experience</label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="team[${teamIndex}][experience]" placeholder="e.g. 5 years">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            teamIndex++;
            updateTeamNumbers();
        }

        if (e.target.closest('.remove-team-btn')) {
            const item = e.target.closest('.team-item');
            if (item) { item.remove(); updateTeamNumbers(); }
        }
    });

    // ── Edit Drawer helpers ────────────────────────────────────────
    function openDrawer(id)  { document.getElementById(id).classList.add('open'); }
    function closeDrawer(id) { document.getElementById(id).classList.remove('open'); }

    function imgPreviewHtml(src, alt) {
        return src
            ? `<img src="${src}" alt="${alt}" class="edap-img-preview">`
            : `<span style="font-size:12px;color:var(--text-muted);">No current image</span>`;
    }

    const allDrawers = ['mv-card-drawer-overlay', 'leader-drawer-overlay', 'team-drawer-overlay'];

    allDrawers.forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('click', e => { if (e.target === el) closeDrawer(id); });
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') allDrawers.forEach(closeDrawer);
    });
    document.querySelectorAll('.mv-card-drawer-close').forEach(b => b.addEventListener('click', () => closeDrawer('mv-card-drawer-overlay')));
    document.querySelectorAll('.leader-drawer-close').forEach(b   => b.addEventListener('click', () => closeDrawer('leader-drawer-overlay')));
    document.querySelectorAll('.team-drawer-close').forEach(b     => b.addEventListener('click', () => closeDrawer('team-drawer-overlay')));

    // ── MV Card drawer ─────────────────────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.edit-mv-card-btn');
        if (!btn) return;
        const form = document.getElementById('edit-mv-card-form');
        form.action = '/mission-vision-cards/' + btn.dataset.id;
        document.getElementById('emvc-heading').value     = btn.dataset.heading || '';
        document.getElementById('emvc-description').value = btn.dataset.description || '';
        document.getElementById('emvc-icon-preview').innerHTML = imgPreviewHtml(
            btn.dataset.icon ? '/images/mission_vision_cards/' + btn.dataset.icon : '', 'Current icon'
        );
        openDrawer('mv-card-drawer-overlay');
    });

    // ── Leader drawer ──────────────────────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.edit-leader-btn');
        if (!btn) return;
        const form = document.getElementById('edit-leader-form');
        form.action = '/core-leaderships/' + btn.dataset.id;
        document.getElementById('el-name').value        = btn.dataset.name || '';
        document.getElementById('el-role').value        = btn.dataset.role || '';
        document.getElementById('el-description').value = btn.dataset.description || '';
        document.getElementById('el-img-preview').innerHTML = imgPreviewHtml(
            btn.dataset.image ? '/images/core_leaderships/' + btn.dataset.image : '', 'Current photo'
        );
        openDrawer('leader-drawer-overlay');
    });

    // ── Team Member drawer ─────────────────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.edit-team-btn');
        if (!btn) return;
        const form = document.getElementById('edit-team-form');
        form.action = '/core-team-members/' + btn.dataset.id;
        document.getElementById('etm-name').value       = btn.dataset.name || '';
        document.getElementById('etm-role').value       = btn.dataset.role || '';
        document.getElementById('etm-experience').value = btn.dataset.experience || '';
        document.getElementById('etm-img-preview').innerHTML = imgPreviewHtml(
            btn.dataset.image ? '/images/core_team_members/' + btn.dataset.image : '', 'Current photo'
        );
        openDrawer('team-drawer-overlay');
    });

    // ── Delete confirm ─────────────────────────────────────────────
    document.addEventListener('submit', function (e) {
        const form = e.target.closest('form[data-confirm]');
        if (!form) return;
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    });
</script>
@endpush
