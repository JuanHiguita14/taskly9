<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-dark-mode', function () {
    return view('test-dark-mode');
})->name('test.dark-mode');

Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->hasRole('teacher')) {
        return redirect()->route('teacher.dashboard');
    } elseif ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
    
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    // Rutas de Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/preferences', [ProfileController::class, 'updatePreferences'])->name('profile.preferences');
    Route::delete('/profile/photo', [ProfileController::class, 'deleteProfilePhoto'])->name('profile.delete-photo');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Ruta para servir imágenes de perfil
    Route::get('/profile-photo/{filename}', function($filename) {
        $path = storage_path('app/public/profile-photos/' . $filename);
        if (file_exists($path)) {
            return response()->file($path);
        }
        abort(404);
    })->name('profile.photo');
    
    // Rutas de Tareas
    Route::resource('tasks', TaskController::class)->middleware('validate.request');
    Route::patch('/tasks/{task}/toggle-status', [TaskController::class, 'toggleStatus'])->name('tasks.toggle-status');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    
    // Rutas de Proyectos
    Route::resource('projects', ProjectController::class)->middleware('validate.request');
    Route::patch('/projects/{project}/toggle-status', [ProjectController::class, 'toggleStatus'])->name('projects.toggle-status');
    Route::patch('/projects/{project}/update-progress', [ProjectController::class, 'updateProgress'])->name('projects.update-progress');
    
    // Rutas de Cursos
    Route::resource('courses', CourseController::class)->middleware('validate.request');
    
    // Rutas de Recordatorios
    Route::resource('reminders', ReminderController::class)->middleware('validate.request');
    Route::patch('/reminders/{reminder}/toggle-status', [ReminderController::class, 'toggleStatus'])->name('reminders.toggle-status');
    
    // Rutas del Calendario
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/events', [CalendarController::class, 'events'])->name('calendar.events');
    Route::post('/calendar/events', [CalendarController::class, 'store'])->name('calendar.store');
    Route::put('/calendar/events/{event}', [CalendarController::class, 'update'])->name('calendar.update');
    Route::delete('/calendar/events/{event}', [CalendarController::class, 'destroy'])->name('calendar.destroy');
    
    // Rutas de Notificaciones
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/notifications/unread', [NotificationController::class, 'getUnread'])->name('notifications.unread');
    Route::get('/notifications/settings', [NotificationController::class, 'settings'])->name('notifications.settings');
    Route::put('/notifications/settings', [NotificationController::class, 'updateSettings'])->name('notifications.settings.update');
    
    // Rutas de Configuración
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('/settings/general', [SettingsController::class, 'general'])->name('settings.general');
    Route::put('/settings/general', [SettingsController::class, 'updateGeneral'])->name('settings.general.update');
    Route::get('/settings/notifications', [SettingsController::class, 'notifications'])->name('settings.notifications');
    Route::put('/settings/notifications', [SettingsController::class, 'updateNotifications'])->name('settings.notifications.update');
    Route::get('/settings/security', [SettingsController::class, 'security'])->name('settings.security');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password.update');
    Route::get('/settings/profile', [SettingsController::class, 'profile'])->name('settings.profile');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
    Route::post('/settings/preferences', [SettingsController::class, 'updatePreferences'])->name('settings.preferences');
    Route::get('/settings/export-data', [SettingsController::class, 'exportData'])->name('settings.export-data');
    Route::delete('/settings/delete-account', [SettingsController::class, 'deleteAccount'])->name('settings.delete-account');
    
    // Rutas de prueba para notificaciones
    Route::get('/test-notifications', function() {
        return view('test-notifications');
    })->name('test.notifications');

    Route::post('/test/success', function() {
        return redirect()->back()->with('success', '¡Esta es una notificación de éxito!');
    })->name('test.success');

    Route::post('/test/error', function() {
        return redirect()->back()->with('error', '¡Esta es una notificación de error!');
    })->name('test.error');

    Route::post('/test/warning', function () {
        return redirect()->back()->with('warning', '¡Esta es una notificación de advertencia!');
    })->name('test.warning');
});

