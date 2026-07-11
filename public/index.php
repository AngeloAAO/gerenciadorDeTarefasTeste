<?php

require_once __DIR__ . '/../bootstrap.php';

use App\Auth;

header('Location: ' . (Auth::check() ? 'tasks.php' : 'login.php'));
exit;
