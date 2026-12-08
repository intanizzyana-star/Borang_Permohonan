<?php
session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "secure" => !empty($_SERVER["HTTPS"]) && strtolower((string) $_SERVER["HTTPS"]) !== "off",
    "httponly" => true,
    "samesite" => "Lax",
]);
session_start();
$formData = $_SESSION["student_form"] ?? [];
$showCookie = ($_GET["show"] ?? "") === "cookie";
$cookieFound = $showCookie && isset($_COOKIE["cookie_demo"]);
$cookieInfo = "";
if ($showCookie) {
    $formData = [];
    if ($cookieFound) {
        $cookieInfo = "Data daripada cookie telah dimuatkan. Cookie sah selama 5 minit.";
    } else {
        $cookieInfo = "Tiada data cookie yang sah. Cookie mungkin telah tamat tempoh.";
    }

    foreach (["nama", "no_matrik", "kelas", "telefon", "email"] as $field) {
        $cookieName = "student_form_" . $field;
        if ($cookieFound && isset($_COOKIE[$cookieName])) {
            $formData[$field] = $_COOKIE[$cookieName];
        }
    }
}
$showMysql = ($_GET["show"] ?? "") === "mysql";
$mysqlLatest = null;
$mysqlError = "";
$mysqlInfo = "";

if ($showMysql) {
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = mysqli_connect("localhost", "root", "", "student_db");

    if (!$conn) {
        $mysqlError = "Tidak dapat menyambung ke pangkalan data student_db.";
    } else {
        $result = mysqli_query(
            $conn,
            "SELECT nama, no_matrik, kelas, telefon, email FROM student ORDER BY id DESC LIMIT 1"
        );

        if (!$result) {
            $mysqlError = "Gagal membaca rekod pelajar: " . mysqli_error($conn);
        } else {
            $mysqlLatest = mysqli_fetch_assoc($result);
            if (!$mysqlLatest) {
                $mysqlInfo = "Belum ada rekod dalam student_db.";
            }
            mysqli_free_result($result);
        }

        mysqli_close($conn);
    }
}

if ($showMysql && $mysqlLatest) {
    foreach (["nama", "no_matrik", "kelas", "telefon", "email"] as $field) {
        $formData[$field] = $mysqlLatest[$field];
    }
}
$notice = $_SESSION["notice"] ?? "";
$fieldErrors = $_SESSION["field_errors"] ?? [];
unset($_SESSION["notice"]);
unset($_SESSION["field_errors"]);
require 'borang.view.php';