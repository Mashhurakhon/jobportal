<?php
require_once 'config/init.php';
$_SESSION = [];
session_regenerate_id(true);
redirect('index.php');
