@extends('layouts.admin')

@section('title', 'Modules Management')

@section('content')

<form action="{{ route('modules.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="card-title" style="font-size: 24px;">Manage Modules</h2>
            <p class="card-subtitle">Add or edit the modules displayed on the site.</p>
        </div>
        <button type="button" id="add-module-btn" class="btn-outline-teal">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Add Module
        </button>
    </div>

    

    <div id="modules-container"></div>

    <div class="d-flex justify-content-end mt-4 mb-5" id="save-modules-wrap" style="display: none;">
        <button type="submit" class="btn-primary">
            <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            Save Modules
        </button>
    </div>
</form>

<hr class="my-5" style="border-color: rgba(0, 180, 200, 0.1);">

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="card-title" style="font-size: 24px;">Saved Modules</h2>
        <p class="card-subtitle">List of modules currently on the site.</p>
    </div>
</div>

<div class="admin-table-wrap mb-5">
    <table class="admin-table">
        <thead>
            <tr>
                <th width="80">Image</th>
                <th>Heading</th>
                <th>Slug</th>
                <th>Description</th>
                <th>Features</th>
                <th width="120">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($modules as $module)
                <tr>
                    <td>
                        @if ($module->image)
                            <img src="{{ asset('images/modules/' . $module->image) }}" alt="Module" style="width: 60px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border);">
                        @else
                            <div style="width: 60px; height: 40px; border-radius: 6px; background: var(--teal-light); display: flex; align-items: center; justify-content: center; font-size: 10px; color: var(--text-muted);">No img</div>
                        @endif
                    </td>
                    <td style="font-weight: 600; color: var(--navy);">{{ $module->heading }}</td>
                    <td><code style="font-size: 12px; background: var(--bg-page); padding: 2px 6px; border-radius: 4px;">{{ $module->slug }}</code></td>
                    <td class="text-muted text-truncate" style="max-width: 180px;">{{ $module->description ?? 'N/A' }}</td>
                    <td>
                        @if ($module->features && count($module->features))
                            <ul class="mb-0 ps-3" style="font-size: 12px; color: var(--text-muted);">
                                @foreach ($module->features as $feature)
                                    <li>{{ $feature }}</li>
                                @endforeach
                            </ul>
                        @else
                            <span class="text-muted" style="font-size: 12px;">—</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center;">
                            <button type="button" class="edit-action-btn edit-module-btn"
                                data-id="{{ $module->id }}"
                                data-heading="{{ $module->heading }}"
                                data-slug="{{ $module->slug }}"
                                data-description="{{ $module->description ?? '' }}"
                                data-image="{{ $module->image ?? '' }}"
                                data-features="{{ json_encode($module->features ?? []) }}">Edit</button>
                            <form action="{{ route('modules.destroy', $module->id) }}" method="POST" data-confirm="Are you sure you want to delete this module? This action cannot be undone.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No modules saved yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Module Edit Drawer --}}
