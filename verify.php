<?php 
require_once __DIR__ . '/config.php'; 
$uid = $_GET['id'] ?? '';
$uid = preg_replace('/[^A-Z0-9]/', '', $uid); // allow only uppercase + digits

$record = null;
if ($uid !== '') {
    $res = mysqli_query($con, "SELECT * FROM records WHERE uid='" . esc($uid) . "' LIMIT 1");
    if ($res && mysqli_num_rows($res) === 1) {
        $record = mysqli_fetch_assoc($res);
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <title>Authenticate your Document </title>
    <link type="text/css" rel="stylesheet" href="./assets/css/qrc-lib.min-3.2.3.css.css?v=2" />
    <link type="text/css" rel="stylesheet" href="./assets/css/qrc-industry.min-3.2.3.css.css?v=2" />
    <style>
    ul {
        list-style-type: none;
        margin: 0;
        padding: 0;
        line-height: 14px;
    }

    .qrc-code-reader-content ul {

        font-size: 12px;
    }

    ul li {
        padding-right: 10px;
        padding-bottom: 4px;
        margin-bottom: 3px;
        line-height: 14px;
    }

    ul li span:first-child {
        font-weight: bold;
        display: block;
        width: 210px;
    }

    @media (min-width: 460px) {
        ul li {
            padding-left: 210px;
        }
    }

    @media (min-width: 460px) {
        ul li span:first-child {
            display: inline-block;
            margin-left: -210px;
        }
    }
    </style>
</head>

<body>
    <header class="qrc-header">
        <div class="col-xs-9 col-sm-10 qrc-app-logo-container">
            <div class="pull-left qrc-app-logo">
                <img src="./img/img/fingerprint.png" alt="Authenticate your Document" />
            </div>
            <div>
                <div class="qrc-app-logo-text"><b>Authenticate </b><span>your document<span></div>
                <div class="qrc-app-logo-desc"><span>Thank you for submitting your document for
                        verification.</span><br /><span>Please find below the answer to your request.</span></div>
            </div>
        </div>
        <div class="col-xs-3 col-sm-2 text-right qrc-bv-logo"><img src="./img/img/bvLogo.png" alt="Bureau Veritas" />
        </div>
    </header>

    <!--  Content Starts -->
    <div class="qrc-content">
        <div class="qrc-bg-cover">
            <img id="background-image" src="./img/img/background-v3/background_industry.jpg"
                alt="Authenticate your Document" />
        </div>

        <div class="row qrc-code-container">
            <div class="qrc-code-reader">
                <div class="qrc-code-reader-header">
                    <img class="state-background" src='./img/img/content_industry_top.png' alt='CONTENT_TOP' />
                    <img class="state-icon"
                        src='./img/img/<?php echo $record ? "circle_success.png" : "circle_error.webp"; ?>'
                        alt='<?php echo $record ? "Success" : "Error"; ?>' />
                </div>
                <div class="qrc-code-reader-content">

                    <?php if ($record): ?>
                    <ul>
                        <li><span>Deliverable Id : </span><?=htmlspecialchars($record['deliverable_id'])?></li>
                        <li><span>Published on :
                            </span><?=htmlspecialchars(date('d/m/Y', strtotime($record['published_on'])))?></li>
                        <li><span>QR Code Status : </span><?=htmlspecialchars($record['qr_status'])?></li>
                        <li><span>NAME :</span><?=htmlspecialchars($record['name'])?></li>
                        <li><span>ID :</span><?=htmlspecialchars($record['emp_id'])?></li>
                        <li><span>ISSUED ON
                                :</span><?=htmlspecialchars(date('d/m/Y', strtotime($record['issued_on'])))?></li>
                        <li><span>VALID UNTIL
                                :</span><?=htmlspecialchars(date('d/m/Y', strtotime($record['valid_until'])))?></li>
                        <li><span>TYPE :</span><?=htmlspecialchars($record['type'])?></li>
                        <li><span>MODEL :</span><?=htmlspecialchars($record['model'])?></li>
                        <li><span>COMPANY :</span><?=htmlspecialchars($record['company'])?></li>
                        <li><span>TRAINING LOCATION :</span><?=htmlspecialchars($record['training_location'])?></li>
                        <li><span>TRAINER :</span><?=htmlspecialchars($record['trainer'])?></li>
                    </ul>
                    <div class="qrc-code-reader-disclaimer">
                        For any further information on this document, please contact the issuer of the document.
                    </div>

                    <?php else: ?>
                    <div class="qrc-code-reader-content-failure">
                       <h3 style="overflow-wrap:anywhere; word-break:break-word;">  ID not found<?php if($uid) echo ' ('.htmlspecialchars($uid).')'; ?></h3>

                        <div id="content custom-search-input">
                            <!-- Enhanced PHP form -->
                            <form id="searchForm" name="searchForm" method="get" action="verify.php">
                                <div class="input-group with-border">
                                    <span class="input-group-addon">Document number</span>
                                    <input type="text" class="search-query form-control"
                                           name="id" id="id"
                                           inputmode="numeric" 
                                           required />
                                    <button class="btn btn-primary" type="submit" id="submitForm">
                                        <span class="icon-search"></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
                <div class="qrc-code-reader-footer">
                    <img src='./img/img/content_industry_bottom.png' alt='footer' />
                </div>
            </div>
        </div>

    </div>
    <!--  Content Ends -->

    <!--  Footer Starts -->
    <footer class="qrc-footer">
        <ul class="qrc-bv-footer-links">
            <li><a href="https://group.bureauveritas.com/" target="_blank">Visit<b>Bureau Veritas Website</b></a></li>
        </ul>
    </footer>
</body>

</html>