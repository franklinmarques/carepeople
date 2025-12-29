<?php

/****************************************************
 * WEBHOOK DE CAPTURA DE LEADS CAREPEOPLE
 * Recebe mensagens do WhatsApp / Bot
 * Salva o primeiro contato do cliente no banco
 ****************************************************/

/**
 * CONFIGURAÇÕES BÁSICAS
 */

use App\Services\Container;

include('../bootstrap.php');

/**
 * @var PDO $pdo
 */
$container = new Container();
$pdo = $container->get('pdo');

// Data e hora exata do contato
$dataHoraContato = date('Y-m-d H:i:s');

/**
 * CAPTURA DO JSON RECEBIDO NO WEBHOOK
 */
$dados = json_decode(file_get_contents('php://input'), false);

// Validação básica
if (!$dados) {
    http_response_code(400);
    echo json_encode([
        'status' => false,
        'erro' => 'JSON inválido'
    ]);
    exit;
}


/**
 * EXTRAÇÃO DOS DADOS DO LEAD
 *
 */
$nome = $dados->nome ?? null; // Nome do cliente
$contato = $dados->contato ?? null; // WhatsApp do cliente
$mensagem = $dados->mensagem ?? null; // Mensagem enviada
$etapa = $dados->hash ?? null; // Etapa do fluxo/bot
$instancia = $dados->instancia ?? null; // Instância WhatsApp


/**
 *  VALIDAÇÃO DOS CAMPOS OBRIGATÓRIOS
 */
if (!$contato) {
    echo json_encode([
        'status' => false,
        'erro' => 'Contato não informado'
    ]);
    exit;
}


/**
 * EXEMPLO DE REGRA DE NEGÓCIO
 * Só salva lead se estiver numa etapa específica do bot
 */
if ($etapa === 'CODIGO DO BOT') {

    /**
     *  VERIFICA SE O LEAD JÁ EXISTE
     * (evita duplicar pelo telefone)
     */
    $verifica = $pdo->prepare("
        SELECT id 
        FROM tbl_leads 
        WHERE contato = :contato
        LIMIT 1
    ");
    $verifica->bindValue(':contato', $contato);
    $verifica->execute();

    if ($verifica->fetch()) {
        // Lead já existe
        echo json_encode([
            'status' => true,
            'mensagem' => 'Lead já cadastrado'
        ]);
        exit;
    }


    /**
     *  INSERÇÃO DO LEAD NO BANCO
     */
    $insert = $pdo->prepare("
        INSERT INTO tbl_leads (
            nome,
            contato,
            mensagem_inicial,
            instancia,
            etapa,
            data_contato
        ) VALUES (
            :nome,
            :contato,
            :mensagem,
            :instancia,
            :etapa,
            :data_contato
        )
    ");

    $insert->bindValue(':nome', $nome);
    $insert->bindValue(':contato', $contato);
    $insert->bindValue(':mensagem', $mensagem);
    $insert->bindValue(':instancia', $instancia);
    $insert->bindValue(':etapa', $etapa);
    $insert->bindValue(':data_contato', $dataHoraContato);

    if ($insert->execute()) {
        echo json_encode([
            'status' => true,
            'mensagem' => 'Lead capturado com sucesso',
            'data_contato' => $dataHoraContato
        ]);
    } else {
        echo json_encode([
            'status' => false,
            'erro' => 'Erro ao salvar lead'
        ]);
    }

} else {
    /**
     * Etapa diferente, não salva
     */
    echo json_encode([
        'status' => true,
        'mensagem' => 'Etapa não configurada para captura'
    ]);
}