<div class="edap-drawer-overlay" id="module-drawer-overlay">
    <div class="edap-drawer">
        <div class="edap-drawer-header">
            <div>
                <div style="font-size:15px;font-weight:700;color:var(--navy);">Edit Module</div>
                <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">Update module details, features, or image.</div>
            </div>
            <button type="button" class="edap-drawer-close module-drawer-close" aria-label="Close">
                <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <div class="edap-drawer-body">
            <form id="edit-module-form" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="field-group">
                    <label class="field-label">Heading <span class="text-danger">*</span></label>
                    <div class="field-wrap">
                        <input type="text" class="field-input" id="em-heading" name="heading" placeholder="Enter module heading">
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Slug <span class="text-danger">*</span></label>
                    <div class="field-wrap">
                        <input type="text" class="field-input" id="em-slug" name="slug" placeholder="module-slug">
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Description</label>
                    <div class="field-wrap">
                        <textarea class="field-input" id="em-description" name="description" placeholder="Enter module description" style="height:90px;resize:none;"></textarea>
                    </div>
                </div>
                <div class="field-group">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="field-label mb-0">Features</label>
                        <button type="button" id="em-add-feature" style="font-size:12px;color:var(--teal);border:1px solid var(--teal);border-radius:6px;padding:2px 10px;background:transparent;cursor:pointer;font-family:inherit;">+ Add Feature</button>
                    </div>
                    <div id="em-features-list" style="display:flex;flex-direction:column;gap:8px;"></div>
                </div>
                <div class="field-group">
                    <label class="field-label">Current Image</label>
                    <div id="em-img-preview" style="margin-bottom:10px;"></div>
                    <label class="field-label" style="font-size:11.5px;color:var(--text-muted);font-weight:500;margin-bottom:6px;">Replace Image <span style="font-style:italic;">(leave empty to keep current)</span></label>
                    <div class="field-wrap">
                        <input type="file" class="field-input" name="image" accept="image/png,image/jpeg,image/jpg,image/webp">
                    </div>
                </div>
            </form>
        </div>
        <div class="edap-drawer-footer">
            <button type="button" class="edap-drawer-cancel module-drawer-close">Cancel</button>
            <button type="button" class="edap-drawer-save" onclick="document.getElementById('edit-module-form').submit()">Save Changes</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let moduleIndex = 0;

    function updateModuleNumbers() {
        const container = document.getElementById('modules-container');
        const saveWrap = document.getElementById('save-modules-wrap');
        if (!container || !saveWrap) return;

        const items = container.querySelectorAll('.module-item');
        items.forEach((item, idx) => {
            const title = item.querySelector('.module-title-text');
            if (title) title.textContent = 'Module #' + (idx + 1);
        });

        saveWrap.style.display = items.length > 0 ? 'flex' : 'none';
    }

    function slugify(text) {
        return text.toString().toLowerCase()
            .trim()
            .replace(/[\s_]+/g, '-')
            .replace(/[^a-z0-9-]/g, '')
            .replace(/-+/g, '-');
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('#add-module-btn')) {
            const container = document.getElementById('modules-container');
            if (!container) return;

            const visualIndex = container.querySelectorAll('.module-item').length + 1;
            const idx = moduleIndex;

            const html = `
                <div class="admin-card mb-4 module-item" style="animation: riseUp 0.3s ease-out;">
                    <div class="card-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="card-title mb-0 module-title-text" style="font-size: 16px; color: var(--teal-dark);">Module #${visualIndex}</h3>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-module-btn" style="border-radius: 8px;">Remove</button>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Heading <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input module-heading-input" name="modules[${idx}][heading]" placeholder="Enter module heading">
                                </div>
                            </div>

                            <div class="field-group">
                                <label class="field-label">Slug <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input module-slug-input" name="modules[${idx}][slug]" placeholder="auto-generated-from-heading">
                                </div>
                            </div>

                            <div class="field-group">
                                <label class="field-label">Module Image</label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="modules[${idx}][image]" accept="image/png, image/jpeg, image/jpg, image/webp">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Description</label>
                                <div class="field-wrap">
                                    <textarea class="field-input" name="modules[${idx}][description]" placeholder="Enter module description" style="height: 120px; resize: none;"></textarea>
                                </div>
                            </div>

                            <div class="field-group">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="field-label mb-0">Features</label>
                                    <button type="button" class="btn btn-sm add-feature-btn" style="font-size: 12px; color: var(--teal); border: 1px solid var(--teal); border-radius: 6px; padding: 2px 10px; background: transparent;">+ Add Feature</button>
                                </div>
                                <div class="features-list" style="display: flex; flex-direction: column; gap: 8px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);

            // Auto-slug from heading
            const item = container.querySelectorAll('.module-item');
            const lastItem = item[item.length - 1];
            const headingInput = lastItem.querySelector('.module-heading-input');
            const slugInput = lastItem.querySelector('.module-slug-input');
            headingInput.addEventListener('input', function () {
                slugInput.value = slugify(this.value);
            });

            moduleIndex++;
            updateModuleNumbers();
        }

        if (e.target.closest('.remove-module-btn')) {
            const item = e.target.closest('.module-item');
            if (item) {
                item.remove();
                updateModuleNumbers();
            }
        }

        if (e.target.closest('.add-feature-btn')) {
            const btn = e.target.closest('.add-feature-btn');
            const moduleItem = btn.closest('.module-item');
            const featuresList = moduleItem.querySelector('.features-list');
            const idx = moduleItem.querySelector('input[name*="[heading]"]').name.match(/modules\[(\d+)\]/)[1];
            const featureIdx = featuresList.querySelectorAll('.feature-row').length;

            const row = document.createElement('div');
            row.className = 'feature-row d-flex align-items-center gap-2';
            row.style.gap = '8px';
            row.innerHTML = `
                <input type="text" class="field-input flex-grow-1" name="modules[${idx}][features][${featureIdx}]" placeholder="e.g. Real-time sync" style="margin-bottom: 0;">
                <button type="button" class="btn btn-sm remove-feature-btn" style="color: #dc3545; border: 1px solid #dc3545; border-radius: 6px; padding: 2px 8px; background: transparent; white-space: nowrap;">✕</button>
            `;
            featuresList.appendChild(row);
        }

        if (e.target.closest('.remove-feature-btn')) {
            e.target.closest('.feature-row').remove();
        }
    });

    // ── Module edit drawer ────────────────────────────────────────
    const moduleDrawerOverlay = document.getElementById('module-drawer-overlay');

    function openModuleDrawer()  { moduleDrawerOverlay.classList.add('open'); }
    function closeModuleDrawer() { moduleDrawerOverlay.classList.remove('open'); }

    moduleDrawerOverlay.addEventListener('click', e => { if (e.target === moduleDrawerOverlay) closeModuleDrawer(); });
    document.querySelectorAll('.module-drawer-close').forEach(b => b.addEventListener('click', closeModuleDrawer));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModuleDrawer(); });

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.edit-module-btn');
        if (!btn) return;

        const form = document.getElementById('edit-module-form');
        form.action = '/modules/' + btn.dataset.id;

        document.getElementById('em-heading').value     = btn.dataset.heading || '';
        document.getElementById('em-slug').value        = btn.dataset.slug || '';
        document.getElementById('em-description').value = btn.dataset.description || '';

        // Image preview
        const imgPrev = document.getElementById('em-img-preview');
        imgPrev.innerHTML = btn.dataset.image
            ? `<img src="/images/modules/${btn.dataset.image}" alt="Current" class="edap-img-preview">`
            : `<span style="font-size:12px;color:var(--text-muted);">No current image</span>`;

        // Features — rebuild rows
        const featuresList = document.getElementById('em-features-list');
        featuresList.innerHTML = '';
        let features = [];
        try { features = JSON.parse(btn.dataset.features || '[]'); } catch(err) { features = []; }
        features.forEach((f, i) => {
            const row = document.createElement('div');
            row.className = 'feature-row d-flex align-items-center';
            row.style.gap = '8px';
            row.innerHTML = `
                <input type="text" class="field-input flex-grow-1" name="features[${i}]" value="${f.replace(/"/g,'&quot;')}" placeholder="e.g. Real-time sync" style="margin-bottom:0;">
                <button type="button" class="btn btn-sm em-remove-feature" style="color:#dc3545;border:1px solid #dc3545;border-radius:6px;padding:2px 8px;background:transparent;white-space:nowrap;">✕</button>
            `;
            featuresList.appendChild(row);
        });

        openModuleDrawer();
    });

    // Add feature row in edit drawer
    document.getElementById('em-add-feature').addEventListener('click', function () {
        const list = document.getElementById('em-features-list');
        const idx  = list.querySelectorAll('.feature-row').length;
        const row  = document.createElement('div');
        row.className = 'feature-row d-flex align-items-center';
        row.style.gap = '8px';
        row.innerHTML = `
            <input type="text" class="field-input flex-grow-1" name="features[${idx}]" placeholder="e.g. Real-time sync" style="margin-bottom:0;">
            <button type="button" class="btn btn-sm em-remove-feature" style="color:#dc3545;border:1px solid #dc3545;border-radius:6px;padding:2px 8px;background:transparent;white-space:nowrap;">✕</button>
        `;
        list.appendChild(row);
    });

    document.getElementById('em-features-list').addEventListener('click', function (e) {
        if (e.target.closest('.em-remove-feature')) {
            e.target.closest('.feature-row').remove();
        }
    });

    // Auto-slug in edit drawer
    document.getElementById('em-heading').addEventListener('input', function () {
        document.getElementById('em-slug').value = slugify(this.value);
    });
</script>
@endpush
