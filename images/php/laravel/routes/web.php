<?php

use App\Http\Controllers\ComentarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\TramiteController;
use App\Http\Controllers\TramiteItemController;
use App\Http\Controllers\Reports\ReportController;
use App\Http\Controllers\SitemapController;

use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\RedirectIfAuthenticated;

Route::redirect('/', '/user/home');
Route::redirect('/home', '/user/home');
Route::get('/test-scheme', function () {
    return request()->isSecure() ? 'HTTPS ✅' : 'HTTP ❌';
});

Route::view('/usuarios/nuevo', 'auth.new-user');
Route::view('/terminos-condiciones', 'util.terminos-condiciones');
Route::view('/mapa-del-sitio', 'util.mapa-del-sitio')->name('mapa-del-sitio');
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::view('/util/icons', 'util.icons');
Route::post('/usuarios/nuevo', [UserController::class, 'createUser']);
Route::get('/usuarios/verificar', [UserController::class, 'viewVerifyEmail']);
Route::post('/usuarios/verificar', action: [UserController::class, 'verifyEmail']);
Route::post('/usuarios/reenviar-verificacion', [UserController::class, 'resendVerification']);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

Route::view('/forgot-password', 'auth.forgot-password');
Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword']);
Route::get('/portafolio', [SolicitudController::class, 'portfolio'])->name('portafolio');

Route::middleware(['auth'])->group(function () {
    Route::get('/documentos/download/{id}', [DocumentoController::class, 'download']);
    Route::get('/documentos/view/{id}', [DocumentoController::class, 'view']);
    
    Route::middleware([CheckRole::class.':USER'])->group(function () {
        Route::get('/user/home', [SolicitudController::class, 'userIndex']);
        Route::get('/user/solicitudes/nueva/{tramite_id}/{vehiculo}/{persona}', [SolicitudController::class, 'nuevaIndex'])->name('user.solicitudes.nueva');
        Route::post('/user/solicitudes/nueva', [SolicitudController::class, 'nuevaPost']);
        Route::get('/user/solicitudes', [SolicitudController::class, 'verUserSolicitudes']);
        Route::get('/user/solicitudes/{id}/ver', [SolicitudController::class, 'verSolicitud']);
        Route::post('/user/solicitudes/{id}/documento', [DocumentoController::class, 'addDocumento']);
        Route::post('/solicitudes', [SolicitudController::class, 'addSolicitud']);
        Route::view('/solicitudes/tutoriales', 'solicitudes.tutoriales');
        Route::post('/solicitudes/{solicitud}/comprobantes-pago', [DocumentoController::class, 'addConstanciasPago']);
    });
    
    Route::middleware([CheckRole::class.':ADMIN'])->group(function () {
        Route::view('/admin/home', 'admin-home');
        Route::get('/solicitudes/pendientes', [SolicitudController::class, 'viewPendientes']);
        Route::get('/solicitudes/consolidadas', [SolicitudController::class, 'viewConsolidadas']);
        Route::get('/solicitudes/rechazadas', [SolicitudController::class, 'viewRechazadas']);
        Route::get('/solicitudes/aceptadas', [SolicitudController::class, 'viewAceptadas']);
        Route::get('/solicitudes/pagadas', [SolicitudController::class, 'viewPagadas']);
        Route::post('/solicitudes/{solicitud}/mail-recibo-pago', [SolicitudController::class, 'mailReciboDePago']);
        Route::post('/solicitudes/{id}/mail-certificado', [SolicitudController::class, 'mailCertificado']);
        Route::post('/solicitudes/{solicitud}/mail-solicitud-completada', [SolicitudController::class, 'mailSolicitudCompletada']);
        Route::post('/solicitudes/{solicitud}/mail-cupl', [SolicitudController::class, 'mailCupl']);
        Route::patch('/solicitudes/{id}', [SolicitudController::class, 'patchFromView']);
        Route::post('/solicitudes/{id}/comentarios', [ComentarioController::class, 'addComentario']);
        Route::get('/solicitudes/{id}/ver', [SolicitudController::class, 'verSolicitud']);
        Route::resource('/tramites', TramiteController::class);
        Route::patch('/tramite_items/{item}', [TramiteItemController::class, 'update']);
        
        // Reports
        Route::get('/admin/reports/master-fees', [ReportController::class, 'exportMasterFees'])->name('reports.master-fees');
        Route::get('/admin/reports/users-summary', [ReportController::class, 'exportUsersSummary'])->name('reports.users-summary');
    });

    Route::middleware([CheckRole::class.':RADICADOR'])->group(function () {
        Route::view('/radicador/home', 'admin-home');
    });

    Route::middleware([CheckRole::class.':ADMIN,RADICADOR'])->group(function () {
        Route::get('/solicitudes/completas', [SolicitudController::class, 'viewCompletas']);
    });
});

Route::middleware([RedirectIfAuthenticated::class])->group(function () {
    Route::view('/login', 'auth.login')->name('login');
});
