<?php
session_start();
require_once "../config.php"; // adjust path if needed

if (!isset($_SESSION['qr_admin'])) {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = mysqli_query($con, "SELECT qr_path FROM records WHERE id = $id");
    if ($res && $row = mysqli_fetch_assoc($res)) {
        // delete QR image if exists
        if (!empty($row['qr_path']) && file_exists("../" . $row['qr_path'])) {
            unlink("../" . $row['qr_path']);
        }
    }
    mysqli_query($con, "DELETE FROM records WHERE id = $id");
}

header("Location: index.php");
exit;
