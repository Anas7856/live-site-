<?php require_once __DIR__ . '/../config.php'; 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}
$deliverable_id   = esc($_POST['deliverable_id'] ?? '');
$published_on     = esc($_POST['published_on'] ?? '');
$qr_status        = esc($_POST['qr_status'] ?? '');
$name             = esc($_POST['name'] ?? '');
$emp_id           = esc($_POST['emp_id'] ?? '');
$issued_on        = esc($_POST['issued_on'] ?? '');
$valid_until      = esc($_POST['valid_until'] ?? '');
$type             = esc($_POST['type'] ?? '');
$model            = esc($_POST['model'] ?? '');
$company          = esc($_POST['company'] ?? '');
$training_location= esc($_POST['training_location'] ?? '');
$trainer          = esc($_POST['trainer'] ?? '');

// Basic validation
$required = [$deliverable_id,$published_on,$qr_status,$name,$emp_id,$issued_on,$valid_until,$type];
foreach ($required as $r) { if ($r==='') { die('Missing required fields'); } }

$uid = generate_uid_25();
$qr_path = make_qr_png($uid);
if ($qr_path === false) {
    die('QR generation failed. Make sure the server can reach api.qrserver.com');
}

// Insert into DB
$sql = "INSERT INTO records 
(uid, deliverable_id, published_on, qr_status, name, emp_id, issued_on, valid_until, type, model, company, training_location, trainer, qr_path) 
VALUES
('$uid', '$deliverable_id', '$published_on', '$qr_status', '$name', '$emp_id', '$issued_on', '$valid_until', '$type', '$model', '$company', '$training_location', '$trainer', '$qr_path')";

if (!mysqli_query($con, $sql)) {
    die('DB insert failed: ' . mysqli_error($con));
}

// Show success summary
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Saved || Authenticate your Document</title>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.7/css/bootstrap.min.css"
        integrity="sha512-fw7f+TcMjTb7bpbLJZlP8g2Y4XcCyFZW8uy8HsRZsH/SwbMw0plKHFHr99DN3l04VsYNwvzicUX/6qurvIxbxw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
 <header class="bg-dark text-white shadow-sm">
        <div class="container d-flex justify-content-between align-items-center"
            style="margin-block:0px 50px; padding-block:20px;">
            <h2 class="mb-0">QR Verification Admin</h2>
            <div>
                <?php if (isset($_SESSION['qr_admin']) && $_SESSION['qr_admin'] === true): ?>
                <a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
                <?php endif; ?>
                <a href="../" class="btn btn-sm btn-outline-light">Search</a>

            </div>
        </div>
    </header>
<main class="container admin">
  <div class="success-card">
    <h2>Record saved</h2>
    <p><b>Assigned ID:</b> <?php echo htmlspecialchars($uid); ?></p>
    <p style="word-break: break-all; overflow-wrap: anywhere;">
  <b>Verification URL:</b>
  <a href="<?php echo BASE_URL.'/'.$uid; ?>" target="_blank">
    <?php echo BASE_URL.'/'.$uid; ?>
  </a>
</p>

    <div class="qr-wrap">
      <img src="../<?php echo htmlspecialchars($qr_path); ?>" alt="QR code">
    </div>
    <div class="btn-row">
      <a class="btn" href="../<?php echo htmlspecialchars($qr_path); ?>" download>Download QR</a>
      <a class="btn outline" href="/<?php echo htmlspecialchars($uid); ?>" target="_blank">Open Verify Page</a>
      <a class="btn outline" href="index.php">Add another</a>
    </div>
  </div>
</main>
 <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="">
            <small>&copy; <?=date("Y")?> QR Verification System. All Rights Reserved.</small>
        </div>
    </footer>
</body>
</html>
