<?php

// GET Methods =>
Router::get('/' , 'HomeController@index')->name('home');
Router::get('/about' , 'HomeController@about')->name('about');
Router::get('/contact' , 'HomeController@contact')->name('contact');
Router::get('/user/register' , 'UsersController@showRegisterForm')->name('register');
Router::get('/user/login' , 'UsersController@showLoginForm')->name('login');
Router::get('/admin/dashboard' , 'AdminController@dashboard')->name('admin-dashboard');
Router::get('/admin' , 'AdminController@index')->name('admin');
Router::get('/admin/user/profile' , 'UsersController@showProfile')->name('user-profile');
Router::get('/user/get/{id}' , 'UsersController@getUser')->name('get-user');

// POST Methods =>
Router::post('/user/register' , 'UsersController@register')->name('user-register');
Router::post('/user/login' , 'UsersController@login')->name('login');
Router::post('/user/logout' , 'UsersController@logout')->name('logout');
Router::post('/admin/user/update' , 'UsersController@updateProfile')->name('user-update');
Router::post('/admin/user/update-password' , 'UsersController@updatePassword')->name('user-update-password');