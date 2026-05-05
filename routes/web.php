<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StorySectionController;
use App\Http\Controllers\MissionVisionCardController;
use App\Http\Controllers\CoreLeadershipController;
use App\Http\Controllers\CoreTeamMemberController;

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $bannerCount      = \App\Models\Banner::count();
        $cardCount        = \App\Models\ChoiceCard::count();
        $testimonialCount = \App\Models\Testimonial::count();
        $moduleCount      = \App\Models\Module::count();

        $recentContent = collect()
            ->merge(\App\Models\Banner::latest()->take(4)->get()->map(fn($b) => [
                'type' => 'Banner', 'color' => 'teal',
                'title' => $b->heading, 'date' => $b->created_at,
                'url'  => route('admin.home-page'),
            ]))
            ->merge(\App\Models\ChoiceCard::latest()->take(4)->get()->map(fn($c) => [
                'type' => 'Choice Card', 'color' => 'navy',
                'title' => $c->heading, 'date' => $c->created_at,
                'url'  => route('admin.home-page'),
            ]))
            ->merge(\App\Models\Testimonial::latest()->take(4)->get()->map(fn($t) => [
                'type' => 'Testimonial', 'color' => 'green',
                'title' => $t->name, 'date' => $t->created_at,
                'url'  => route('admin.home-page'),
            ]))
            ->merge(\App\Models\Module::latest()->take(4)->get()->map(fn($m) => [
                'type' => 'Module', 'color' => 'purple',
                'title' => $m->heading, 'date' => $m->created_at,
                'url'  => route('admin.modules'),
            ]))
            ->sortByDesc('date')
            ->take(8)
            ->values();

        return view('cms.dashboard', compact(
            'bannerCount', 'cardCount', 'testimonialCount', 'moduleCount', 'recentContent'
        ));
    })->name('dashboard');

    Route::get('/dashboard/settings', [SettingController::class, 'index'])->name('admin.settings');
    Route::post('/dashboard/settings', [SettingController::class, 'update'])->name('admin.settings.update');

    Route::get('/dashboard/modules', function () {
        $modules = \App\Models\Module::latest()->get();
        return view('cms.pages.modules', compact('modules'));
    })->name('admin.modules');

    Route::get('/dashboard/home-page', function () {
        $banners = \App\Models\Banner::latest()->get();
        $choiceCards = \App\Models\ChoiceCard::latest()->get();
        $testimonials = \App\Models\Testimonial::latest()->get();
        return view('cms.pages.home-page', compact('banners', 'choiceCards', 'testimonials'));
    })->name('admin.home-page');

    Route::get('/dashboard/story-page', function () {
        $story        = \App\Models\StorySection::instance();
        $mvCards      = \App\Models\MissionVisionCard::latest()->get();
        $leaders      = \App\Models\CoreLeadership::latest()->get();
        $teamMembers  = \App\Models\CoreTeamMember::latest()->get();
        return view('cms.pages.story-page', compact('story', 'mvCards', 'leaders', 'teamMembers'));
    })->name('admin.story-page');

    Route::post('/dashboard/story-section', [StorySectionController::class, 'update'])->name('story-section.update');
});

Route::post('/banners/store', [BannerController::class, 'store'])->name('banners.store');
Route::put('/banners/{banner}', [BannerController::class, 'update'])->name('banners.update');
Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');

Route::post('/choice-cards/store', [\App\Http\Controllers\ChoiceCardController::class, 'store'])->name('choice-cards.store');
Route::put('/choice-cards/{card}', [\App\Http\Controllers\ChoiceCardController::class, 'update'])->name('choice-cards.update');
Route::delete('/choice-cards/{card}', [\App\Http\Controllers\ChoiceCardController::class, 'destroy'])->name('choice-cards.destroy');

Route::post('/testimonials/store', [\App\Http\Controllers\TestimonialController::class, 'store'])->name('testimonials.store');
Route::put('/testimonials/{testimonial}', [\App\Http\Controllers\TestimonialController::class, 'update'])->name('testimonials.update');
Route::delete('/testimonials/{testimonial}', [\App\Http\Controllers\TestimonialController::class, 'destroy'])->name('testimonials.destroy');

Route::post('/modules/store', [ModuleController::class, 'store'])->name('modules.store');
Route::put('/modules/{module}', [ModuleController::class, 'update'])->name('modules.update');
Route::delete('/modules/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');

Route::post('/mission-vision-cards/store', [MissionVisionCardController::class, 'store'])->name('mv-cards.store');
Route::put('/mission-vision-cards/{missionVisionCard}', [MissionVisionCardController::class, 'update'])->name('mv-cards.update');
Route::delete('/mission-vision-cards/{missionVisionCard}', [MissionVisionCardController::class, 'destroy'])->name('mv-cards.destroy');

Route::post('/core-leaderships/store', [CoreLeadershipController::class, 'store'])->name('core-leaderships.store');
Route::put('/core-leaderships/{coreLeadership}', [CoreLeadershipController::class, 'update'])->name('core-leaderships.update');
Route::delete('/core-leaderships/{coreLeadership}', [CoreLeadershipController::class, 'destroy'])->name('core-leaderships.destroy');

Route::post('/core-team-members/store', [CoreTeamMemberController::class, 'store'])->name('core-team-members.store');
Route::put('/core-team-members/{coreTeamMember}', [CoreTeamMemberController::class, 'update'])->name('core-team-members.update');
Route::delete('/core-team-members/{coreTeamMember}', [CoreTeamMemberController::class, 'destroy'])->name('core-team-members.destroy');