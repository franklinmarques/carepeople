<?php require_once('header.php'); ?>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $search_photo = $row['search_photo'];
    $color_front_end = $row['color_front_end'];
}
?>

<style>
    .login-form {
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
        background: #fff !important;
        margin-top: 20px;
        margin-bottom: 20px;
        padding: 2px 20px 20px 20px;
        position: relative;
    }

    .login-form input[type="email"],
    .login-form input[type="password"] {
        border-radius: 0;
    }

    .login-form .btn-primary {
        -webkit-transition: all 0.4s ease;
        transition: all 0.4s ease;
        border-radius: 0;
        padding: 10px 20px;
        background-color: <?php echo '#' . $color_front_end; ?>;
        border-color: <?php echo '#' . $color_front_end; ?>
    }

    .login-form a {
        float: right;
    }
</style>


<div class="slider-area">
    <div class="slider-item"
         style="background-image: url(<?php echo BASE_URL . 'assets/uploads/' . $search_photo; ?>); padding: 40px 0px 40px 0px;">
        <div class="bg-2" style="opacity:0.1;"></div>
        <div class="container">
            <div class="login-form">
                <h3 class="login-head">Entrar no portal</h3>

                <form accept="<?php echo BASE_URL . basename($_SERVER['REQUEST_URI']); ?>" method="post">
                    <?php $csrf->echoInputField(); ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="">E-mail</label>
                            <input type="email" class="form-control" name="email" placeholder="E-mail">
                        </div>

                        <div class="form-group">
                            <label for="">Senha</label>
                            <input type="password" class="form-control" name="password" placeholder="Senha">
                        </div>

                        <button type="submit" class="btn btn-primary" name="form_login">Entrar</button>
                        <a href="<?php echo BASE_URL . 'password-recovery.php'; ?>"><u>Esqueceu sua senha?</u></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<?php
require_once('scripts_js.php');
require_once('footer.php');
?>
