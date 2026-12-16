<?php
// MODULE 1 - 1.2 Logout. Author: Member 1
require_once __DIR__ . '/../config.php';
require_once ROOT_PATH . '/include/auth_check.php';
destroy_session();
redirect('login.php?logout=1');
