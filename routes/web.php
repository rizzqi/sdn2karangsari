<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\PublicArticleController;
use App\Http\Controllers\PublicGalleryController;
use App\Http\Controllers\PublicTeacherController;
use App\Http\Controllers\PublicFacilityController;
use App\Http\Controllers\PublicAnnouncementController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\PublicLegalDocumentController;
use App\Http\Controllers\PublicCurriculumController;
use App\Http\Controllers\PublicExtracurricularController;
use App\Http\Controllers\PublicProgramController;
use App\Http\Controllers\PublicFinanceController;
use App\Http\Controllers\PublicStudentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PpdbPublicController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\HomepageSettingController;
use App\Http\Controllers\Admin\LegalDocumentController;
use App\Http\Controllers\Admin\CurriculumController;
use App\Http\Controllers\Admin\ExtracurricularController;
use App\Http\Controllers\Admin\SchoolProgramController;
use App\Http\Controllers\Admin\SchoolFinanceController;
use App\Http\Controllers\Admin\ClassRoomController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\Ppdb\DashboardController as PpdbDashboardController;
use App\Http\Controllers\Admin\Ppdb\WaveController;
use App\Http\Controllers\Admin\Ppdb\RegistrationController;
use App\Http\Controllers\Admin\Ppdb\DocumentController;
use App\Http\Controllers\Admin\Ppdb\ExportController;
use Illuminate\Support\Facades\Route;

// PUBLIC ROUTES
Route::get('/', HomeController::class)->name('home');

Route::get('/profil', [PublicProfileController::class, 'show'])->name('public.profile');

Route::prefix('berita')->name('public.articles.')->group(function () {
    Route::get('/', [PublicArticleController::class, 'index'])->name('index');
    Route::get('/{article:slug}', [PublicArticleController::class, 'show'])->name('show');
});

Route::prefix('galeri')->name('public.galleries.')->group(function () {
    Route::get('/', [PublicGalleryController::class, 'index'])->name('index');
    Route::get('/{gallery}', [PublicGalleryController::class, 'show'])->name('show');
});

Route::get('/guru-dan-staf', [PublicTeacherController::class, 'index'])->name('public.teachers.index');
Route::get('/fasilitas', [PublicFacilityController::class, 'index'])->name('public.facilities.index');
Route::get('/pengumuman', [PublicAnnouncementController::class, 'index'])->name('public.announcements.index');
Route::get('/halaman/{slug}', [PublicPageController::class, 'show'])->name('public.pages.show');

Route::prefix('hukum-legal')->name('public.legal.')->group(function () {
    Route::get('/', [PublicLegalDocumentController::class, 'index'])->name('index');
    Route::get('/{legalDocument:slug}', [PublicLegalDocumentController::class, 'show'])->name('show');
});

Route::prefix('kurikulum')->name('public.curriculums.')->group(function () {
    Route::get('/', [PublicCurriculumController::class, 'index'])->name('index');
    Route::get('/{curriculum:slug}', [PublicCurriculumController::class, 'show'])->name('show');
});

Route::get('/ekskul', [PublicExtracurricularController::class, 'index'])->name('public.extracurriculars.index');

Route::prefix('program-sekolah')->name('public.programs.')->group(function () {
    Route::get('/', [PublicProgramController::class, 'index'])->name('index');
    Route::get('/{schoolProgram:slug}', [PublicProgramController::class, 'show'])->name('show');
});

Route::prefix('keuangan')->name('public.finances.')->group(function () {
    Route::get('/', [PublicFinanceController::class, 'index'])->name('index');
    Route::get('/{schoolFinance:slug}', [PublicFinanceController::class, 'show'])->name('show');
});

Route::get('/siswa', [PublicStudentController::class, 'index'])->name('public.students.index');

Route::prefix('kontak')->name('public.contact.')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('index');
    Route::post('/', [ContactController::class, 'store'])->name('store');
});

