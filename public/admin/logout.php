<?php

ob_start();
include 'inc/config.php';
include('inc/CSRF_Protect.php');

CSRF_Protect::setSession();
unset($_SESSION['user']);
CSRF_Protect::setCookie(strtotime('-1 hour'));

header('location: login.php'); 
