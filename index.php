<?php
require 'config.php';
header('Location: ' . (empty($_SESSION['usuario_id']) ? 'login.php' : 'censo.php'));
