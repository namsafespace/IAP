<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/db.php";

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function require_patient() {
    if (!isset($_SESSION["patient_id"])) { header("Location: login.php"); exit(); }
}
function require_staff() {
    if (!isset($_SESSION["staff_id"])) { header("Location: staff_login.php"); exit(); }
}

// Run a prepared SELECT and return all rows
function rows($conn, $sql, $types = "", ...$params) {
    $s = $conn->prepare($sql);
    if ($types) $s->bind_param($types, ...$params);
    $s->execute();
    return $s->get_result()->fetch_all(MYSQLI_ASSOC);
}