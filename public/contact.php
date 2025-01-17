<?php

//require_once('../bootstrap/site.php');

require_once('header.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



/**
 * @var PDO $pdo
 * @var string $csrf
 * @var string $color_front_end
 */

//require 'phpmailer/src/Exception.php';
//require 'phpmailer/src/PHPMailer.php';
//require 'phpmailer/src/SMTP.php';


// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute([2]);
$result = $statement->fetch(PDO::FETCH_ASSOC);
$page_name = $result['page_name'] ?? null;
$page_content = $result['page_content'] ?? null;
$banner = $result['banner'] ?? null;
$status = $result['status'] ?? null;

// If a page is not active, redirect the user while direct URL press
if ($status == 'Inactive') {
    header('location: ' . BASE_URL);
    exit;
}
?>

    <style>
        .form-control {
            border: 1px solid<?php echo '#' . $color_front_end; ?>;
            border-radius: .25rem !important;
        }

        .contact-head {
            font-family: "Times New Roman";
            font-style: italic;
            font-weight: bold;
            font-size: 1.7rem !important;
            color: #041066;
        }

        @media only screen and (max-width: 767px) {
            .contact-head {
                font-size: 1.3rem !important;
            }
        }


    </style>

    <hr style="margin: 0; border: 1px solid <?= '#' . $color_front_end ?>">

    <!--<div class="banner-slider"
         style="background-image: url(<?php /*echo BASE_URL; */ ?>assets/uploads/<?php /*echo $banner; */ ?>)">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1><?php /*echo $page_name; */ ?></h1>
            </div>
        </div>
    </div>-->


<?php
$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $contact_address = $row['contact_address'];
    $contact_email = $row['contact_email'];
    $contact_phone = $row['contact_phone'];
    $contact_map_iframe = $row['contact_map_iframe'];
}
?>
    <div class="contact-area">
        <div class="container">
            <!--<div class="row">
                <div class="col-md-4 col-sm-6 wow rollIn">
                    <div class="contact-item">
                        <div class="contact-text">
                            <i class="fa fa-map-marker"></i>
                            <h3>Endereço</h3>
                            <p><?php /*echo nl2br($contact_address); */ ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="contact-item">
                        <div class="contact-text">
                            <i class="fa fa-envelope-o"></i>
                            <h3>Telefone</h3>
                            <p><?php /*echo nl2br($contact_phone); */ ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="contact-item">
                        <div class="contact-text">
                            <i class="fa fa-phone"></i>
                            <h3>E-mail</h3>
                            <p><?php /*echo nl2br($contact_email); */ ?></p>
                        </div>
                    </div>
                </div>
            </div>-->
            <div class="row">
                <div class="col-md-6">

                    <?php
                    // After form submit checking everything for email sending
                    if (isset($_POST['form_contact'])) {
                        $error_message = '';
                        $success_message = '';

                        $error_visitor_name = '';
                        $error_visitor_phone = '';
                        $error_visitor_email = '';
                        $error_visitor_comment = '';

                        $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
                        $statement->execute();
                        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($result as $row) {
                            $receive_email = $row['receive_email'];
                            $receive_email_subject = $row['receive_email_subject'];
                            $receive_email_thank_you_message = $row['receive_email_thank_you_message'];
                        }

                        $valid = 1;

                        if (empty($_POST['visitor_name'])) {
                            $valid = 0;
                            $error_visitor_name = 'Por favor, insira seu nome.';
                            $error_message .= 'Por favor, insira seu nome.\n';
                        }

                        if (empty($_POST['visitor_phone'])) {
                            $valid = 0;
                            $error_visitor_phone = 'Por favor, digite seu número de telefone.';
                            $error_message .= 'Por favor, digite seu número de telefone.\n';
                        }


                        if (empty($_POST['visitor_email'])) {
                            $valid = 0;
                            $error_visitor_email = 'Por favor, digite o seu endereço de e-mail.';
                            $error_message .= 'Por favor, digite o seu endereço de e-mail.\n';
                        } else {
                            // Email validation check
                            if (!filter_var($_POST['visitor_email'], FILTER_VALIDATE_EMAIL)) {
                                $valid = 0;
                                $error_visitor_email = 'Por favor insira um endereço de e-mail válido.';
                                $error_message .= 'Por favor insira um endereço de e-mail válido.\n';
                            }
                        }

                        if (empty($_POST['visitor_comment'])) {
                            $valid = 0;
                            $error_visitor_comment = 'Por favor, insira seu comentário.';
                            $error_message .= 'Por favor insira seu comentário.\n';
                        }

                        if ($valid == 1) {

                            $visitor_name = strip_tags($_POST['visitor_name']);
                            $visitor_email = strip_tags($_POST['visitor_email']);
                            $visitor_phone = strip_tags($_POST['visitor_phone']);
                            $visitor_comment = strip_tags($_POST['visitor_comment']);

                            /*// sending email
                            $to_admin = $receive_email;
                            $subject = $receive_email_subject;
                            $message = '
<html><body>
<table>
<tr>
<td>Nome</td>
<td>' . $visitor_name . '</td>
</tr>
<tr>
<td>Telefone</td>
<td>' . $visitor_phone . '</td>
</tr>
<tr>
<td>E-mail</td>
<td>' . $visitor_email . '</td>
</tr>
<tr>
<td>Comentário</td>
<td>' . nl2br($visitor_comment) . '</td>
</tr>
</table>
</body></html>
';*/

                            $mail = new PHPMailer(true);
                            $mail->Mailer = $_ENV['MAIL_MAILER'];
                            $mail->SMTPAuth = $_ENV['MAIL_SMTP_AUTH'] === 'true';
                            $mail->Host = $_ENV['MAIL_HOST'];
                            $mail->Port = intval($_ENV['MAIL_PORT']);
                            $mail->Username = $_ENV['MAIL_USERNAME'];
                            $mail->Password = $_ENV['MAIL_PASSWORD'];

                            try {
                                $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE role=? ORDER BY id ASC");
                                $statement->execute(['Admin']);
                                $admin = $statement->fetch(PDO::FETCH_ASSOC);

                                $mail->setLanguage('br');
                                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                                $mail->setFrom($receive_email, 'CarePeople');
                                $mail->Subject = 'Fale Conosco';
                                $mail->isHTML(true);
                                $mail->msgHTML(file_get_contents('template_email_contact.php'), __DIR__);
                                $mail->addAddress($receive_email, 'CarePeople');
                                $rows = [
                                    'visitor_name' => $visitor_name,
                                    'visitor_phone' => $visitor_phone,
                                    'visitor_email' => $visitor_email,
                                    'visitor_comment' => $visitor_comment,
                                ];
                                foreach ($rows as $k => $row) {
                                    $mail->Body = str_replace('{{' . $k . '}}', $row, $mail->Body);
                                }
                                $mail->CharSet = 'UTF-8';
                                $mail->send();
                                $success_message = $receive_email_thank_you_message;
                            } catch (Exception $e) {
                                $error_message = $mail->ErrorInfo;
                            }


                            /*$headers = 'From: ' . $visitor_email . "\r\n" .
                                'Reply-To: ' . $visitor_email . "\r\n" .
                                'X-Mailer: PHP/' . phpversion() . "\r\n" .
                                "MIME-Version: 1.0\r\n" .
                                "Content-Type: text/html; charset=ISO-8859-1\r\n";

                            // Sending email to admin
                            mail($to_admin, $subject, $message, $headers);

                            $success_message = $receive_email_thank_you_message;*/

                        }
                    }
                    ?>

                    <?php
                    /*                    if ($error_message != '') {
                                            echo "<script>alert('" . $error_message . "')</script>";
                                        }
                                        if ($success_message != '') {
                                            echo "<script>alert('" . $success_message . "')</script>";
                                        }
                                        */ ?>


                    <h4 class="contact-head">Preencha os campos abaixo</h4>
                    <div class="row">
                        <div class="col">
                            <?php if (!empty($error_message)): ?>
                                <div class="alert alert-danger" role="alert">
                                    Erro ao enviar mensagem.
                                </div>
                            <?php elseif (!empty($success_message)): ?>
                                <div class="alert alert-success" role="alert">
                                    <?= nl2br($success_message) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="contact-form">

                        <form action="<?php echo BASE_URL . 'contact.php'; ?>" method="post">
                            <?php $csrf->echoInputField(); ?>
                            <div class="form-group">
                                <label for="">Nome completo*</label>
                                <input type="text" class="form-control" name="visitor_name" placeholder="Nome completo">
                                <span class="help-block text-danger"><?= $error_visitor_name ?? '' ?></span>
                            </div>

                            <div class="form-group">
                                <label for="">Número de telefone*</label>
                                <input type="text" class="form-control" name="visitor_phone"
                                       placeholder="Número de telefone">
                                <span class="help-block text-danger"><?= $error_visitor_phone ?? '' ?></span>
                            </div>

                            <div class="form-group">
                                <label for="">E-mail*</label>
                                <input type="text" class="form-control" name="visitor_email" placeholder="E-mail">
                                <span class="help-block text-danger"><?= $error_visitor_email ?? '' ?></span>
                            </div>


                            <div class="form-group">
                                <label for="">Mensagem*</label>
                                <textarea class="form-control" name="visitor_comment" rows="3"></textarea>
                                <span class="help-block text-danger"><?= $error_visitor_comment ?? '' ?></span>
                            </div>

                            <button type="submit" class="btn btn-primary" name="form_contact">Enviar</button>
                        </form>
                    </div>
                </div>

                <div class="col-md-6">
                    <!--<h3 class="contact-head">Encontre-nos no mapa</h3>
                    <div class="map-area">
                        <?php /*echo $contact_map_iframe; */ ?>
                    </div>-->
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>