// Rutas específicas para profesores
Route::middleware(['auth', 'verified', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    Route::get('/students', [TeacherDashboardController::class, 'students'])->name('students');
    Route::get('/tasks', [TeacherDashboardController::class, 'tasks'])->name('tasks');
    Route::get('/projects', [TeacherDashboardController::class, 'projects'])->name('projects');
    Route::get('/grades', [TeacherDashboardController::class, 'grades'])->name('grades');
    Route::get('/analytics', [TeacherDashboardController::class, 'analytics'])->name('analytics');
    Route::get('/assign-students', [TeacherDashboardController::class, 'assignStudents'])->name('assign-students');
    Route::post('/assign-students', [TeacherDashboardController::class, 'storeStudentAssignment'])->name('assign-students.store');
    Route::delete('/assign-students/{assignment}', [TeacherDashboardController::class, 'removeStudentAssignment'])->name('assign-students.remove');
    Route::patch('/assign-students/{assignment}/class-name', [TeacherDashboardController::class, 'updateClassName'])->name('assign-students.update-class-name');
    Route::get('/create-task', [TeacherDashboardController::class, 'createTask'])->name('create-task');
    Route::post('/create-task', [TeacherDashboardController::class, 'storeTask'])->name('create-task.store');
    Route::get('/create-project', [TeacherDashboardController::class, 'createProject'])->name('create-project');
    Route::post('/create-project', [TeacherDashboardController::class, 'storeProject'])->name('create-project.store');
    Route::post('/tasks/{task}/grade', [TeacherDashboardController::class, 'gradeTask'])->name('tasks.grade');
    Route::post('/projects/{project}/grade', [TeacherDashboardController::class, 'gradeProject'])->name('projects.grade');
});

// Rutas específicas para administradores
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::get('/teachers', [AdminDashboardController::class, 'teachers'])->name('teachers');
    Route::post('/users/{user}/assign-role', [AdminDashboardController::class, 'assignRole'])->name('users.assign-role');
    Route::post('/users/{user}/approve', [AdminDashboardController::class, 'approveUser'])->name('users.approve');
    Route::post('/users/{user}/reject', [AdminDashboardController::class, 'rejectUser'])->name('users.reject');
    Route::get('/teachers/create', [AdminDashboardController::class, 'createTeacher'])->name('teachers.create');
    Route::post('/teachers', [AdminDashboardController::class, 'storeTeacher'])->name('teachers.store');
    
    // Rutas adicionales para funcionalidades administrativas
    Route::get('/reports', function() {
        return view('admin.reports');
    })->name('reports');
    
    Route::get('/settings', function() {
        return view('admin.settings');
    })->name('settings');
    
    Route::get('/logs', function() {
        return view('admin.logs');
    })->name('logs');
    
    // Gestión de asignaciones profesor-estudiante
    Route::get('/assignments', [AdminDashboardController::class, 'assignments'])->name('assignments');
    Route::post('/assignments', [AdminDashboardController::class, 'storeAssignment'])->name('assignments.store');
    Route::patch('/assignments/{assignment}/toggle', [AdminDashboardController::class, 'toggleAssignment'])->name('assignments.toggle');
    Route::delete('/assignments/{assignment}', [AdminDashboardController::class, 'destroyAssignment'])->name('assignments.destroy');
});

// Rutas de verificación de email (requieren autenticación pero no verificación)
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');
    
    Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
        $user = \App\Models\User::find($id);
        
        if (!$user) {
            abort(404);
        }
        
        if (!hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            abort(403);
        }
        
        if ($user->hasVerifiedEmail()) {
            return redirect('/dashboard')->with('success', 'Tu email ya está verificado.');
        }
        
        $user->markEmailAsVerified();
        
        return redirect('/dashboard')->with('success', '¡Tu email ha sido verificado exitosamente!');
    })->name('verification.verify');
    
    Route::post('/email/verification-notification', function () {
        $user = auth()->user();
        
        if ($user->hasVerifiedEmail()) {
            return redirect('/dashboard')->with('info', 'Tu email ya está verificado.');
        }
        
        $user->sendEmailVerificationNotification();
        
        return redirect()->back()->with('success', 'Email de verificación enviado.');
    })->name('verification.send');
});

require __DIR__.'/auth.php';
