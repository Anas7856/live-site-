<?php
session_start(); // add this

// Hardcoded admin (change these)
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'QR.auth');

define('DB_HOST', 'localhost');
define('DB_USER', 'u361959554_qr');
define('DB_PASS', 'QR123wqw@@');
define('DB_NAME', 'u361959554_qr');

// Example: http://localhost/qr-verify-starter OR https://your-domain.com
define('BASE_URL', 'https://e-certificates.bureuveritas.com');

// ---- MySQLi connection ----
$con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (mysqli_connect_errno()) {
    die('DB connection failed: ' . mysqli_connect_error());
}

// Simple escape helper
function esc($s){
    return mysqli_real_escape_string($GLOBALS['con'], trim($s));
}

// Generate a unique 15-digit numeric ID and make sure it doesn't exist already.
function generate_uid_25() {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $length = 95;

    do {
        $uid = '';
        for ($i = 0; $i < $length; $i++) {
            $uid .= $characters[random_int(0, strlen($characters) - 1)];
        }

        // Check uniqueness in DB
        $check = mysqli_query($GLOBALS['con'], "SELECT id FROM records WHERE uid='$uid' LIMIT 1");
    } while ($check && mysqli_num_rows($check) > 0);

    return $uid;
}


/**
 * Generate & save a PNG QR code using a free API (api.qrserver.com)
 * Returns a relative path like "qrcodes/123456789012345.png" on success or false on failure.
 */
function make_qr_png($uid){
    $data = BASE_URL . '/' . urlencode($uid);   
    $qrDir = __DIR__ . '/qrcodes';
    if (!is_dir($qrDir)) {
        mkdir($qrDir, 0777, true);
    }
    $pngAbs = $qrDir . '/' . $uid . '.png';
    $pngRel = 'qrcodes/' . $uid . '.png';

    $api = 'https://api.qrserver.com/v1/create-qr-code/?size=500x500&margin=1&qzone=1&data=' . urlencode($data);

    // Fetch QR PNG from API and save locally
    $img = @file_get_contents($api);
    if ($img === false) return false;
    if (file_put_contents($pngAbs, $img) === false) return false;
    return $pngRel;
}

?>
