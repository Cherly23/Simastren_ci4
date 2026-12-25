<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');

// Auth
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');
// Registrasi publik ditutup; akun baru hanya dibuat Admin melalui menu User.
$routes->get('register', 'Auth::register');
$routes->get('logout', 'Auth::logout');

// Santri
$routes->get('santri', 'Santri::index');
$routes->get('santri/new', 'Santri::new');
$routes->post('santri', 'Santri::create');
$routes->get('santri/(:segment)/edit', 'Santri::edit/$1');
$routes->get('santri/(:segment)', 'Santri::show/$1');
$routes->put('santri/(:segment)', 'Santri::update/$1');
$routes->delete('santri/(:segment)', 'Santri::delete/$1');

// Ustadz
$routes->get('ustadz', 'Ustadz::index');
$routes->get('ustadz/new', 'Ustadz::new');
$routes->post('ustadz', 'Ustadz::create');
$routes->get('ustadz/(:segment)/edit', 'Ustadz::edit/$1');
$routes->put('ustadz/(:segment)', 'Ustadz::update/$1');
$routes->delete('ustadz/(:segment)', 'Ustadz::delete/$1');

// Kelas
$routes->get('kelas', 'Kelas::index');
$routes->get('kelas/new', 'Kelas::new');
$routes->post('kelas', 'Kelas::create');
$routes->get('kelas/(:segment)/edit', 'Kelas::edit/$1');
$routes->put('kelas/(:segment)', 'Kelas::update/$1');
$routes->delete('kelas/(:segment)', 'Kelas::delete/$1');

// Kitab
$routes->get('kitab', 'Kitab::index');
$routes->get('kitab/new', 'Kitab::new');
$routes->post('kitab', 'Kitab::create');
$routes->get('kitab/(:segment)/edit', 'Kitab::edit/$1');
$routes->put('kitab/(:segment)', 'Kitab::update/$1');
$routes->delete('kitab/(:segment)', 'Kitab::delete/$1');

// Jadwal
$routes->get('jadwal', 'Jadwal::index');
$routes->get('jadwal/print', 'Jadwal::print');
$routes->get('jadwal/export-excel', 'Jadwal::exportExcel');
$routes->get('jadwal/new', 'Jadwal::new');
$routes->post('jadwal', 'Jadwal::create');
$routes->get('jadwal/(:segment)/edit', 'Jadwal::edit/$1');
$routes->put('jadwal/(:segment)', 'Jadwal::update/$1');
$routes->delete('jadwal/(:segment)', 'Jadwal::delete/$1');

// Pengurus
$routes->get('pengurus', 'Pengurus::index');
$routes->get('pengurus/new', 'Pengurus::new');
$routes->post('pengurus', 'Pengurus::create');
$routes->get('pengurus/(:segment)/edit', 'Pengurus::edit/$1');
$routes->put('pengurus/(:segment)', 'Pengurus::update/$1');
$routes->delete('pengurus/(:segment)', 'Pengurus::delete/$1');

// User
$routes->get('user', 'User::index');
$routes->get('user/new', 'User::new');
$routes->post('user', 'User::create');
$routes->get('user/(:segment)/edit', 'User::edit/$1');
$routes->put('user/(:segment)', 'User::update/$1');
$routes->delete('user/(:segment)', 'User::delete/$1');

// Log
$routes->get('log/login', 'Log::login');
$routes->get('log/santri', 'Log::santri');

// Laporan
$routes->get('laporan', 'Laporan::index');
$routes->get('laporan/santri-pdf', 'Laporan::santriPdf');
$routes->get('laporan/santri-excel', 'Laporan::santriExcel');
$routes->get('laporan/print', 'Laporan::print');

// Tentang
$routes->get('tentang', 'Tentang::index');
