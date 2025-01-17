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
    .update-form {
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
        background: #fff !important;
        margin-top: 20px;
        margin-bottom: 20px;
        padding: 2px 20px 20px 20px;
        position: relative;
    }

    .update-form input[type="email"],
    .update-form input[type="password"] {
        border-radius: 0;
    }

    .update-form .btn-primary {
        -webkit-transition: all 0.4s ease;
        transition: all 0.4s ease;
        border-radius: 0;
        padding: 10px 20px;
        background-color: <?php echo '#' . $color_front_end; ?>;
        border-color: <?php echo '#' . $color_front_end; ?>
    }

    .update-form a {
        float: right;
    }
</style>


<div class="slider-area">
    <div class="slider-item"
         style="background-image: url(<?php echo BASE_URL . 'assets/uploads/' . $search_photo; ?>); padding: 50px 0px 50px 0px;">
        <div class="bg-2" style="opacity:0.1;"></div>
        <div class="container">
            <div class="update-form">
                <h3 class="update-head">Atualização de senha</h3>

                <form accept="<?php echo BASE_URL . 'password-update.php'; ?>" method="post">
                    <?php $csrf->echoInputField(); ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="">E-mail</label>
                            <p class="form-control-static">user@email.com</p>
                        </div>

                        <div class="form-group">
                            <label for="">Nova senha</label>
                            <input type="password" class="form-control" name="password" placeholder="Nova senha"
                                   autocomplete="new-passwords">
                        </div>

                        <div class="form-group">
                            <label for="">Confirmar nova senha</label>
                            <input type="password" class="form-control" name="confirm_password"
                                   placeholder="Confirmar nova senha" autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-primary" name="form_update">Salvar e entrar no portal
                        </button>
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
