<?php

// Update the path below to your autoload.php,
// see https://getcomposer.org/doc/01-basic-usage.md
//require_once '/path/to/vendor/autoload.php';
require_once('header.php');

$success_message = $error_message = $phone = $message = '';

if (isset($_POST['form'])) {
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.enviame.com.br/whatsapp/enviar/texto',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode([
            'instancia' => 'TgQGcv3mp6IN-AzG1gi5P-fGxhCalBOTjK',
            'token' => 'rh5sCDXU-vylZ-VRswrLZK',
            'mensagem' => $_POST['message'],
            'para' => [$_POST['phone']],
            'delay' => '3',
        ]),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
        ],
    ]);

    $response = curl_exec($curl);

    curl_close($curl);

//    echo '<pre>';
//    var_dump($response);
//    echo '</pre>';

    if ($response->mensagem === 'sucesso') {
        $success_message = 'Mensagem enviada com sucesso, verifique o seu WhatsApp!';
    } elseif ($response->mensagem === 'erro') {
        $error_message .= 'Erro ao enviar mensagem.';
    }
}
/*use Twilio\Rest\Client;


if (isset($_POST['form'])) {
    $sid = $_ENV['TWILIO_ACCOUNT_SID'];
    $token = $_ENV['TWILIO_AUTH_TOKEN'];
    $twilio = new Client($sid, $token);
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    $twilioMessage = $twilio->messages
        ->create("whatsapp:+" . (strlen($phone) > 12 ? '' : '55') . $phone, // to
            [
                'from' => "whatsapp:+{$_ENV['TWILIO_PHONE_NUMBER']}",
                'body' => $message,
            ]
        );

    if ($twilioMessage->errorCode > 0) {
        $error_message .= 'Erro ao enviar mensagem: ' . $twilioMessage->errorMessage;
    } else {
        $success_message = 'Mensagem enviada com sucesso, verifique o seu WhatsApp';
    }
}*/

?>

<div class="container-fluid mt-3">
    <h3 class="text-center">Teste de envio de mensagem para o WhatsApp</h3>
    <?php if ($error_message): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error_message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($success_message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $success_message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <form action="" method="post">
        <div class="row">
            <div class="col-12 col-md-6 mb-3">
                <label for="phone" class="control-label">Telefone</label>
                <input type="text" name="phone" id="phone" class="form-control" value="<?= $phone ?>">
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-6 mb-3">
                <label for="message" class="control-label">Mensagem</label>
                <textarea name="message" id="message" class="form-control" rows="5"><?= $message ?></textarea>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-6 mb-5">
                <button type="submit" class="btn btn-success pull-left" name="form">Enviar</button>
            </div>
        </div>
    </form>
</div>

<?php
require_once('scripts_js.php');
require_once('footer.php');
?>
