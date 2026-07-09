<?php
require_once __DIR__ . '/../includes/auth.php';
logout_admin();
set_flash('success', 'You have been signed out.');
redirect_to();
