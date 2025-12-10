<?php

require "connection.php";

?>

<!DOCTYPE html>

<html>

<head>
    <title>litlounge</title>
    <meta charset="utf-8">
    <meta name="viewpoint" content="width=device-width, initial-scale=1">
    <link rel="icon" href="resources/logo.svg">
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="style.css">
</head>

<body class="background">

    <div class="container-fluid vh-100 d-flex justify-content-center">
        <div class="row align-content-center">

            <div class="col-12">
                <div class="row">
                    <div class="col-12"></div>
                    <div class="col-12">
                        <p class="text-center title1">Welcome to litlounge</p>
                    </div>
                </div>
            </div>

            <div class="col-12 p-3">
                <div class="row">
                    <div class="col-5 d-none d-lg-block logo"></div>

                    <div class="col-12 col-lg-6" id="signUpBox">
                        <div class="row g-4">
                            <div class="col-12 d-none" id="msgdiv">
                                <div class="alert alert-danger" role="alert" id="alertdiv">
                                    <i class="bi bi-x-octagon-fill fs-5" id="msg"></i>
                                </div>
                            </div>
                            <div class="col-11">
                                <input type="text" class="form-control" id="f" placeholder="enter your name" style="height: 40px;" />
                            </div>
                            <div class="col-11">
                                <input type="text" class="form-control" id="l" placeholder="enter your user name" style="height: 40px;" />
                            </div>
                            <div class="col-11">
                                <input type="email" class="form-control" id="e" placeholder="enter your email " style="height: 40px;" />
                            </div>
                            <div class="col-11">
                                <input type="password" class="form-control" id="p" placeholder="enter the password" style="height: 40px;" />
                            </div>
                            <div class="col-11">
                                <input type="text" class="form-control" id="m" placeholder="enter your mobile number" style="height: 40px;" />
                            </div>
                            <div class="col-11">
                                <select class="form-select" id="g" placeholder="select your gender" style="height: 40px;">
                                    <?php

                                    $rs = Database::search("SELECT * FROM `gender`");
                                    $n = $rs->num_rows;

                                    for ($x = 0; $x < $n; $x++) {
                                        $d = $rs->fetch_assoc();

                                    ?>

                                        <option value="<?php echo $d["id"]; ?>"><?php echo $d["gender_name"]; ?></option>

                                    <?php
                                    }

                                    ?>
                                </select>
                            </div>
                            <div class="col-12 col-lg-11 d-grid">
                                <button class="btn btn-primary" style="height: 40px; background-color: #0D3B66; border-color: #0D3B66;" onclick="signUp();">Register Now!</button>
                            </div>
                            <div class="col-12 col-lg-11 d-grid">
                                <button class="btn btn-dark" style="height: 40px; background-color: #F4D35E; border-color: #F4D35E; color:#0D3B66;"
                                    onclick="changeView();">Already Have An Account? Login</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6 d-none" id="signInBox">
                        <div class="row g-4">


                            <?php

                            $email = "";
                            $password = "";

                            if (isset($_COOKIE["email"])) {
                                $email = $_COOKIE["email"];
                            }

                            if (isset($_COOKIE["password"])) {
                                $password = $_COOKIE["password"];
                            }

                            ?>

                            <div class="col-11">
                                <input type="email" class="form-control" id="email2" placeholder="enter your email " style="height: 40px;" value="<?php echo $email; ?>" />
                            </div>
                            <div class="col-11">
                                <input type="password" class="form-control" id="password2" placeholder="enter your password" style="height: 40px;" value="<?php echo $password; ?>" />
                            </div>
                            <div class="col-5">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="rememberme" />
                                    <label class="form-check-label">Remember Me</label>
                                </div>
                            </div>
                            <div class="col-6 text-end">
                                <a href="#" class="link-primary" onclick="forgotPassword();">Forgot Password?</a>
                            </div>
                            <div class="col-12 col-lg-11 d-grid">
                                <button class="btn btn-primary" style="height: 40px; background-color: #0D3B66; border-color: #0D3B66;"
                                    onclick="signIn();">Login Here</button>
                            </div>
                            <div class="col-12 col-lg-11 d-grid">
                                <button class="btn btn-danger" style="height: 40px; background-color: #F4D35E; border-color: #F4D35E; color:#0D3B66;"
                                    onclick="changeView();">New to litlounge? Register Now!</button>
                            </div>
                            <div class="col-11 d-grid">
                                <button class="btn btn-primary" style="height: 40px; background-color: #333333; border-color: #333333;"
                                    onclick="window.location='adminSignin.php';">Are you Admin? Login Here</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal" tabindex="-1" id="forgotPasswordModel">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Reset Password</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">

                                <div class="col-6">
                                    <label class="form-label">New Password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="np" />
                                        <button class="btn btn-outline-secondary" type="button" id="npb"
                                            onclick="showPassword1();"><i id="e1" class="bi bi-eye-slash-fill"></i></button>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <label class="form-label">Re-type Password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="rnp" />
                                        <button class="btn btn-outline-secondary" type="button" id="rnpb"
                                            onclick="showPassword2();"><i id="e2" class="bi bi-eye-slash-fill"></i></button>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Verification Code</label>
                                    <input type="text" class="form-control" id="vc" />
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary"
                                onclick="resetpw();">Reset Password</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 fixed-bottom d-none d-lg-block">
                <p class="text-center">&copy; 2024 litlounge.com || All Right Reserved</p>
            </div>

        </div>
    </div>

    <script src="bootstrap.js"></script>
    <script src="script.js"></script>

</body>

</html>