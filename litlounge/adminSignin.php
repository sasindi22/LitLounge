<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Sign In | litlounge</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

    <link rel="icon" href="resources/logo.png" />

</head>

<body class="background">

    <div class="container-fluid justify-content-center">
        <div class="row align-content-center">

            <div class="col-12">
                <div class="row">

                    <div class="col-12"></div>
                    <div class="col-12 text-center">
                        <p class="title1">Welcome to litlounge Admins!</p>
                    </div>

                </div>
            </div>

            <div class="col-12 p-5">
                <div class="row">

                    <div class="col-6 d-none d-lg-block logo"></div>

                    <div class="col-12 col-lg-6 d-block">
                        <div class="row g-4">
                            <div class="col-11">
                                <p class="title2">Login Here!</p>
                            </div>
                            <div class="col-11">
                                <input type="email" class="form-control" id="email" placeholder="enter your email" style="height: 40px;" />
                            </div>
                            <div class="col-12 col-lg-11 d-grid">

                                <button class="btn btn-primary" style="height: 40px; background-color: #0D3B66; border-color: #0D3B66;"
                                    onclick="adminVerification();">Send Verification Code</button>

                            </div>
                            <div class="col-12 col-lg-11 d-grid">
                                <button class="btn btn-danger" style="height: 40px; background-color: #F4D35E; border-color: #F4D35E; color:#0D3B66;"
                                    onclick="window.location='index.php';">Back to Customer Log In</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal" tabindex="-1" id="verificationModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Admin Verification</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Enter Your Verification Code</label>
                            <input type="text" class="form-control" id="vcode" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="verify();">Verify</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 fixed-bottom text-center">
                <p>&copy; 2024 litlounge.com || All Right Reserved</p>

            </div>

        </div>
    </div>

    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>

</body>

</html>