<?php
require_once 'config.php';

// Oturumu sonlandır
session_destroy();

// Çerezleri temizle
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Ana sayfaya yönlendir
header('Location: ' . SITE_URL);
exit;
