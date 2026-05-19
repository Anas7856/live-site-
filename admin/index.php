<?php require_once __DIR__ . '/../config.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel || Authenticate your Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.7/css/bootstrap.min.css"
        integrity="sha512-fw7f+TcMjTb7bpbLJZlP8g2Y4XcCyFZW8uy8HsRZsH/SwbMw0plKHFHr99DN3l04VsYNwvzicUX/6qurvIxbxw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../assets/style.css">
    <script>
    function copyToClipboard(text) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(function() {
                alert("Copied: " + text);
            });
        } else {
            const ta = document.createElement('textarea');
            ta.value = text;
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            alert("Copied: " + text);
        }
    }
    </script>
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
        <?php
// ---------- Login gate ----------
if (!isset($_SESSION['qr_admin'])) {
    $err = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user'], $_POST['pass'])) {
        if ($_POST['user'] === ADMIN_USER && $_POST['pass'] === ADMIN_PASS) {
            $_SESSION['qr_admin'] = true;
            header('Location: index.php'); 
            exit;
        } else {
            $err = 'Invalid credentials';
        }
    }
    ?>


        <div class="login-card">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-dark text-white text-center">
                    <h4 class="mb-0">Admin Login</h4>
                </div>
                <div class="card-body">
                    <?php if ($err): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
                    <?php endif; ?>
                    <form method="post" autocomplete="off">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="user" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="pass" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100">Login</button>
                    </form>
                </div>
                <div class="card-footer text-center small text-muted">
                    &copy; <?= date("Y") ?> QR Verification System
                </div>
            </div>
        </div>
        <?php
    // Stop rendering the rest of the admin panel
    echo '</main><footer class="site-footer"></footer></body></html>'; 
    exit;
}

// ---------- END login gate ----------
?>

        <h4 class="mb-3 ">Add user profile</h4>
        <form class="admin-form" action="save.php" method="post">
            <div class="grid">
                <label>Deliverable Id<input name="deliverable_id" required></label>
                <label>Published on<input type="date" name="published_on" required></label>
                <label>QR Code Status<input name="qr_status" value="Validated" required></label>
                <label>NAME<input name="name" required></label>
                <label>ID<input name="emp_id" required></label>
                <label>ISSUED ON<input type="date" name="issued_on" required></label>
                <label>VALID UNTIL<input type="date" name="valid_until" required></label>
                <label>TYPE<input name="type" required></label>
                <label>MODEL<input name="model" value="N/A"></label>
                <label>COMPANY<input name="company"></label>
                <label>TRAINING LOCATION<input name="training_location"></label>
                <label>TRAINER<input name="trainer"></label>
            </div>
            <button type="submit" class="btn mt-3">Save & Generate QR</button>
        </form>

        <h2 class="mt-5 pt-4 mb-3">All Records</h2>
        <div class="records-table-wrap mb-5">
            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>

                            <th>Published on</th>
                            <th>QR Status</th>
                            <th>Name</th>

                            <th>Valid until</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
            $res = mysqli_query($con, "SELECT * FROM records ORDER BY id DESC");
            if ($res) {
              while ($row = mysqli_fetch_assoc($res)) {
                ?>
                        <tr>

                            <td><?=htmlspecialchars($row['published_on'])?></td>
                            <td><?=htmlspecialchars($row['qr_status'])?></td>
                            <td><?=htmlspecialchars($row['name'])?></td>
                            <td><?=htmlspecialchars($row['valid_until'])?></td>
                            <td class="actions">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-primary me-1"
                                        onclick="copyToClipboard('<?=htmlspecialchars($row['uid'])?>')">
                                        Copy ID
                                    </button>
                                    <?php if (!empty($row['qr_path'])): ?>
                                    <a class="btn btn-sm btn-outline-secondary me-1"
                                        href="../<?=htmlspecialchars($row['qr_path'])?>" download>
                                        Download QR
                                    </a>
                                    <?php endif; ?>
                                    <a href="delete.php?id=<?=$row['id']?>" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this record?');">
                                        Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php
              }
            }
            ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="">
            <small>&copy; <?=date("Y")?> QR Verification System. All Rights Reserved.</small>
        </div>
    </footer>
</body>

</html>