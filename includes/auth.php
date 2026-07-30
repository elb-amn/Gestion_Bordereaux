<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.php");
        exit;
    }
}

function requireAdmin() {
    requireLogin();

    if (($_SESSION['role'] ?? '') !== 'admin') {
        header("Location: ../user/dashboard.php");
        exit;
    }
}

function requireUser() {
    requireLogin();

    if (($_SESSION['role'] ?? '') === 'admin') {
        header("Location: ../admin/dashboard.php");
        exit;
    }
}