<?php
ob_start();
include("inc/config.php");
include("inc/CSRF_Protect.php");
CSRF_Protect::setSession();
$error_message = '';

if (isset($_POST['form1'])) {

    if (strlen(trim($_POST['email'])) > 0) {
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $error_message .= 'Email Address has an invalid format<br>';
        }
        if (strlen(trim($_POST['password'])) == 0) {
            $error_message .= 'Password can not be empty<br>';
        }
    } else {
        if (strlen(trim($_POST['password'])) > 0) {
            $error_message = 'Email can not be empty<br>';
        } else {
            $error_message = 'Email and Password can not be empty<br>';
        }
    }
    if (empty($error_message)) {
        $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email=? AND status=?");
        $statement->execute(array($_POST['email'], 'Active'));
        $total = $statement->rowCount();
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        $row_password = null;
        $isAdmin = true;
        if ($total == 0) {
            $error_message .= 'Credentials do not match an admin user<br>';
        } else {
            foreach ($result as $row) {
                $row_password = $row['password'];
                $isAdmin = $row['role'] == 'Admin';
            }

//            if( $row_password != md5($_POST['password']) ) {
            if (!password_verify($_POST['password'], $row_password) or !$isAdmin) {
                $error_message .= 'Credentials do not match an admin user<br>';
            } else {
                if (!isset($_SESSION)) {
                    session_name('carepeople-uuid');
                    session_start();
                }
                $_SESSION['user'] = $row;
                CSRF_Protect::setCookie(isset($_POST['remember_me']) ? strtotime('+1 month') : 0);
                header("location: index.php");
            }
        }
    }


}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login</title>

    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/ionicons.min.css">
    <link rel="stylesheet" href="css/datepicker3.css">
    <link rel="stylesheet" href="css/all.css">
    <link rel="stylesheet" href="css/select2.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.css">
    <link rel="stylesheet" href="css/AdminLTE.min.css">
    <link rel="stylesheet" href="css/_all-skins.min.css">

    <link rel="stylesheet" href="style.css">
    <?php
    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    foreach ($result as $row) {
        $color_back_end = $row['color_back_end'];
        $logo_admin = $row['logo_admin'];
        $login_bg = $row['login_bg'];
    }
    ?>
    <style>

        .login-page {
            background-image: url(../assets/uploads/<?php echo $login_bg; ?>) !important;
        }

        input[type=submit].btn-block {
            background: <?php echo '#' . $color_back_end; ?> !important;
        }

        input[type=submit].btn-block,
        .form-control:focus {
            border-color: <?php echo '#' . $color_back_end; ?> !important;
        }
    </style>

</head>

<body class="hold-transition login-page sidebar-mini">

<div class="login-box">
    <div class="login-logo">
        <b><img src="../assets/uploads/<?php echo $logo_admin; ?>" alt="" style="max-width: 100%;"></b>
    </div>
    <div class="login-box-body">
        <h4 class="login-box-msg">Admin Panel Login</h4>

        <?php
        if ((isset($error_message)) && ($error_message != '')):
            echo '<div class="error">' . $error_message . '</div>';
        endif;
        ?>

        <form action="" method="post">
            <div class="form-group has-feedback">
                <input class="form-control" placeholder="Email address" name="email" type="email" autocomplete="off"
                       autofocus>
            </div>
            <div class="form-group has-feedback">
                <input class="form-control" placeholder="Password" name="password" type="password" autocomplete="off"
                       value="">
            </div>
            <div class="form-group has-feedback form-check">
                <input class="form-check-input" type="checkbox" id="remember_me" name="remember_me" autocomplete="off">
                <label class="form-check-label" for="remember_me">Remember me</label>
            </div>
            <div class="row">
                <div class="col-8" style="padding-top:7px;"><a href="forget-password.php" style="color:red;">Forget
                        Password?</a></div>
                <div class="col-4">
                    <input type="submit" class="btn btn-primary btn-block btn-flat login-button" name="form1"
                           value="Log In">
                </div>
            </div>
        </form>
    </div>
</div>


<script src="js/jquery-2.2.3.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/dataTables.bootstrap.min.js"></script>
<script src="js/select2.full.min.js"></script>
<script src="js/jquery.inputmask.js"></script>
<script src="js/jquery.inputmask.date.extensions.js"></script>
<script src="js/jquery.inputmask.extensions.js"></script>
<script src="js/moment.min.js"></script>
<script src="js/bootstrap-datepicker.js"></script>
<script src="js/icheck.min.js"></script>
<script src="js/fastclick.js"></script>
<script src="js/jquery.sparkline.min.js"></script>
<script src="js/jquery.slimscroll.min.js"></script>
<script src="js/app.min.js"></script>
<script src="js/demo.js"></script>

</body>
</html>