<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/app/admin.php';

// Uitloggen alleen via een formulier (POST + token), niet via een link.
if (is_post() && Csrf::isValid()) {
    Auth::logout();
    start_secure_session();
    flash('success', 'Je bent uitgelogd.');
}
redirect('login.php');
