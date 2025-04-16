<?php

// Update the path below to your autoload.php,
// see https://getcomposer.org/doc/01-basic-usage.md
//require_once '/path/to/vendor/autoload.php';
require_once('header.php');

use Twilio\Rest\Client;

$success_message = $error_message = '';

if (isset($_POST['form'])) {
    $sid = $_ENV['TWILIO_ACCOUNT_SID'];
    $token = $_ENV['TWILIO_AUTH_TOKEN'];
    $twilio = new Client($sid, $token);
    $from = $_SESSION['user']['phone'] ?? '14155238886';

    $twilioMessage = $twilio->messages
        ->create("whatsapp:+{$_POST['phone']}", // to
            array(
                'from' => "whatsapp:+$from",
                'body' => $_POST['message']
            )
        );

    if ($twilioMessage->errorCode > 0) {
        $error_message .= 'Erro ao enviar mensagem: ' . $twilioMessage->errorMessage;
    } else {
        $success_message = 'Mensagem enviada com sucesso, verifique o seu WhatsApp';
    }
}

?>

<?php if ($error_message): ?>
    <div class="callout callout-danger">
        <p><?= $error_message ?></p>
    </div>
<?php endif; ?>

<?php if ($success_message): ?>
    <div class="callout callout-success">
        <p><?= $success_message ?></p>
    </div>
<?php endif; ?>

<form action="#" method="post">
    <div class="row">
        <div class="col-12">
            <label for="phone" class="control-label">Telefone</label>
            <input type="text" name="phone" id="phone">
        </div>
        <div class="col-12">
            <label for="message" class="control-label">Mensagem</label>
            <textarea name="message" id="message"></textarea>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-success pull-left" name="form">Enviar</button>
        </div>
    </div>
</form>
