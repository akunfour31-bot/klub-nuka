<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Member\DashboardController as MemberDashboard;
use App\Http\Controllers\Member\TrendController;
use App\Http\Controllers\Member\HistoryController;
use App\Http\Controllers\Member\ProfileController;
use App\Http\Controllers\Member\ReportController;
use App\Http\Controllers\Member\NewsController       as MemberNews;
use App\Http\Controllers\Member\QuestionnaireController as MemberQuestionnaire;
use App\Http\Controllers\Coach\DashboardController   as CoachDashboard;
use App\Http\Controllers\Coach\MemberController;
use App\Http\Controllers\Coach\HealthMetricController;
use App\Http\Controllers\Coach\ReportController      as CoachReport;
use App\Http\Controllers\Coach\PdfController;
use App\Http\Controllers\Coach\NewsController        as CoachNews;
use App\Http\Controllers\Coach\QuestionnaireController as CoachQuestionnaire;
use App\Http\Controllers\Coach\ProfileController as CoachProfile;
use App\Http\Controllers\MessageController;

/* ── PUBLIC ─────────────────────────────────────────────── */
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isCoach()
            ? redirect()->route('coach.dashboard')
            : redirect()->route('member.dashboard');
    }
    return view('landing');
})->name('home');

Route::get('/animations-demo', function () {
    return view('animations-demo');
})->name('animations.demo');

/* ── AUTH ───────────────────────────────────────────────── */
Route::middleware('guest')->group(function () {
    Route::get('/login',     [LoginController::class,    'showForm'])->name('login');
    Route::post('/login',    [LoginController::class,    'login']);
    Route::get('/register',  [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});
Route::post('/logout', [LoginController::class, 'logout'])
     ->middleware('auth')->name('logout');

/* ── MEMBER AREA ────────────────────────────────────────── */
Route::middleware(['auth', 'role:member'])
     ->prefix('member')->name('member.')
     ->group(function () {
         Route::get('/dashboard',           [MemberDashboard::class,   'index'])->name('dashboard');
         Route::get('/trend',               [TrendController::class,    'index'])->name('trend');
         Route::get('/history',             [HistoryController::class,  'index'])->name('history');
         Route::get('/profile',             [ProfileController::class,  'edit'])->name('profile.edit');
         Route::put('/profile',             [ProfileController::class,  'update'])->name('profile.update');
         Route::put('/profile/password',    [ProfileController::class,  'updatePassword'])->name('profile.password');
         Route::get('/report',              [ReportController::class,   'index'])->name('report');
         Route::get('/report/generate',     [ReportController::class,   'generate'])->name('report.generate');
         Route::get('/news',                [MemberNews::class,         'index'])->name('news.index');
         Route::get('/news/{news:slug}',    [MemberNews::class,         'show'])->name('news.show');

         // Kuesioner
         Route::get('/questionnaires',
                     [MemberQuestionnaire::class, 'index'])->name('questionnaires.index');
         Route::get('/questionnaires/{questionnaire}/fill',
                     [MemberQuestionnaire::class, 'fill'])->name('questionnaires.fill');
         Route::post('/questionnaires/{questionnaire}/submit',
                     [MemberQuestionnaire::class, 'submit'])->name('questionnaires.submit');
         Route::get('/questionnaires/response/{response}',
                     [MemberQuestionnaire::class, 'response'])->name('questionnaires.response');
     });

/* ── COACH AREA ─────────────────────────────────────────── */
Route::middleware(['auth', 'role:coach'])
     ->prefix('coach')->name('coach.')
     ->group(function () {
         Route::get('/dashboard',                   [CoachDashboard::class,    'index'])->name('dashboard');
         Route::get('/members',                     [MemberController::class,  'index'])->name('members.index');
         Route::get('/members/{user}',              [MemberController::class,  'show'])->name('members.show');
         Route::get('/members/{user}/edit',         [MemberController::class,  'edit'])->name('members.edit');
         Route::put('/members/{user}',              [MemberController::class,  'update'])->name('members.update');
         Route::delete('/members/{user}',           [MemberController::class,  'destroy'])->name('members.destroy');
         Route::get('/members/{user}/report',       [PdfController::class,     'generate'])->name('members.report');
         Route::get('/metrics/create',              [HealthMetricController::class, 'create'])->name('metrics.create');
         Route::post('/metrics',                    [HealthMetricController::class, 'store'])->name('metrics.store');
         Route::delete('/metrics/{healthMetric}',   [HealthMetricController::class, 'destroy'])->name('metrics.destroy');
         Route::get('/report',                      [CoachReport::class,       'index'])->name('report');
         Route::get('/news',                        [CoachNews::class,         'index'])->name('news.index');
         Route::get('/news/create',                 [CoachNews::class,         'create'])->name('news.create');
         Route::post('/news',                       [CoachNews::class,         'store'])->name('news.store');
         Route::get('/news/{news}/edit',            [CoachNews::class,         'edit'])->name('news.edit');
         Route::put('/news/{news}',                 [CoachNews::class,         'update'])->name('news.update');
         Route::delete('/news/{news}',              [CoachNews::class,         'destroy'])->name('news.destroy');
         Route::patch('/news/{news}/toggle',        [CoachNews::class,         'toggle'])->name('news.toggle');
        Route::get('/profile',                    [CoachProfile::class,      'edit'])->name('profile.edit');
        Route::put('/profile',                    [CoachProfile::class,      'update'])->name('profile.update');
        Route::put('/profile/password',           [CoachProfile::class,      'updatePassword'])->name('profile.password');

         // Kuesioner
         Route::get('/questionnaires',
                     [CoachQuestionnaire::class, 'index'])->name('questionnaires.index');
         Route::get('/questionnaires/create',
                     [CoachQuestionnaire::class, 'create'])->name('questionnaires.create');
         Route::post('/questionnaires',
                     [CoachQuestionnaire::class, 'store'])->name('questionnaires.store');
         Route::get('/questionnaires/{questionnaire}/results',
                     [CoachQuestionnaire::class, 'results'])->name('questionnaires.results');
         Route::patch('/questionnaires/{questionnaire}/toggle',
                      [CoachQuestionnaire::class, 'toggle'])->name('questionnaires.toggle');
         Route::delete('/questionnaires/{questionnaire}',
                       [CoachQuestionnaire::class, 'destroy'])->name('questionnaires.destroy');
     });

/* ── MESSAGING (Both Member & Coach) ────────────────────── */
Route::middleware('auth')
     ->prefix('messages')->name('messages.')
     ->group(function () {
         Route::get('/',                    [MessageController::class, 'inbox'])->name('inbox');
         Route::get('/user/{user}',         [MessageController::class, 'show'])->name('show');
         Route::post('/user/{user}',        [MessageController::class, 'store'])->name('store');
         
         // API Routes untuk AJAX
         Route::get('/api/unread-count',    [MessageController::class, 'getUnreadCount'])->name('unread-count');
         Route::get('/api/recent',          [MessageController::class, 'getRecentConversations'])->name('recent');
     });