<?php

class HomeController {
    public function index() {
        $data = ['title' => 'Home'];
        render('/home/index', $data, 'layouts/hero_layout');
    }

    public function about() {
        render('/home/about');
    }

    public function contact() {
        render('/home/contact');
    }
}
