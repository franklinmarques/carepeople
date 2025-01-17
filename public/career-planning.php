<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once('header.php');

//require 'phpmailer/src/Exception.php';
//require 'phpmailer/src/PHPMailer.php';
//require 'phpmailer/src/SMTP.php';

?>

<?php
// Getting the detailed data of a page from page slug
$statement = $pdo->prepare("SELECT * FROM tbl_page WHERE page_id=?");
$statement->execute(array(7));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
    $page_name = $row['page_name'];
    $page_content = $row['page_content'];
    $banner = $row['banner'];
    $status = $row['status'];
}

// If a page is not active, redirect the user while direct URL press
if ($status == 'Inactive') {
//    header('location: ' . BASE_URL);
//    exit;
}

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$result = $statement->fetch(PDO::FETCH_ASSOC);
$receive_email = $result['receive_email'];
$receive_email_subject = $result['receive_email_subject'];
$receive_email_thank_you_message = $result['receive_email_thank_you_message'];
$color_front_end = $result['color_front_end'];

?>

    <style>

        #title, #title_mobile {
            color: <?php echo '#' . $color_front_end; ?> !important;
        }

        #btn_back, #btn_back_mobile {
            background-color: <?php echo '#' . $color_front_end; ?> !important;
            border-color: <?php echo '#' . $color_front_end; ?> !important;
            color: #fff;
            border-radius: 8px;
        }

        .categories ul li {
            margin: 15px 20px;
        }

        .categories ul li a {
            font-weight: bold;
        }

        @media only screen and (max-width: 767px) {
            #title {
                font-size: 12px;
            }
        }

    </style>


    <!--Banner Start-->
    <div class="banner-slider" style="background-image: url(<?php echo BASE_URL; ?>assets/uploads/plano-de-vida-2.jpg)">
        <div class="bg"></div>
        <div class="bannder-table">
            <div class="banner-text">
                <h1></h1>
            </div>
        </div>
    </div>
    <!--Banner End-->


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


    <div class="contact-area bg-area">
        <div class="container">
            <div class="row">
                <div class="col">

                    <?php
                    // After form submit checking everything for email sending
                    if (isset($_POST['form_contact'])) {
                        $error_message = '';
                        $success_message = '';

                        $valid = 1;

                        $error_visitor_name = '';
                        $error_visitor_phone = '';
                        $error_visitor_email = '';
                        $error_visitor_comment = '';
                        $error_visitor_service = '';

                        if (empty($_POST['visitor_name'])) {
                            $valid = 0;
                            $error_visitor_name = 'Por favor, insira seu nome.';
                            $error_message .= 'Por favor, insira seu nome.' . chr(10);
                        }

                        if (empty($_POST['visitor_phone'])) {
                            $valid = 0;
                            $error_visitor_phone = 'Por favor, digite seu número de telefone.';
                            $error_message .= 'Por favor, digite seu número de telefone.' . chr(10);
                        }


                        if (empty($_POST['visitor_email'])) {
                            $valid = 0;
                            $error_visitor_email = 'Por favor, digite o seu endereço de e-mail.';
                            $error_message .= 'Por favor, digite o seu endereço de e-mail.' . chr(10);
                        } else {
                            // Email validation check
                            if (!filter_var($_POST['visitor_email'], FILTER_VALIDATE_EMAIL)) {
                                $valid = 0;
                                $error_visitor_email = 'Por favor insira um endereço de e-mail válido.';
                                $error_message .= 'Por favor insira um endereço de e-mail válido.' . chr(10);
                            }
                        }

                        /*if (empty($_POST['visitor_service'])) {
                            $valid = 0;
                            $error_visitor_service = 'Por favor, selecione um ou mais serviços.';
                            $error_message .= 'Por favor, selecione um ou mais serviços.' . chr(10);
                        }*/

                        if (empty($_POST['visitor_comment'])) {
                            $valid = 0;
                            $error_visitor_comment = 'Por favor, insira seu comentário.';
                            $error_message .= 'Por favor, insira seu comentário.' . chr(10);
                        }

                        if ($valid == 1) {

                            $visitor_name = strip_tags($_POST['visitor_name']);
                            $visitor_email = strip_tags($_POST['visitor_email']);
                            $visitor_phone = strip_tags($_POST['visitor_phone']);
                            $arrVisitorServices = $_POST['visitor_service'] ?? [];
                            $visitor_services = '<ul>';
                            foreach ($arrVisitorServices as $visitorService) {
                                $visitor_services .= '<li>' . strip_tags($visitorService) . '</li>';
                            }
                            $visitor_services .= '</ul>';
                            $visitor_comment = strip_tags($_POST['visitor_comment']);

                            $rows = [
                                'visitor_name' => $visitor_name,
                                'visitor_email' => $visitor_email,
                                'visitor_phone' => $visitor_phone,
                                'visitor_services' => $visitor_services,
                                'visitor_comment' => $visitor_comment
                            ];

                            // sending email
                            $to_admin = $receive_email;
                            $subject = $receive_email_subject;


                            $mail = new PHPMailer(true);

                            try {
                                $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE role=? ORDER BY id ASC");
                                $statement->execute(['Admin']);
                                $admin = $statement->fetch(PDO::FETCH_ASSOC);

                                $mail->setLanguage('br');
                                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//                                $mail->setFrom('contato@profissionaisenegocios.com.br', 'P&N - Profissionais & Negócios');
                                $mail->setFrom($visitor_email, $visitor_name);
                                $mail->Subject = 'Solicitação de Planejamento de Carreira';
                                $mail->isHTML(true);
                                $mail->msgHTML(file_get_contents('template_email_career_planning.php'), __DIR__);
//                                $mail->addAddress($admin['email'], $admin['name']);
                                $mail->addAddress($receive_email, 'CarePeople');
                                foreach ($rows as $k => $row) {
                                    $mail->Body = str_replace('{{' . $k . '}}', $row, $mail->Body);
                                }
                                $mail->CharSet = 'UTF-8';
                                $mail->send();
                                $success_message = $receive_email_thank_you_message;
                            } catch (Exception $e) {
                                $error_message = $mail->ErrorInfo;
                            }

                        }
                    }
                    ?>

                    <?php
                    /*if ($error_message != '') {
                        echo "<script>alert('" . $error_message . "')</script>";
                    }
                    if ($success_message != '') {
                        echo "<script>alert('" . $success_message . "')</script>";
                    }*/
                    ?>


                    <div class="row">
                        <div class="col d-none d-md-block">
                            <h4 id="title"><strong>Para falar sobre os serviços desejados, preencha o formulário e
                                    acione "Enviar".<br>Um de nossos especialistas entrará em contato
                                    brevemente.</strong></h4>
                        </div>
                        <div class="col d-block d-md-none">
                            <h6 id="title_mobile"><strong>Para falar sobre os serviços desejados, preencha o formulário
                                    e
                                    acione "Enviar".<br>Um de nossos especialistas entrará em contato
                                    brevemente.</strong></h6>
                        </div>
                    </div>
                    <div class="row headline">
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
                        <div class="col-auto text-right align-self-center">
                            <a id="btn_back_mobile" class="btn btn-sm btn-primary" href="about.php"><i
                                        class="fa fa-long-arrow-left"></i> Área do profissional</a>
                        </div>
                    </div>
                    <hr>
                    <div class="contact-form">

                        <form accept="<?php echo BASE_URL . URL_PAGE . $_REQUEST['id']; ?>" method="post">
                            <?php $csrf->echoInputField(); ?>
                            <div class="row">
                                <div class="col-12 col-md">
                                    <div class="form-group">
                                        <label for="">Nome completo*</label>
                                        <input type="text" class="form-control" name="visitor_name"
                                               placeholder="Nome completo">
                                        <span class="help-block text-danger"><?= $error_visitor_name ?></span>
                                    </div>

                                    <div class="form-group">
                                        <label for="">Número de telefone*</label>
                                        <input type="text" class="form-control" name="visitor_phone"
                                               placeholder="Número de telefone">
                                        <span class="help-block text-danger"><?= $error_visitor_phone ?></span>
                                    </div>

                                    <div class="form-group">
                                        <label for="">E-mail*</label>
                                        <input type="text" class="form-control" name="visitor_email"
                                               placeholder="E-mail">
                                        <span class="help-block text-danger"><?= $error_visitor_email ?></span>
                                    </div>

                                    <div class="form-group">
                                        <label for="">Mensagem*</label>
                                        <textarea class="form-control" name="visitor_comment"></textarea>
                                        <span class="help-block text-danger"><?= $error_visitor_comment ?></span>
                                    </div>
                                </div>
                                <div class="col-12 col-md">
                                    <h4>Tipo de serviço desejado</h4>
                                    <br>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                               value="Análise e melhoria de currículo"
                                               name="visitor_service[]" id="visitor_service_1">
                                        <label class="form-check-label" for="visitor_service_1">
                                            Análise e melhoria de currículo
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                               value="Orientações para entrevistas"
                                               name="visitor_service[]" id="visitor_service_2">
                                        <label class="form-check-label" for="visitor_service_2">
                                            Orientações para entrevistas
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Orientações de carreira"
                                               name="visitor_service[]" id="visitor_service_3">
                                        <label class="form-check-label" for="visitor_service_3">
                                            Orientações de carreira
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="Outros"
                                               name="visitor_service[]" id="visitor_service_4">
                                        <label class="form-check-label" for="visitor_service_4">
                                            Outros (incluir na mensagem)
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <br>
                                    <button type="submit" class="btn btn-primary" name="form_contact">Enviar solicitação
                                        de contato
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>