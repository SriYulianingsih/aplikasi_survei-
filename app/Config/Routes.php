<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Home;
use App\Controllers\Survei;
use App\Controllers\TestimoniController;
use App\Controllers\Admin\Login;
use App\Controllers\Admin\Dashboard;

/**
 * @var RouteCollection $routes
 */

// Halaman utama diarahkan ke survei/beranda
$routes->get('/', 'Survei::index');

// ROUTE SURVEI
$routes->get('survei', 'Survei::index');
$routes->post('survei/submit', 'Survei::submit');

// ROUTE TESTIMONI
$routes->get('testimoni', 'TestimoniController::index');
$routes->post('testimoni/submit', 'TestimoniController::submit');

// ADMIN ROUTE
$routes->group('admin', function($routes){

    // Login & Logout
    $routes->get('login', 'Admin\Login::index');      // Form login
    $routes->post('login', 'Admin\Login::login');     // Proses login
    $routes->get('logout', 'Admin\Login::logout');    // Logout
    
    // Dashboard & menu utama
    $routes->get('dashboard', 'Admin\Dashboard::index', ['filter' => 'adminAuth']);
    $routes->get('statistik', 'Admin\Dashboard::statistik', ['filter' => 'adminAuth']);
    $routes->get('hasil', 'Admin\Dashboard::hasil', ['filter' => 'adminAuth']);
    $routes->get('statistik/export', 'Admin\Dashboard::exportStatistik', ['filter' => 'adminAuth']);

    // ======================
    // Kelola Admin
    // ======================
    $routes->get('kelola-admin', 'Admin\KelolaAdmin::index', ['filter' => 'adminAuth']);
    $routes->post('kelola-admin/update-profile', 'Admin\KelolaAdmin::updateProfile', ['filter' => 'adminAuth']);
    $routes->post('kelola-admin/update-password', 'Admin\KelolaAdmin::updatePassword', ['filter' => 'adminAuth']);

    // CRUD Admin
    $routes->post('kelola-admin/create', 'Admin\KelolaAdmin::create', ['filter' => 'adminAuth']);
    $routes->post('kelola-admin/update/(:num)', 'Admin\KelolaAdmin::update/$1', ['filter' => 'adminAuth']);
    $routes->post('kelola-admin/delete/(:num)', 'Admin\KelolaAdmin::delete/$1', ['filter' => 'adminAuth']);

    // ======================
    // CRUD Survei (khusus admin)
    // ======================
    $routes->get('survei', 'Admin\HasilSurvei::index', ['filter' => 'adminAuth']);  
    $routes->get('survei/show/(:num)', 'Admin\HasilSurvei::show/$1', ['filter' => 'adminAuth']);  
    $routes->post('survei/delete/(:num)', 'Admin\HasilSurvei::delete/$1', ['filter' => 'adminAuth']);
    // Tambahan untuk Download PDF
$routes->get('survei/download-pdf', 'Admin\HasilSurvei::downloadPdf', ['filter' => 'adminAuth']);

    // ======================
    // CRUD Testimoni (khusus admin)
    // ======================
    $routes->get('testimoni', 'Admin\Testimoni::index', ['filter' => 'adminAuth']);          
    $routes->get('testimoni/view/(:num)', 'Admin\Testimoni::view/$1', ['filter' => 'adminAuth']); 
    $routes->post('testimoni/delete/(:num)', 'Admin\Testimoni::delete/$1', ['filter' => 'adminAuth']); 
    $routes->get('testimoni/download-pdf', 'Admin\Testimoni::downloadPdf', ['filter' => 'adminAuth']);

});
