<?php

use App\Services\Container;

ob_start();

include('../../bootstrap.php');
//include 'inc/config.php';
//include('inc/CSRF_Protect.php');

$container = new Container();
$csrf = $container->get('csrf');
$csrf::setSession();
//CSRF_Protect::setSession();

unset($_SESSION['user']);
//CSRF_Protect::setCookie(strtotime('-1 hour'));
$csrf::setCookie(strtotime('-1 hour'));

header('location: login.php'); 
