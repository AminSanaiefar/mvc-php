<?php
require_once __DIR__."/../app/init.php";
require_once __DIR__."/../routes/web.php";

Router::dispatch();

//echo Router::route('user-profile');

//echo '<pre>';
//print_r(Router::$routesName);
//echo '</pre>';
