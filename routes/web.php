<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PersonalTrainingController;
use App\Http\Controllers\TrainerPlanController;
use App\Http\Controllers\TrainerPDFPlanController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\MemberManagementController;
use App\Http\Controllers\TrainerAttendanceController;

// ------------------- PUBLIC -------------------
Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::view('/about', 'about')->name('about');
Route::get('/home', [AuthController::class, 'home'])->name('home');

// ------------------- CONTACT -------------------
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact');
Route::post('/contact', [ContactController::class, 'submitForm'])->name('contact.submit');
Route::get('/admin/contact-messages', [ContactController::class, 'viewMessages'])->name('admin.contact.messages');

// ------------------- ADMIN -------------------
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Plans
    Route::get('/plans', [AdminController::class, 'plans'])->name('admin.plans');
    Route::post('/plans', [AdminController::class, 'storePlan'])->name('admin.plans.store');
    Route::put('/plans/{id}', [AdminController::class, 'updatePlan'])->name('admin.plans.update');
    Route::delete('/plans/{id}', [AdminController::class, 'deletePlan'])->name('admin.plans.delete');

    // Sessions
    Route::get('/sessions', [SessionController::class, 'index'])->name('admin.sessions');
    Route::get('/sessions/create', [SessionController::class, 'create'])->name('admin.sessions.create');
    Route::post('/sessions', [SessionController::class, 'store'])->name('admin.sessions.store');
    Route::get('/sessions/{session}/edit', [SessionController::class, 'edit'])->name('admin.sessions.edit');
    Route::put('/sessions/{session}', [SessionController::class, 'update'])->name('admin.sessions.update');
    Route::delete('/sessions/{session}', [SessionController::class, 'destroy'])->name('admin.sessions.destroy');

    // Memberships & Attendance
    Route::get('/memberships', [AdminController::class, 'memberships'])->name('admin.memberships');
    Route::delete('/memberships/{id}', [AdminController::class, 'deleteMembership'])->name('admin.memberships.delete');
    Route::get('/attendance', [AttendanceController::class, 'adminIndex'])->name('admin.attendance');
    Route::get('/attendance/{sessionId}', [AttendanceController::class, 'viewSessionAttendance'])->name('admin.attendance.view');

    // Trainers
    Route::get('/trainers', [AdminController::class, 'showTrainers'])->name('admin.trainers');
    Route::get('/admin/trainers/add', [AdminController::class, 'addTrainer'])->name('admin.trainers.add');
    Route::post('/admin/trainers/store', [AdminController::class, 'storeTrainer'])->name('admin.trainers.store');
    Route::delete('/trainers/{id}', [AdminController::class, 'deleteTrainer'])->name('admin.trainers.delete');
    Route::patch('/admin/trainers/{id}/toggle-status', [AdminController::class, 'toggleTrainerStatus'])->name('admin.trainers.toggleStatus');

    // ✅ Trainer Attendance (Admin View)
     Route::get('/trainer-attendance', [TrainerAttendanceController::class, 'adminIndex'])->name('admin.trainerAttendance');
    
});

// ------------------- TRAINER -------------------
Route::prefix('trainer')->group(function () {
    Route::get('/dashboard', [TrainerController::class, 'dashboard'])->name('trainer.dashboard');
    Route::get('/sessions', [TrainerController::class, 'mySessions'])->name('trainer.sessions');
    Route::get('/session/{id}/attendance', [AttendanceController::class, 'sessionAttendance'])->name('trainer.session.attendance');
    Route::post('/session/{id}/attendance', [AttendanceController::class, 'mark'])->name('trainer.session.attendance.mark');
    Route::get('/profile', [TrainerController::class, 'profile'])->name('trainer.profile');
    Route::post('/profile', [TrainerController::class, 'saveProfile'])->name('trainer.profile.save');
    Route::get('/performance', [TrainerController::class, 'performanceReport'])->name('trainer.performance');

    // ✅ Trainer Attendance (Trainer)
    Route::get('/attendance', [TrainerAttendanceController::class, 'myAttendance'])->name('trainer.attendance');
    Route::post('/attendance/mark', [TrainerAttendanceController::class, 'markToday'])->name('trainer.attendance.mark');
});

// ------------------- MEMBER -------------------
Route::prefix('member')->group(function () {
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('member.dashboard');
    Route::get('/plans', [MemberController::class, 'plans'])->name('member.plans');
    Route::get('/plans/join/{id}', [MemberController::class, 'joinPlan'])->name('member.plans.join');
    Route::get('/profile', [MemberController::class, 'profile'])->name('member.profile');
    Route::post('/profile', [MemberController::class, 'updateProfile'])->name('member.profile.update');
    Route::get('/attendance', [AttendanceController::class, 'memberAttendance'])->name('member.attendance');


    Route::get('/services', function () {
        return view('member.services');
    })->name('member.services');
});

// ------------------- TRAINER WORKOUT / DIET PLANS -------------------
Route::get('/trainer/trainer-plans', [TrainerPlanController::class, 'index'])->name('trainer.trainer_plans.index');
Route::get('/trainer/trainer-plans/create', [TrainerPlanController::class, 'create'])->name('trainer.trainer_plans.create');
Route::post('/trainer/trainer-plans/store', [TrainerPlanController::class, 'store'])->name('trainer.trainer_plans.store');

// ------------------- MEMBER VIEW TRAINER PLANS -------------------
Route::get('/member/trainer-plans', [TrainerPlanController::class, 'memberPlans'])->name('member.trainer_plans.index');

// ------------------- EMAIL -------------------
Route::get('/admin/send-mail', [AdminController::class, 'showMailForm'])->name('admin.showMailForm');
Route::post('/admin/send-mail', [AdminController::class, 'sendWelcomeMail'])->name('admin.sendWelcomeMail');

// ------------------- TRAINER PDF PLANS -------------------
Route::get('/trainer/pdf-plans', [TrainerPDFPlanController::class, 'index'])->name('trainer_pdf_plans.index');
Route::get('/trainer/pdf-plans/create', [TrainerPDFPlanController::class, 'create'])->name('trainer_pdf_plans.create');
Route::post('/trainer/pdf-plans/store', [TrainerPDFPlanController::class, 'store'])->name('trainer_pdf_plans.store');

// ------------------- PASSWORD RESET -------------------
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{email}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');

// ------------------- MEMBERS MANAGEMENT -------------------
Route::get('/admin/members', [MemberManagementController::class, 'adminIndex'])->name('admin.members');
Route::get('/admin/members/{id}', [MemberManagementController::class, 'show'])->name('admin.member.details');
Route::delete('/admin/members/{id}', [MemberManagementController::class, 'destroy'])->name('admin.members.destroy');
Route::patch('/admin/members/{id}/toggle-status', [MemberManagementController::class, 'toggleStatus'])->name('admin.members.toggleStatus');

Route::middleware('auth')->group(function () {
    Route::get('/admin/broadcast', [AdminController::class, 'showBroadcastPanel'])->name('admin.broadcast');
    Route::post('/admin/broadcast', [AdminController::class, 'sendBroadcast'])->name('admin.broadcast.send');
});
