@extends('layouts.admin')

@section('title', 'Home Page Content')

@section('content')

<form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="card-title" style="font-size: 24px;">Manage Banners</h2>
            <p class="card-subtitle">Add or edit the banners displayed on the home page.</p>
        </div>
        <button type="button" id="add-banner-btn" class="btn-outline-teal">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Banner
        </button>
    </div>

    <div id="banners-container">
        <!-- Forms dynamically injected here -->
    </div>

    <div class="d-flex justify-content-end mt-4 mb-5" id="save-banners-wrap" style="display: none;">
        <button type="submit" class="btn-primary">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            Save Banners
        </button>
    </div>
</form>

<hr class="my-5" style="border-color: rgba(0, 180, 200, 0.1);">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="card-title" style="font-size: 24px;">Saved Banners</h2>
        <p class="card-subtitle">List of banners currently on the home page.</p>
    </div>
</div>

<div class="admin-table-wrap mb-5">
    <table class="admin-table">
        <thead>
            <tr>
                <th width="80">Image</th>
                <th>Heading</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($banners as $banner)
                <tr>
                    <td>
                        <img src="{{ asset('images/banners/' . $banner->image) }}" alt="Banner" style="width: 60px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border);">
                    </td>
                    <td style="font-weight: 600; color: var(--navy);">{{ $banner->heading }}</td>
                    <td class="text-muted text-truncate" style="max-width: 250px;">{{ $banner->description ?? 'N/A' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <button type="button" class="edit-action-btn edit-banner-btn"
                                data-id="{{ $banner->id }}"
                                data-heading="{{ $banner->heading }}"
                                data-description="{{ $banner->description ?? '' }}"
                                data-image="{{ $banner->image }}">Edit</button>
                            <form action="{{ route('banners.destroy', $banner->id) }}" method="POST" data-confirm="Are you sure you want to delete this banner? This action cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">No banners saved yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<hr class="my-5" style="border-color: rgba(0, 180, 200, 0.2); border-width: 2px;">
 
<form action="{{ route('choice-cards.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="d-flex justify-content-between align-items-center mb-4 mt-5">
        <div>
            <h2 class="card-title" style="font-size: 24px;">Manage "Great Choice" Cards</h2>
            <p class="card-subtitle">Add or edit the feature cards displayed in the "Why Choose EDAP" section.</p>
        </div>
        <button type="button" id="add-card-btn" class="btn-outline-teal">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Card
        </button>
    </div>

    <div id="cards-container">
     
    </div>

    <div class="d-flex justify-content-end mt-4 mb-5" id="save-cards-wrap" style="display: none;">
        <button type="submit" class="btn-primary">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            Save Cards
        </button>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-4 mt-5">
    <div>
        <h2 class="card-title" style="font-size: 24px;">Saved Cards</h2>
        <p class="card-subtitle">List of feature cards currently on the home page.</p>
    </div>
</div>

<div class="admin-table-wrap mb-5">
    <table class="admin-table">
        <thead>
            <tr>
                <th width="80">Icon</th>
                <th>Heading</th>
                <th>Subheading</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($choiceCards as $card)
                <tr>
                    <td>
                        <img src="{{ asset('images/choice_cards/' . $card->icon) }}" alt="Icon" style="width: 40px; height: 40px; object-fit: contain; border-radius: 4px; background: var(--teal-light); padding: 4px;">
                    </td>
                    <td style="font-weight: 600; color: var(--navy);">{{ $card->heading }}</td>
                    <td class="text-muted">{{ $card->subheading ?? 'N/A' }}</td>
                    <td class="text-muted text-truncate" style="max-width: 200px;">{{ $card->description ?? 'N/A' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <button type="button" class="edit-action-btn edit-card-btn"
                                data-id="{{ $card->id }}"
                                data-heading="{{ $card->heading }}"
                                data-subheading="{{ $card->subheading ?? '' }}"
                                data-description="{{ $card->description ?? '' }}"
                                data-icon="{{ $card->icon }}">Edit</button>
                            <form action="{{ route('choice-cards.destroy', $card->id) }}" method="POST" data-confirm="Are you sure you want to delete this card? This action cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No cards saved yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<hr class="my-5" style="border-color: rgba(0, 180, 200, 0.2); border-width: 2px;">
 
<form action="{{ route('testimonials.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="d-flex justify-content-between align-items-center mb-4 mt-5">
        <div>
            <h2 class="card-title" style="font-size: 24px;">Manage Testimonials</h2>
            <p class="card-subtitle">Add or edit the testimonials displayed on the home page.</p>
        </div>
        <button type="button" id="add-testimonial-btn" class="btn-outline-teal">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Testimonial
        </button>
    </div>

    <div id="testimonials-container">
       
    </div>

    <div class="d-flex justify-content-end mt-4 mb-5" id="save-testimonials-wrap" style="display: none;">
        <button type="submit" class="btn-primary">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            Save Testimonials
        </button>
    </div>
</form>

<div class="d-flex justify-content-between align-items-center mb-4 mt-5">
    <div>
        <h2 class="card-title" style="font-size: 24px;">Saved Testimonials</h2>
        <p class="card-subtitle">List of testimonials currently on the home page.</p>
    </div>
</div>

<div class="admin-table-wrap mb-5">
    <table class="admin-table">
        <thead>
            <tr>
                <th width="80">Profile</th>
                <th>Name / Role</th>
                <th>School & City</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($testimonials as $t)
                <tr>
                    <td>
                        @if ($t->profile_img)
                            <img src="{{ asset('images/testimonials/' . $t->profile_img) }}" alt="Profile" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%;">
                        @else
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--teal-light); display: flex; align-items: center; justify-content: center; font-weight: bold; color: var(--teal-dark);">
                                {{ substr($t->name, 0, 1) }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 600; color: var(--navy);">{{ $t->name }}</div>
                        <div style="font-size: 12px; color: var(--text-muted);">{{ $t->role ?? 'N/A' }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 500; color: var(--navy);">{{ $t->school_name ?? 'N/A' }}</div>
                        <div style="font-size: 12px; color: var(--text-muted);">{{ $t->city_name ?? 'N/A' }}</div>
                    </td>
                    <td class="text-muted text-truncate" style="max-width: 200px;">{{ $t->description ?? 'N/A' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <button type="button" class="edit-action-btn edit-testimonial-btn"
                                data-id="{{ $t->id }}"
                                data-name="{{ $t->name }}"
                                data-role="{{ $t->role ?? '' }}"
                                data-description="{{ $t->description ?? '' }}"
                                data-city="{{ $t->city_name ?? '' }}"
                                data-school="{{ $t->school_name ?? '' }}"
                                data-profile-img="{{ $t->profile_img ?? '' }}"
                                data-school-logo="{{ $t->school_logo ?? '' }}">Edit</button>
                            <form action="{{ route('testimonials.destroy', $t->id) }}" method="POST" data-confirm="Are you sure you want to delete this testimonial? This action cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">No testimonials saved yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ══════════════════════════════════════════════════════════
     EDIT DRAWERS
══════════════════════════════════════════════════════════ --}}

{{-- Banner Edit Drawer --}}
<div class="edap-drawer-overlay" id="banner-drawer-overlay">
    <div class="edap-drawer">
        <div class="edap-drawer-header">
            <div>
                <div style="font-size:15px;font-weight:700;color:var(--navy);">Edit Banner</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Update heading, description, or replace the image.</div>
            </div>
            <button type="button" class="edap-drawer-close banner-drawer-close" aria-label="Close">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="edap-drawer-body">
            <form id="edit-banner-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="field-group">
                    <label class="field-label">Heading <span class="text-danger">*</span></label>
                    <div class="field-wrap">
                        <input type="text" class="field-input" id="eb-heading" name="heading" placeholder="Enter banner heading">
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Description</label>
                    <div class="field-wrap">
                        <textarea class="field-input" id="eb-description" name="description" placeholder="Enter banner description" style="height:100px;resize:none;"></textarea>
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Current Image</label>
                    <div id="eb-img-preview" style="margin-bottom:10px;"></div>
                    <label class="field-label" style="font-size:11.5px;color:var(--text-muted);font-weight:500;margin-bottom:6px;">Replace Image <span style="font-style:italic;">(leave empty to keep current)</span></label>
                    <div class="field-wrap">
                        <input type="file" class="field-input" name="image" accept="image/png,image/jpeg,image/jpg">
                    </div>
                </div>
            </form>
        </div>
        <div class="edap-drawer-footer">
            <button type="button" class="edap-drawer-cancel banner-drawer-close">Cancel</button>
            <button type="button" class="edap-drawer-save" onclick="document.getElementById('edit-banner-form').submit()">Save Changes</button>
        </div>
    </div>
</div>

{{-- Choice Card Edit Drawer --}}
<div class="edap-drawer-overlay" id="card-drawer-overlay">
    <div class="edap-drawer">
        <div class="edap-drawer-header">
            <div>
                <div style="font-size:15px;font-weight:700;color:var(--navy);">Edit Choice Card</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Update the card details or replace the icon.</div>
            </div>
            <button type="button" class="edap-drawer-close card-drawer-close" aria-label="Close">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="edap-drawer-body">
            <form id="edit-card-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="field-group">
                    <label class="field-label">Heading <span class="text-danger">*</span></label>
                    <div class="field-wrap">
                        <input type="text" class="field-input" id="ec-heading" name="heading" placeholder="Enter card heading">
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Subheading</label>
                    <div class="field-wrap">
                        <input type="text" class="field-input" id="ec-subheading" name="subheading" placeholder="Enter card subheading">
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Description</label>
                    <div class="field-wrap">
                        <textarea class="field-input" id="ec-description" name="description" placeholder="Enter card description" style="height:100px;resize:none;"></textarea>
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Current Icon</label>
                    <div id="ec-icon-preview" style="margin-bottom:10px;"></div>
                    <label class="field-label" style="font-size:11.5px;color:var(--text-muted);font-weight:500;margin-bottom:6px;">Replace Icon <span style="font-style:italic;">(leave empty to keep current)</span></label>
                    <div class="field-wrap">
                        <input type="file" class="field-input" name="icon" accept="image/png,image/jpeg,image/jpg,image/svg+xml">
                    </div>
                </div>
            </form>
        </div>
        <div class="edap-drawer-footer">
            <button type="button" class="edap-drawer-cancel card-drawer-close">Cancel</button>
            <button type="button" class="edap-drawer-save" onclick="document.getElementById('edit-card-form').submit()">Save Changes</button>
        </div>
    </div>
</div>

{{-- Testimonial Edit Drawer --}}
<div class="edap-drawer-overlay" id="testimonial-drawer-overlay">
    <div class="edap-drawer">
        <div class="edap-drawer-header">
            <div>
                <div style="font-size:15px;font-weight:700;color:var(--navy);">Edit Testimonial</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Update the testimonial details or images.</div>
            </div>
            <button type="button" class="edap-drawer-close testimonial-drawer-close" aria-label="Close">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="edap-drawer-body">
            <form id="edit-testimonial-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">Student Name <span class="text-danger">*</span></label>
                            <div class="field-wrap">
                                <input type="text" class="field-input" id="et-name" name="name" placeholder="Enter name">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">Role</label>
                            <div class="field-wrap">
                                <input type="text" class="field-input" id="et-role" name="role" placeholder="e.g. Current Student">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">School Name</label>
                            <div class="field-wrap">
                                <input type="text" class="field-input" id="et-school" name="school_name" placeholder="Enter school name">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">City</label>
                            <div class="field-wrap">
                                <input type="text" class="field-input" id="et-city" name="city_name" placeholder="e.g. New York">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Description</label>
                    <div class="field-wrap">
                        <textarea class="field-input" id="et-description" name="description" placeholder="Enter testimonial text" style="height:90px;resize:none;"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">Profile Image</label>
                            <div id="et-profile-preview" style="margin-bottom:8px;"></div>
                            <label class="field-label" style="font-size:11px;color:var(--text-muted);font-weight:500;margin-bottom:6px;">Replace <span style="font-style:italic;">(leave empty to keep)</span></label>
                            <div class="field-wrap">
                                <input type="file" class="field-input" name="profile_img" accept="image/png,image/jpeg,image/jpg,image/webp">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label">School Logo</label>
                            <div id="et-logo-preview" style="margin-bottom:8px;"></div>
                            <label class="field-label" style="font-size:11px;color:var(--text-muted);font-weight:500;margin-bottom:6px;">Replace <span style="font-style:italic;">(leave empty to keep)</span></label>
                            <div class="field-wrap">
                                <input type="file" class="field-input" name="school_logo" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="edap-drawer-footer">
            <button type="button" class="edap-drawer-cancel testimonial-drawer-close">Cancel</button>
            <button type="button" class="edap-drawer-save" onclick="document.getElementById('edit-testimonial-form').submit()">Save Changes</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let bannerIndex = 0;
    
    function updateBannerNumbers() {
        const container = document.getElementById('banners-container');
        const saveWrap = document.getElementById('save-banners-wrap');
        if (!container || !saveWrap) return;

        const items = container.querySelectorAll('.banner-item');
        items.forEach((item, idx) => {
            const title = item.querySelector('.card-title');
            if (title) title.textContent = 'Banner #' + (idx + 1);
        });
        
        saveWrap.style.display = items.length > 0 ? 'flex' : 'none';
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('#add-banner-btn')) {
            const container = document.getElementById('banners-container');
            if (!container) return;
            
            const visualIndex = container.querySelectorAll('.banner-item').length + 1;
            const html = `
                <div class="admin-card mb-4 banner-item" style="animation: riseUp 0.3s ease-out;">
                    <div class="card-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="card-title mb-0" style="font-size: 16px; color: var(--teal-dark);">Banner #${visualIndex}</h3>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-banner-btn" style="border-radius: 8px;">Remove</button>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Heading <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="banners[${bannerIndex}][heading]" placeholder="Enter banner heading">
                                </div>
                            </div>
                            
                            <div class="field-group">
                                <label class="field-label">Banner Image <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="banners[${bannerIndex}][image]" accept="image/png, image/jpeg, image/jpg">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="field-group h-100">
                                <label class="field-label">Description</label>
                                <div class="field-wrap">
                                    <textarea class="field-input" name="banners[${bannerIndex}][description]" placeholder="Enter banner description" style="height: 142px; resize: none;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            bannerIndex++;
            updateBannerNumbers();
        }

        if (e.target.closest('.remove-btn') || e.target.closest('.remove-banner-btn')) {
            const item = e.target.closest('.banner-item');
            if(item) {
                item.remove();
                updateBannerNumbers();
            }
        }
    });

    let cardIndex = 0;
    
    function updateCardNumbers() {
        const container = document.getElementById('cards-container');
        const saveWrap = document.getElementById('save-cards-wrap');
        if (!container || !saveWrap) return;

        const items = container.querySelectorAll('.card-item');
        items.forEach((item, idx) => {
            const title = item.querySelector('.card-title-text');
            if (title) title.textContent = 'Card #' + (idx + 1);
        });
        
        saveWrap.style.display = items.length > 0 ? 'flex' : 'none';
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('#add-card-btn')) {
            const container = document.getElementById('cards-container');
            if (!container) return;

            const visualIndex = container.querySelectorAll('.card-item').length + 1;
            const html = `
                <div class="admin-card mb-4 card-item" style="animation: riseUp 0.3s ease-out;">
                    <div class="card-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="card-title mb-0 card-title-text" style="font-size: 16px; color: var(--teal-dark);">Card #${visualIndex}</h3>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-card-btn" style="border-radius: 8px;">Remove</button>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Heading <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="cards[${cardIndex}][heading]" placeholder="Enter card heading">
                                </div>
                            </div>

                            <div class="field-group">
                                <label class="field-label">Subheading</label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="cards[${cardIndex}][subheading]" placeholder="Enter card subheading (optional)">
                                </div>
                            </div>
                            
                            <div class="field-group">
                                <label class="field-label">Icon Image <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="cards[${cardIndex}][icon]" accept="image/png, image/jpeg, image/jpg, image/svg+xml">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="field-group h-100">
                                <label class="field-label">Description</label>
                                <div class="field-wrap">
                                    <textarea class="field-input" name="cards[${cardIndex}][description]" placeholder="Enter card description" style="height: 228px; resize: none;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            cardIndex++;
            updateCardNumbers();
        }

        if (e.target.closest('.remove-card-btn')) {
            const item = e.target.closest('.card-item');
            if(item) {
                item.remove();
                updateCardNumbers();
            }
        }
    });

    let testimonialIndex = 0;

    function updateTestimonialNumbers() {
        const container = document.getElementById('testimonials-container');
        const saveWrap = document.getElementById('save-testimonials-wrap');
        if (!container || !saveWrap) return;

        const items = container.querySelectorAll('.testimonial-item');
        items.forEach((item, idx) => {
            const title = item.querySelector('.testimonial-title-text');
            if (title) title.textContent = 'Testimonial #' + (idx + 1);
        });
        
        saveWrap.style.display = items.length > 0 ? 'flex' : 'none';
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('#add-testimonial-btn')) {
            const container = document.getElementById('testimonials-container');
            if (!container) return;

            const visualIndex = container.querySelectorAll('.testimonial-item').length + 1;
            const html = `
                <div class="admin-card mb-4 testimonial-item" style="animation: riseUp 0.3s ease-out;">
                    <div class="card-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="card-title mb-0 testimonial-title-text" style="font-size: 16px; color: var(--teal-dark);">Testimonial #${visualIndex}</h3>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-testimonial-btn" style="border-radius: 8px;">Remove</button>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Student Name <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="testimonials[${testimonialIndex}][name]" placeholder="Enter name">
                                </div>
                            </div>

                            <div class="field-group">
                                <label class="field-label">Role / Subheading</label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="testimonials[${testimonialIndex}][role]" placeholder="e.g. Current Student">
                                </div>
                            </div>
                            
                            <div class="field-group">
                                <label class="field-label">Profile Image</label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="testimonials[${testimonialIndex}][profile_img]" accept="image/png, image/jpeg, image/jpg, image/webp">
                                </div>
                            </div>

                            <div class="field-group">
                                <label class="field-label">City Name</label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="testimonials[${testimonialIndex}][city_name]" placeholder="e.g. New York">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">School Name</label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="testimonials[${testimonialIndex}][school_name]" placeholder="Enter school name">
                                </div>
                            </div>
                            
                            <div class="field-group">
                                <label class="field-label">School Logo</label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="testimonials[${testimonialIndex}][school_logo]" accept="image/png, image/jpeg, image/jpg, image/webp, image/svg+xml">
                                </div>
                            </div>

                            <div class="field-group h-100">
                                <label class="field-label">Description (Testimonial Text)</label>
                                <div class="field-wrap">
                                    <textarea class="field-input" name="testimonials[${testimonialIndex}][description]" placeholder="Enter testimonial description..." style="height: 142px; resize: none;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            testimonialIndex++;
            updateTestimonialNumbers();
        }

        if (e.target.closest('.remove-testimonial-btn')) {
            const item = e.target.closest('.testimonial-item');
            if(item) {
                item.remove();
                updateTestimonialNumbers();
            }
        }
    });

    // ── Edit Drawer helpers ───────────────────────────────────────
    function openDrawer(overlayId)  { document.getElementById(overlayId).classList.add('open'); }
    function closeDrawer(overlayId) { document.getElementById(overlayId).classList.remove('open'); }

    function imgPreviewHtml(src, alt) {
        return src
            ? `<img src="${src}" alt="${alt}" class="edap-img-preview">`
            : `<span style="font-size:12px;color:var(--text-muted);">No current image</span>`;
    }

    // Close drawers on overlay click or Escape
    ['banner-drawer-overlay','card-drawer-overlay','testimonial-drawer-overlay'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('click', e => { if (e.target === el) closeDrawer(id); });
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            ['banner-drawer-overlay','card-drawer-overlay','testimonial-drawer-overlay'].forEach(closeDrawer);
        }
    });
    document.querySelectorAll('.banner-drawer-close').forEach(b => b.addEventListener('click', () => closeDrawer('banner-drawer-overlay')));
    document.querySelectorAll('.card-drawer-close').forEach(b => b.addEventListener('click', () => closeDrawer('card-drawer-overlay')));
    document.querySelectorAll('.testimonial-drawer-close').forEach(b => b.addEventListener('click', () => closeDrawer('testimonial-drawer-overlay')));

    // ── Banner drawer ────────────────────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.edit-banner-btn');
        if (!btn) return;
        const form = document.getElementById('edit-banner-form');
        form.action = '/banners/' + btn.dataset.id;
        document.getElementById('eb-heading').value      = btn.dataset.heading || '';
        document.getElementById('eb-description').value  = btn.dataset.description || '';
        document.getElementById('eb-img-preview').innerHTML = imgPreviewHtml(
            btn.dataset.image ? '/images/banners/' + btn.dataset.image : '', 'Current banner'
        );
        openDrawer('banner-drawer-overlay');
    });

    // ── Card drawer ──────────────────────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.edit-card-btn');
        if (!btn) return;
        const form = document.getElementById('edit-card-form');
        form.action = '/choice-cards/' + btn.dataset.id;
        document.getElementById('ec-heading').value     = btn.dataset.heading || '';
        document.getElementById('ec-subheading').value  = btn.dataset.subheading || '';
        document.getElementById('ec-description').value = btn.dataset.description || '';
        document.getElementById('ec-icon-preview').innerHTML = imgPreviewHtml(
            btn.dataset.icon ? '/images/choice_cards/' + btn.dataset.icon : '', 'Current icon'
        );
        openDrawer('card-drawer-overlay');
    });

    // ── Testimonial drawer ───────────────────────────────────────
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.edit-testimonial-btn');
        if (!btn) return;
        const form = document.getElementById('edit-testimonial-form');
        form.action = '/testimonials/' + btn.dataset.id;
        document.getElementById('et-name').value        = btn.dataset.name || '';
        document.getElementById('et-role').value        = btn.dataset.role || '';
        document.getElementById('et-school').value      = btn.dataset.school || '';
        document.getElementById('et-city').value        = btn.dataset.city || '';
        document.getElementById('et-description').value = btn.dataset.description || '';
        document.getElementById('et-profile-preview').innerHTML = imgPreviewHtml(
            btn.dataset.profileImg ? '/images/testimonials/' + btn.dataset.profileImg : '', 'Profile'
        );
        document.getElementById('et-logo-preview').innerHTML = imgPreviewHtml(
            btn.dataset.schoolLogo ? '/images/testimonials/' + btn.dataset.schoolLogo : '', 'School logo'
        );
        openDrawer('testimonial-drawer-overlay');
    });
</script>
@endpush