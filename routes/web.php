<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\ChildDashboardController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorPlanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RewardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Google OAuth
Route::get('auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);

// Selection & Onboarding (Public for Registration)
Route::get('/select-role', [OnboardingController::class, 'showRoleSelection'])->name('selection.role');
Route::post('/select-role', [OnboardingController::class, 'storeRoleSelection'])->name('selection.role.post');

Route::get('/onboarding/doctor', [OnboardingController::class, 'showDoctorForm'])->name('doctor.onboarding');
Route::post('/onboarding/doctor', [OnboardingController::class, 'storeDoctorApplication'])->name('doctor.onboarding.post');

Route::get('/onboarding/parent', [OnboardingController::class, 'showParentForm'])->name('parent.onboarding');
Route::post('/onboarding/parent', [OnboardingController::class, 'storeParentApplication'])->name('parent.onboarding.post');
Route::post('/check-email', [OnboardingController::class, 'checkEmail'])->name('check.email');
Route::post('/check-phone', [OnboardingController::class, 'checkPhone'])->name('check.phone');
Route::post('/check-username', [OnboardingController::class, 'checkUsername'])->name('check.username');

Route::get('/dashboard', function () {
    if (!\Illuminate\Support\Facades\Auth::check()) {
        return redirect()->route('login');
    }

    $role = \Illuminate\Support\Facades\Auth::user()->role;
    // Check if role route exists to avoid infinite loops or errors if role is invalid
    if (in_array($role, ['admin', 'parent', 'doctor'])) {
        return redirect()->route($role . '.dashboard');
    }

    // Fallback or for 'child' if they somehow login via standard auth
    if ($role === 'child') {
        return redirect()->route('child.dashboard');
    }

    abort(403, 'Unauthorized action.');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::patch('/children/{id}/doctor', [AdminController::class, 'updateChildDoctor'])->name('children.update-doctor');
    Route::patch('/children/{id}', [AdminController::class, 'updateChild'])->name('children.update');
    Route::get('/doctors/pending', [AdminController::class, 'pendingDoctors'])->name('doctors.pending');
    Route::post('/doctors/{id}/approve', [AdminController::class, 'approveDoctor'])->name('doctors.approve');
    Route::post('/doctors/{id}/reject', [AdminController::class, 'rejectDoctor'])->name('doctors.reject');

    // Payments
    Route::get('/payments/pending', [AdminController::class, 'pendingPayments'])->name('payments.pending');
    Route::post('/payments/{id}/approve', [AdminController::class, 'approvePayment'])->name('payments.approve');
    Route::post('/payments/{id}/reject', [AdminController::class, 'rejectPayment'])->name('payments.reject');

    // Activities Management
    Route::resource('activities', \App\Http\Controllers\ActivityController::class);

    // Rewards Management
    Route::resource('rewards', \App\Http\Controllers\Admin\RewardManagerController::class);

    // System Settings
    Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
    Route::patch('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');

    Route::get('/settings/email', [\App\Http\Controllers\EmailSettingsController::class, 'index'])->name('settings.email');
    Route::post('/settings/email', [\App\Http\Controllers\EmailSettingsController::class, 'update'])->name('settings.email.update');
    Route::post('/settings/email/test', [\App\Http\Controllers\EmailSettingsController::class, 'sendTestEmail'])->name('settings.email.test');
});

Route::middleware(['auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', [ParentController::class, 'index'])->name('dashboard');
    Route::get('/choose-doctor', [ParentController::class, 'showDoctorSelection'])->name('choose-doctor');
    Route::post('/reassign-doctor', [ParentController::class, 'reassignDoctor'])->name('reassign-doctor');
    Route::get('/child/{id}/progress', [ParentController::class, 'childProgress'])->name('child.progress');
    
    // Manage Children
    Route::get('/child/create', [ParentController::class, 'createChild'])->name('child.create');
    Route::post('/child/store', [ParentController::class, 'storeChild'])->name('child.store');
    Route::get('/child/{id}/edit', [ParentController::class, 'editChild'])->name('child.edit');
    Route::put('/child/{id}/update', [ParentController::class, 'updateChild'])->name('child.update');
    
    // Payments & Billing
    Route::get('/billing', [ParentController::class, 'billing'])->name('billing');
    Route::get('/checkout', [PaymentController::class, 'checkout'])->name('checkout');
    Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
    Route::get('/checkout-all', [ParentController::class, 'checkoutAll'])->name('payment.checkoutAll');
    
    // Reports
    Route::get('/child/{id}/report', [ReportController::class, 'generateForParent'])->name('child.report');
});

Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'index'])->name('dashboard');
    Route::post('/patients/{id}/approve', [DoctorController::class, 'approvePatient'])->name('patients.approve');
    Route::post('/patients/{id}/reject', [DoctorController::class, 'rejectPatient'])->name('patients.reject');
    Route::post('/patients/{id}/update-plan', [DoctorController::class, 'updatePlan'])->name('patients.update-plan');
    Route::get('/patients/{id}/history', [DoctorController::class, 'patientHistory'])->name('patients.history');
    
    // Treatment Plans
    Route::post('/patients/{id}/treatment-plan', [DoctorPlanController::class, 'storeOrUpdate'])->name('patients.treatment-plan.store');
    
    // Quiz Management
    Route::resource('quizzes', \App\Http\Controllers\Doctor\QuizBuilderController::class);
    Route::post('quizzes/{quiz}/questions', [\App\Http\Controllers\Doctor\QuizBuilderController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::delete('questions/{question}', [\App\Http\Controllers\Doctor\QuizBuilderController::class, 'destroyQuestion'])->name('questions.destroy');
    
    // Reports
    Route::get('/patients/{id}/report', [ReportController::class, 'generateForDoctor'])->name('patients.report');
});

Route::prefix('child')->name('child.')->group(function () {
    // Public child routes (no auth required)
    Route::get('/login', [ChildController::class, 'loginForm'])->name('login');
    Route::post('/login', [ChildController::class, 'login'])->name('login.post');
    Route::post('/logout', [ChildController::class, 'logout'])->name('logout');

    // Protected child routes
    Route::middleware('child.auth')->group(function () {
        Route::get('/dashboard', [ChildDashboardController::class, 'index'])->name('dashboard');
        
        // Subscription Notification Route
        Route::get('/subscription-required', function() {
            return view('child.subscription-required');
        })->name('subscription.required');

        // Rewards System (Always Accessible)
        Route::get('/rewards', [RewardController::class, 'index'])->name('rewards');
        Route::post('/rewards/{id}/redeem', [RewardController::class, 'redeem'])->name('rewards.redeem');

        // Activity Flows (Requires Active Subscription)
        Route::middleware('child.subscribed')->group(function () {
            Route::get('/game/{id}', [GameController::class, 'show'])->name('game.show');
            Route::post('/game/{id}/finish', [GameController::class, 'finish'])->name('game.finish');

            Route::get('/video/{id}', [VideoController::class, 'show'])->name('video.show');
            Route::post('/video/{id}/finish', [VideoController::class, 'finish'])->name('video.finish');

            Route::get('/quiz/{id}', [QuizController::class, 'show'])->name('quiz.show');
            Route::post('/quiz/{id}/submit', [QuizController::class, 'submit'])->name('quiz.submit');
        });
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Messaging
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{id}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

require __DIR__ . '/auth.php';
