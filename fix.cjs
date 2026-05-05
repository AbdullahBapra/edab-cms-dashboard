const fs = require('fs');
const file = 'd:/xampp-new/htdocs/edap-dashboard/edap-cms/resources/views/cms/pages/home-page.blade.php';
let content = fs.readFileSync(file, 'utf8');
const index = content.indexOf("@push('scripts')");
if (index !== -1) {
    const newContent = content.substring(0, index) + `@push('scripts')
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
            const html = \`
                <div class="admin-card mb-4 banner-item" style="animation: riseUp 0.3s ease-out;">
                    <div class="card-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="card-title mb-0" style="font-size: 16px; color: var(--teal-dark);">Banner #\${visualIndex}</h3>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-banner-btn" style="border-radius: 8px;">Remove</button>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Heading <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="banners[\${bannerIndex}][heading]" placeholder="Enter banner heading">
                                </div>
                            </div>
                            
                            <div class="field-group">
                                <label class="field-label">Banner Image <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="banners[\${bannerIndex}][image]" accept="image/png, image/jpeg, image/jpg">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="field-group h-100">
                                <label class="field-label">Description</label>
                                <div class="field-wrap">
                                    <textarea class="field-input" name="banners[\${bannerIndex}][description]" placeholder="Enter banner description" style="height: 142px; resize: none;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            \`;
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
            const html = \`
                <div class="admin-card mb-4 card-item" style="animation: riseUp 0.3s ease-out;">
                    <div class="card-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="card-title mb-0 card-title-text" style="font-size: 16px; color: var(--teal-dark);">Card #\${visualIndex}</h3>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-card-btn" style="border-radius: 8px;">Remove</button>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Heading <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="cards[\${cardIndex}][heading]" placeholder="Enter card heading">
                                </div>
                            </div>

                            <div class="field-group">
                                <label class="field-label">Subheading</label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="cards[\${cardIndex}][subheading]" placeholder="Enter card subheading (optional)">
                                </div>
                            </div>
                            
                            <div class="field-group">
                                <label class="field-label">Icon Image <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="cards[\${cardIndex}][icon]" accept="image/png, image/jpeg, image/jpg, image/svg+xml">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="field-group h-100">
                                <label class="field-label">Description</label>
                                <div class="field-wrap">
                                    <textarea class="field-input" name="cards[\${cardIndex}][description]" placeholder="Enter card description" style="height: 228px; resize: none;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            \`;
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
            const html = \`
                <div class="admin-card mb-4 testimonial-item" style="animation: riseUp 0.3s ease-out;">
                    <div class="card-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="card-title mb-0 testimonial-title-text" style="font-size: 16px; color: var(--teal-dark);">Testimonial #\${visualIndex}</h3>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-testimonial-btn" style="border-radius: 8px;">Remove</button>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">Student Name <span class="text-danger">*</span></label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="testimonials[\${testimonialIndex}][name]" placeholder="Enter name">
                                </div>
                            </div>

                            <div class="field-group">
                                <label class="field-label">Role / Subheading</label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="testimonials[\${testimonialIndex}][role]" placeholder="e.g. Current Student">
                                </div>
                            </div>
                            
                            <div class="field-group">
                                <label class="field-label">Profile Image</label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="testimonials[\${testimonialIndex}][profile_img]" accept="image/png, image/jpeg, image/jpg, image/webp">
                                </div>
                            </div>

                            <div class="field-group">
                                <label class="field-label">City Name</label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="testimonials[\${testimonialIndex}][city_name]" placeholder="e.g. New York">
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="field-group">
                                <label class="field-label">School Name</label>
                                <div class="field-wrap">
                                    <input type="text" class="field-input" name="testimonials[\${testimonialIndex}][school_name]" placeholder="Enter school name">
                                </div>
                            </div>
                            
                            <div class="field-group">
                                <label class="field-label">School Logo</label>
                                <div class="field-wrap">
                                    <input type="file" class="field-input" name="testimonials[\${testimonialIndex}][school_logo]" accept="image/png, image/jpeg, image/jpg, image/webp, image/svg+xml">
                                </div>
                            </div>

                            <div class="field-group h-100">
                                <label class="field-label">Description (Testimonial Text)</label>
                                <div class="field-wrap">
                                    <textarea class="field-input" name="testimonials[\${testimonialIndex}][description]" placeholder="Enter testimonial description..." style="height: 142px; resize: none;"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            \`;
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
</script>
@endpush`;
    fs.writeFileSync(file, newContent, 'utf8');
    console.log('Successfully updated file.');
} else {
    console.log('Could not find @push scripts section.');
}
