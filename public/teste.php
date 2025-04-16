<?php

// Update the path below to your autoload.php,
// see https://getcomposer.org/doc/01-basic-usage.md
//require_once '/path/to/vendor/autoload.php';
require_once('header.php');

use Twilio\Rest\Client;

$sid    = $_ENV['TWILIO_ACCOUNT_SID'];
$token  = $_ENV['TWILIO_AUTH_TOKEN'];
$twilio = new Client($sid, $token);

$message = $twilio->messages
    ->create("whatsapp:+5521981001725", // to
        array(
            "from" => "whatsapp:+14155238886",
            "body" => $_GET['msg']
        )
      );

echo '<pre>';var_dump($message->sid);exit;
