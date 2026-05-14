<?php
// ── Session ──────────────────────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Load config (BASE_URL) ───────────────────────────────────────────────────
require_once __DIR__ . '/config.php';

// ── Auth Guard ───────────────────────────────────────────────────────────────
// Redirect to login if not authenticated.
// The login page itself must NOT include this file.
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "/login.php");
    exit();
}