Route::prefix('ppdb')->name('public.ppdb.')->group(function () {
    Route::get('/', [PpdbPublicController::class, 'landing'])->name('landing');
    Route::get('/daftar', [PpdbPublicController::class, 'registerShow'])->name('register.show');
    Route::post('/daftar', [PpdbPublicController::class, 'registerProcess'])->name('register.process');
    Route::post('/reset-daftar', [PpdbPublicController::class, 'resetRegistration'])->name('reset-form');
    Route::get('/cek-status', [PpdbPublicController::class, 'checkStatus'])->name('check-status');
    Route::post('/cek-status', [PpdbPublicController::class, 'checkStatusProcess'])->name('check-status.process');
    Route::get('/status/{registration_number}', [PpdbPublicController::class, 'statusResult'])->name('status.result')->where('registration_number', '.*');
    Route::get('/kartu/{registration_number}', [PpdbPublicController::class, 'card'])->name('card')->where('registration_number', '.*');
});

// ADMIN ROUTES
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('articles', ArticleController::class);
    Route::resource('galleries', GalleryController::class);
    Route::delete('galleries/{gallery}/photos/{photo}', [GalleryController::class, 'destroyPhoto'])->name('galleries.photo.destroy');
    Route::delete('galleries/{gallery}/videos/{video}', [GalleryController::class, 'destroyVideo'])->name('galleries.video.destroy');
    Route::resource('teachers', TeacherController::class);
    Route::resource('facilities', FacilityController::class);
    Route::resource('announcements', AnnouncementController::class);
    Route::resource('pages', PageController::class);

    Route::delete('legal-documents/{legalDocument}/pdf', [LegalDocumentController::class, 'destroyPdf'])->name('legal-documents.destroyPdf');
    Route::resource('legal-documents', LegalDocumentController::class);
    Route::resource('curriculums', CurriculumController::class);
    Route::resource('extracurriculars', ExtracurricularController::class);
    Route::resource('programs', SchoolProgramController::class);
    Route::delete('finances/{finance}/pdf', [SchoolFinanceController::class, 'destroyPdf'])->name('finances.destroyPdf');
    Route::resource('finances', SchoolFinanceController::class);

    Route::resource('classes', ClassRoomController::class);
    Route::get('students/import', [StudentController::class, 'importForm'])->name('students.import.form');
    Route::get('students/template', [StudentController::class, 'downloadTemplate'])->name('students.template');
    Route::post('students/import', [StudentController::class, 'import'])->name('students.import');
    Route::delete('students/destroy-all', [StudentController::class, 'destroyAll'])->name('students.destroyAll');
    Route::resource('students', StudentController::class);

    Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
    Route::post('messages/{message}/read', [MessageController::class, 'markAsRead'])->name('messages.read');
    Route::post('messages/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');
    Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

    // Pengaturan Beranda (Hero Foto, Judul & Deskripsi)
    Route::get('homepage-settings', [HomepageSettingController::class, 'index'])->name('homepage-settings.index');
    Route::put('homepage-settings', [HomepageSettingController::class, 'update'])->name('homepage-settings.update');
    Route::post('homepage-settings/hero-image', [HomepageSettingController::class, 'updateHeroImage'])->name('homepage-settings.update-hero-image');
    Route::delete('homepage-settings/image', [HomepageSettingController::class, 'destroyImage'])->name('homepage-settings.destroy-image');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('settings/test-whatsapp', [SettingController::class, 'testWhatsApp'])->name('settings.test-whatsapp');

    // Pengaturan Akun & Keamanan Admin (Email & Password)
    Route::get('akun', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('akun/profil', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('akun/password', [AccountController::class, 'updatePassword'])->name('account.password.update');

    // PPDB
    Route::prefix('ppdb')->name('ppdb.')->group(function () {
        Route::get('/', [PpdbDashboardController::class, 'index'])->name('dashboard');
        Route::resource('waves', WaveController::class);
        Route::resource('registrations', RegistrationController::class)->only(['index', 'show']);
        Route::post('registrations/{registration}/status', [RegistrationController::class, 'updateStatus'])->name('registrations.updateStatus');
        Route::post('documents/{document}/verify', [DocumentController::class, 'verify'])->name('documents.verify');
        Route::get('export', [ExportController::class, 'index'])->name('export');
        Route::post('export', [ExportController::class, 'export'])->name('export.download');
    });
});

// BREEZE AUTH (login, register, etc)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'super_admin' || auth()->user()->role === 'admin' || auth()->user()->role === 'editor') {
            $redirect = redirect()->route('admin.dashboard');
            if (session('success')) {
                $redirect->with('success', session('success'));
            }
            return $redirect;
        }
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
