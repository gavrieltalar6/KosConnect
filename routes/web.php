<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pemilik\DashboardController as PemilikDashboardController;
use App\Http\Controllers\Pengurus\DashboardController as PengurusDashboardController;
use App\Http\Controllers\Penghuni\DashboardController as PenghuniDashboardController;
use App\Http\Controllers\Pengurus\PaymentController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\TelegramWebhookController;
use App\Http\Controllers\Penghuni\InvoiceController as PenghuniInvoiceController;

// Redirect halaman utama (/) ke halaman login
Route::redirect('/', '/login');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/session-check', [AuthController::class, 'sessionStatus'])->name('session.status');

Route::middleware(['role:pemilik,pengurus'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('invoices', [\App\Http\Controllers\Pemilik\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('invoices/create', [\App\Http\Controllers\Pemilik\InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('invoices', [\App\Http\Controllers\Pemilik\InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('invoices/{invoice}/payment', [PaymentController::class, 'create'])->name('invoices.payment.create');
    Route::post('invoices/{invoice}/payment', [PaymentController::class, 'store'])->name('invoices.payment.store');

    // Manajemen Penghuni (Pemilik & Pengurus dapat melihat, membuat akun penghuni, dan mengubah data)
    Route::resource('tenants', \App\Http\Controllers\Pemilik\TenantController::class)->except(['destroy']);
    Route::put('tenants/{tenant}/deactivate', [\App\Http\Controllers\Pemilik\TenantController::class, 'deactivate'])->name('tenants.deactivate');
    Route::put('tenants/{tenant}/activate', [\App\Http\Controllers\Pemilik\TenantController::class, 'activate'])->name('tenants.activate');
});

// Webhook Notification dari Midtrans (di luar middleware role; CSRF dikecualikan di bootstrap/app.php)
Route::post('/midtrans/notification', [MidtransNotificationController::class, 'handle'])->name('midtrans.notification');

// Webhook bot Telegram (CSRF dikecualikan di bootstrap/app.php; diverifikasi lewat secret header)
Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handle'])->name('telegram.webhook');

Route::middleware(['role:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/dashboard', PemilikDashboardController::class)->name('dashboard');
    Route::get('/damage-reports', [\App\Http\Controllers\Pemilik\DamageReportController::class, 'index'])->name('damage_reports.index');
    Route::get('/reminders', [\App\Http\Controllers\Pengurus\ReminderController::class, 'index'])->name('reminders.index');
    Route::resource('rooms', \App\Http\Controllers\Pemilik\RoomController::class)->except(['show']);

    // Hapus penghuni (eksklusif pemilik)
    Route::delete('tenants/{tenant}', [\App\Http\Controllers\Pemilik\TenantController::class, 'destroy'])->name('tenants.destroy');

    // Laporan Kebersihan (Pemilik)
    Route::get('/cleaning-reports', [\App\Http\Controllers\Pemilik\CleaningReportController::class, 'index'])->name('cleaning_reports.index');

    // Manajemen Pengurus (Eksklusif Pemilik)
    Route::resource('pengurus', \App\Http\Controllers\Pemilik\PengurusController::class)
        ->parameters(['pengurus' => 'user'])
        ->except(['show']);
    Route::put('pengurus/{user}/deactivate', [\App\Http\Controllers\Pemilik\PengurusController::class, 'deactivate'])->name('pengurus.deactivate');
    Route::put('pengurus/{user}/activate', [\App\Http\Controllers\Pemilik\PengurusController::class, 'activate'])->name('pengurus.activate');

    // Profil Pemilik & Tautan Telegram
    Route::get('/profile', [\App\Http\Controllers\Pemilik\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Pemilik\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/telegram/disconnect', [\App\Http\Controllers\Pemilik\ProfileController::class, 'disconnectTelegram'])->name('profile.telegram.disconnect');

    // Kelola Data (Pembersihan Log)
    Route::get('/data-management', [\App\Http\Controllers\Pemilik\DataManagementController::class, 'index'])->name('data_management.index');
    Route::delete('/data-management/logs', [\App\Http\Controllers\Pemilik\DataManagementController::class, 'destroyLogs'])->name('data_management.destroy_logs');
});

Route::middleware(['role:pengurus'])->prefix('pengurus')->name('pengurus.')->group(function () {
    Route::get('/dashboard', PengurusDashboardController::class)->name('dashboard');
    Route::get('/cleaning', [\App\Http\Controllers\Pengurus\CleaningReviewController::class, 'index'])->name('cleaning.index');
    Route::get('/cleaning/report', [\App\Http\Controllers\Pengurus\CleaningReviewController::class, 'report'])->name('cleaning.report');
    Route::put('/cleaning/{schedule}', [\App\Http\Controllers\Pengurus\CleaningReviewController::class, 'update'])->name('cleaning.update');
    Route::post('/cleaning/{schedule}/done', [\App\Http\Controllers\Pengurus\CleaningReviewController::class, 'markAsDone'])->name('cleaning.markAsDone');

    Route::get('/damage-reports', [\App\Http\Controllers\Pengurus\DamageReportController::class, 'index'])->name('damage_reports.index');
    Route::get('/damage-reports/history', [\App\Http\Controllers\Pengurus\DamageReportController::class, 'history'])->name('damage_reports.history');
    Route::put('/damage-reports/{report}', [\App\Http\Controllers\Pengurus\DamageReportController::class, 'update'])->name('damage_reports.update');

    // Profil Pengurus
    Route::get('/profile', [\App\Http\Controllers\Pengurus\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Pengurus\ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['role:pemilik,pengurus'])->prefix('pengurus')->name('pengurus.')->group(function () {
    // Pengingat Iuran (Auto Reminder) - diakses oleh pemilik dan pengurus
    Route::get('/reminders', [\App\Http\Controllers\Pengurus\ReminderController::class, 'index'])->name('reminders.index');
    Route::patch('/reminders/{tenant}/toggle', [\App\Http\Controllers\Pengurus\ReminderController::class, 'toggle'])->name('reminders.toggle');
    Route::post('/reminders/{tenant}/send', [\App\Http\Controllers\Pengurus\ReminderController::class, 'sendManual'])->name('reminders.send');

    // Ajuan Pindah Kamar (diakses oleh pemilik dan pengurus)
    Route::get('/transfers', [\App\Http\Controllers\Pengurus\RoomTransferController::class, 'index'])->name('transfers.index');
    Route::put('/transfers/{transfer}/approve', [\App\Http\Controllers\Pengurus\RoomTransferController::class, 'approve'])->name('transfers.approve');
    Route::put('/transfers/{transfer}/reject', [\App\Http\Controllers\Pengurus\RoomTransferController::class, 'reject'])->name('transfers.reject');
});

// Bantuan Reset Password - diakses oleh pemilik dan pengurus
Route::middleware(['role:pemilik,pengurus'])->prefix('password-resets')->name('password_resets.')->group(function () {
    Route::get('/', [\App\Http\Controllers\PasswordResetController::class, 'index'])->name('index');
    Route::get('/{user}/edit', [\App\Http\Controllers\PasswordResetController::class, 'edit'])->name('edit');
    Route::put('/{user}', [\App\Http\Controllers\PasswordResetController::class, 'update'])->name('update');
});

Route::middleware(['role:penghuni'])->prefix('penghuni')->name('penghuni.')->group(function () {
    Route::get('/dashboard', PenghuniDashboardController::class)->name('dashboard');
    Route::get('/invoices', [PenghuniInvoiceController::class, 'index'])->name('invoices.index');

    // Pengingat Iuran (hubungkan Telegram & saklar on/off)
    Route::get('/reminders', [\App\Http\Controllers\Penghuni\ReminderController::class, 'index'])->name('reminders.index');
    Route::patch('/reminders/toggle', [\App\Http\Controllers\Penghuni\ReminderController::class, 'toggle'])->name('reminders.toggle');
    Route::delete('/reminders/telegram/disconnect', [\App\Http\Controllers\Penghuni\ReminderController::class, 'disconnectTelegram'])->name('reminders.telegram.disconnect');
    Route::post('/invoices/{invoice}/snap-token', [PenghuniInvoiceController::class, 'snapToken'])->name('invoices.snap-token');
    Route::get('/cleaning', [\App\Http\Controllers\Penghuni\CleaningScheduleController::class, 'index'])->name('cleaning.index');
    Route::get('/cleaning/report', [\App\Http\Controllers\Penghuni\CleaningScheduleController::class, 'report'])->name('cleaning.report');
    Route::get('/cleaning/create', [\App\Http\Controllers\Penghuni\CleaningScheduleController::class, 'create'])->name('cleaning.create');
    Route::post('/cleaning', [\App\Http\Controllers\Penghuni\CleaningScheduleController::class, 'store'])->name('cleaning.store');
    Route::get('/cleaning/{schedule}/edit', [\App\Http\Controllers\Penghuni\CleaningScheduleController::class, 'edit'])->name('cleaning.edit');
    Route::put('/cleaning/{schedule}', [\App\Http\Controllers\Penghuni\CleaningScheduleController::class, 'update'])->name('cleaning.update');
    Route::delete('/cleaning/{schedule}', [\App\Http\Controllers\Penghuni\CleaningScheduleController::class, 'destroy'])->name('cleaning.destroy');

    Route::get('/damage-reports', [\App\Http\Controllers\Penghuni\DamageReportController::class, 'index'])->name('damage_reports.index');
    Route::get('/damage-reports/create', [\App\Http\Controllers\Penghuni\DamageReportController::class, 'create'])->name('damage_reports.create');
    Route::post('/damage-reports', [\App\Http\Controllers\Penghuni\DamageReportController::class, 'store'])->name('damage_reports.store');
    Route::patch('/damage-reports/{report}/cancel', [\App\Http\Controllers\Penghuni\DamageReportController::class, 'cancel'])->name('damage_reports.cancel');

    // Ajuan Pindah Kamar
    Route::get('/transfers', [\App\Http\Controllers\Penghuni\RoomTransferController::class, 'index'])->name('transfers.index');
    Route::post('/transfers', [\App\Http\Controllers\Penghuni\RoomTransferController::class, 'store'])->name('transfers.store');
    Route::delete('/transfers/{transfer}', [\App\Http\Controllers\Penghuni\RoomTransferController::class, 'cancel'])->name('transfers.cancel');

    // Profil Penghuni
    Route::get('/profile', [\App\Http\Controllers\Penghuni\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Penghuni\ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/penghuni', function () {
    return redirect()->route('penghuni.dashboard');
});