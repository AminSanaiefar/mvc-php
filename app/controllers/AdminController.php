<?php

class AdminController {
    public function __construct() {
        AuthMiddleware::requiredLogin();
    }
    public function dashboard() {
        $data = [
            'title' => 'Dashboard Page',
        ];
        render('admin/dashboard', $data, 'layouts/admin_layout');
    }
    public function index() {
        $data = [
            'title' => 'index Page',
            'scripts' => ['dist/js/adminlte.min.js',]
        ];
        render('admin/index', $data, 'layouts/admin_layout');
    }
}