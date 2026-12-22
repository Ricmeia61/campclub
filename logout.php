<?php
require 'config.php';
$_SESSION = [];
session_destroy();
redirecionar('login.php');
