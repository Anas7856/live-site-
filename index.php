<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <title>Authenticate your Document</title>
    <link type="text/css" rel="stylesheet" href="./assets/css/qrc-lib.min-3.2.3.css.css?v=2" />
    <link type="text/css" rel="stylesheet" href="./assets/css/qrc-industry.min-3.2.3.css.css?v=2" />
</head>

<body>
    <!--  Header Starts -->
    <header class="qrc-header">
        <div class="col-xs-9 col-sm-10 qrc-app-logo-container">
            <div class="pull-left qrc-app-logo">
                <img src="./img/img/fingerprint.png" alt="Authenticate your Document" />
            </div>
            <div>
                <div class="qrc-app-logo-text"><b>Authenticate </b><span>your document<span></div>
            </div>
        </div>
        <div class="col-xs-3 col-sm-2 text-right qrc-bv-logo"><img src="./img/img/bvLogo.png" alt="Bureau Veritas" />
        </div>
    </header>
    <!--  Header Ends -->

    <!--  Content Starts -->
    <div class="qrc-content">
        <div class="qrc-bg-cover">
            <!--  This image is only visible for IE8 -->
            <img id="background-image" src="./img/img/background-v3/background_industry.jpg"
                alt="Authenticate your Document" />
        </div>
        <div class="row qrc-code-container">
            <div class="qrc-code-reader">
                <div class="qrc-code-reader-header">
                    <img class="state-background" src='./img/img/content_industry_top.png' alt='CONTENT_TOP' />
                </div>
                <div class="qrc-code-reader-content">
                    <div class="qrc-code-reader-content-failure">
                        <div class="title">Please search your e-document by filling the document number.</div>
                        <div id="content custom-search-input">
                            <!-- Enhanced PHP form -->
                            <form id="searchForm" name="searchForm" method="get" action="verify.php">
                                <div class="input-group with-border">
                                    <span class="input-group-addon">Document number</span>
                                    <input type="text" class="search-query form-control"
                                           name="id" id="id"
                                           inputmode="numeric" 
                                           placeholder=""
                                           required />
                                    <button class="btn btn-primary" type="submit" id="submitForm">
                                        <span class="icon-search"></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="qrc-code-reader-footer">
                    <img src='./img/img/content_industry_bottom.png' alt='Success' />
                </div>
            </div>
        </div>
    </div>
    <!--  Content Ends -->

    <!--  Footer Starts -->
    <footer class="qrc-footer">
        <ul class="qrc-bv-footer-links">
            <li><a href="https://group.bureauveritas.com/" target="_blank">Visit <b>Bureau Veritas Website</b></a></li>
        </ul>
    </footer>
</body>
</html>
