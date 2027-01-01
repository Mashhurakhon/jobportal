<?php
require_once 'config/init.php';
Auth::logout();
redirect('index.php');
