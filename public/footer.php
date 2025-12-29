<?php

/**
 * @var PDO $pdo
 * @var string $error_message1
 * @var string $success_message1
 */

$statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
$statement->execute();
$row = $statement->fetch(PDO::FETCH_ASSOC);

$footer_about = $row['footer_about'] ?? '';
$footer_copyright = $row['footer_copyright'] ?? '';
$contact_address = $row['contact_address'] ?? '';
$contact_email = $row['contact_email'] ?? '';
$contact_phone = $row['contact_phone'] ?? '';
$total_recent_news_footer = $row['total_recent_news_footer'] ?? '';
$total_popular_news_footer = $row['total_popular_news_footer'] ?? '';
$total_recent_news_sidebar = $row['total_recent_news_sidebar'] ?? '';
$total_popular_news_sidebar = $row['total_popular_news_sidebar'] ?? '';
$total_recent_news_home_page = $row['total_recent_news_home_page'] ?? '';
$newsletter_title = $row['newsletter_title'] ?? '';
$newsletter_text = $row['newsletter_text'] ?? '';
$newsletter_photo = $row['newsletter_photo'] ?? '';
$newsletter_status = $row['newsletter_status'] ?? '';
$color_front_end = $row['color_front_end'] ?? '102040';


if ($newsletter_status == 'Show' && isset($_POST['form_subscribe'])) {

    if (empty($_POST['email_subscribe'])) {
        $valid = 0;
        $error_message1 .= 'O endereço de e-mail não pode estar vazio';
    } else {
        if (filter_var($_POST['email_subscribe'], FILTER_VALIDATE_EMAIL) === false) {
            $valid = 0;
            $error_message1 .= 'O endereço de e-mail deve ser válido';
        } else {
            $statement = $pdo->prepare("SELECT * FROM tbl_subscriber WHERE subs_email=?");
            $statement->execute([$_POST['email_subscribe']]);
            $total = $statement->rowCount();
            if ($total) {
                $valid = 0;
                $error_message1 .= 'O endereço de e-mail já existe';
            } else {
                // Sending email to the requested subscriber for email confirmation
                // Getting activation key to send via email. also it will be saved to database until user click on the activation link.
                $key = md5(uniqid(rand(), true));

                // Getting current date
                $current_date = date('Y-m-d');

                // Getting current date and time
                $current_date_time = date('Y-m-d H:i:s');

                // Inserting data into the database
                $statement = $pdo->prepare("INSERT INTO tbl_subscriber (subs_email,subs_date,subs_date_time,subs_hash,subs_active) VALUES (?,?,?,?,?)");
                $statement->execute([$_POST['email_subscribe'], $current_date, $current_date_time, $key, 0]);

                // Sending Confirmation Email
                $to = $_POST['email_subscribe'];
                $subject = 'Confirmação de E-mail do Assinante';

                // Getting the url of the verification link
                $verification_url = BASE_URL . 'verify.php?email=' . $to . '&key=' . $key;

                $template = file_get_contents('template_email_subscriber.php');
                $message = str_replace(['{{ color }}', '{{ message }}'], [$color_front_end, $verification_url], $template);

                $headers = 'From: ' . $contact_email . "\r\n" .
                        'Reply-To: ' . $contact_email . "\r\n" .
                        'X-Mailer: PHP/' . phpversion() . "\r\n" .
                        "MIME-Version: 1.0\r\n" .
                        "Content-Type: text/html; charset=utf-8\r\n";

                // Sending the email
                mail($to, $subject, $message, $headers);

                $success_message1 = 'Verifique seu e-mail e confirme sua assinatura.';
            }
        }
    }
}


// Getting and showing all the social media icon URL from the database
$statement = $pdo->prepare("SELECT * FROM tbl_social");
$statement->execute();
$resultSocial = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare("SELECT * FROM tbl_page");
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

$page_name_about = '';
$page_name_disclaimer = '';
$page_name = '';
$page_content = '';
$page_name_term = '';
$page_name_privacy = '';
foreach ($result as $row) {
    if ($row['page_id'] == 1) {
        $page_name_about = $row['page_name'];
    }
    if ($row['page_id'] == 6) {
        $page_name_disclaimer = $row['page_name'];
    }
    if ($row['page_id'] == 7) {
        $page_name = $row['page_name'];
        $page_content = $row['page_content'];
        $page_name_term = $row['page_name'];
    }
    if ($row['page_id'] == 8) {
        $page_name_privacy = $row['page_name'];
    }
}

if ($newsletter_status == 'Show'): ?>
    <div class="newsletter-area"
         style="background-image: url(<?= BASE_URL . 'assets/uploads/' . $newsletter_photo ?>);">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="newsletter-headline">
                        <h2><?= $newsletter_title ?></h2>
                        <?php if ($newsletter_text != ''): ?>
                            <p><?= nl2br($newsletter_text) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="newsletter-submit">
                        <?php if ($error_message1 != ''): ?>
                            <script>alert('<?= $error_message1 ?>')</script>
                        <?php endif; ?>
                        <?php if ($success_message1 != ''): ?>
                            <script>alert('<?= $success_message1 ?>')</script>
                        <?php endif; ?>
                        <form action="" method="post">
                            <input type="text" placeholder="Digite seu e-mail" name="email_subscribe" aria-label="...">
                            <input type="submit" value="Enviar" name="form_subscribe">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div id="modal_cookies" class="modal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <ul class="nav nav-tabs nav-justified mb-3" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="mc_alert_tab" data-bs-toggle="tab"
                                data-bs-target="#mc_alert_tab_pane" type="button" role="tab"
                                aria-controls="mc_alert_tab_pane" aria-selected="true">Aviso de cookies
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="mc_privacy_policy_tab" data-bs-toggle="tab"
                                data-bs-target="#mc_privacy_policy_tab_pane" type="button" role="tab"
                                aria-controls="mc_privacy_policy_tab_pane" aria-selected="false">Política de privacidade
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="mc_preferences_tab" data-bs-toggle="tab"
                                data-bs-target="#mc_preferences_tab_pane" type="button" role="tab"
                                aria-controls="mc_preferences_tab_pane" aria-selected="false">Preferências
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane show active" id="mc_alert_tab_pane" role="tabpanel"
                         aria-labelledby="mc_alert_tab" tabindex="0">
                        <p>
                            Quando você acessa este site, podem ser coletados alguns dados relacionados ao seu
                            dispositivo, bem como cookies, a fim de que possamos operacionalizar os nossos sistemas e
                            fornecer conteúdos personalizados para você. Para saber mais sobre cookies acesse a nossa
                            Política de Privacidade.
                        </p>
                        <p>
                            Para aceitar, clique no botão "Aceitar Cookies", ou, caso não aceite, personalize as suas
                            preferências.
                        </p>
                        <div class="modal-footer">
                            <button type="button" id="mc_confirm" class="btn btn-primary" onclick="aceitarCookies()">
                                Aceitar cookies
                            </button>
                            <button type="button" id="mc_customize" class="btn btn-secondary"
                                    onclick="irParaPersonalizarCookies()">Personalizar cookies
                            </button>
                        </div>
                    </div>
                    <div class="tab-pane" id="mc_privacy_policy_tab_pane" role="tabpanel"
                         aria-labelledby="mc_privacy_policy_tab" tabindex="0">
                        <div class="card" style="height: 370px;">
                            <div class="card-body overflow-y-scroll p-5">
                                <?= $page_content ?>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane" id="mc_preferences_tab_pane" role="tabpanel"
                         aria-labelledby="mc_preferences_tab" tabindex="0">
                        <p>
                            Cookies são pequenos arquivos de texto armazenados no computador ou dispositivos móveis do
                            usuário. Os cookies armazenam informações relacionadas à sua navegação em nosso site, como a
                            sua opção de idioma, seu tipo de navegador, entre outros. Isso nos permite facilitar a sua
                            experiência, já que não necessitaremos solicitar, de maneira reiterada, uma mesma
                            informação. Essas informações são utilizadas apenas para podermos aprimorar o gerenciamento
                            do conteúdo disponível em nosso site.
                        </p>


                        <ul class="list-group">
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-auto">
                                        <button class="btn btn-link shadow-none" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#mc_collapse_1" aria-expanded="false"
                                                aria-controls="mc_collapse_1">
                                            <i class="fa fa-plus me-2"></i>Cookies necessários
                                        </button>
                                    </div>
                                    <div class="form-check form-switch">
                                        <label>
                                            <input class="form-check-input" type="checkbox" role="switch" checked
                                                   disabled>
                                        </label>
                                    </div>
                                </div>
                                <div class="collapse mc_collapsible" id="mc_collapse_1">
                                    <div class="card">
                                        <div class="card-body">
                                            Esses cookies (sessão de usuário e geolocalização) são considerados
                                            fundamentais para viabilizar a manutenção do nosso site e a sua navegação.
                                            Caso deseje prosseguir, não será possível desabilitar os cookies
                                            necessários.
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-auto">
                                        <button class="btn btn-link shadow-none" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#mc_collapse_2" aria-expanded="false"
                                                aria-controls="mc_collapse_2">
                                            <i class="fa fa-plus me-2"></i>Cookies de desempenho
                                        </button>
                                    </div>
                                    <div class="form-check form-switch">
                                        <label for="cw_checkbox_2"></label>
                                        <input class="form-check-input" type="checkbox" role="switch"
                                               id="cw_checkbox_2">
                                    </div>
                                </div>
                                <div class="collapse mc_collapsible" id="mc_collapse_2">
                                    <div class="card">
                                        <div class="card-body">
                                            Esses cookies coletam informações sobre como você utiliza o nosso site,
                                            assim podemos saber quais são as páginas mais e menos relevantes e melhorar
                                            o seu desempenho. Esses tipos de cookies não coletam dados que identifiquem
                                            você pessoalmente, ou seja, todas as informações reunidas por esses cookies
                                            são coletadas de forma anônima <strong>(Não utilizados nesta versão do
                                                site)</strong>.
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-auto">
                                        <button class="btn btn-link shadow-none" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#mc_collapse_3" aria-expanded="false"
                                                aria-controls="mc_collapse_3">
                                            <i class="fa fa-plus me-2"></i>Cookies de funcionalidades
                                        </button>

                                    </div>
                                    <div class="form-check form-switch">
                                        <label for="cw_checkbox_3"></label>
                                        <input class="form-check-input" type="checkbox" role="switch"
                                               id="cw_checkbox_3">
                                    </div>
                                </div>
                                <div class="collapse mc_collapsible" id="mc_collapse_3">
                                    <div class="card">
                                        <div class="card-body">
                                            Esse tipo de cookies nos permite lembrar as suas preferências,
                                            possibilitando a adequação da forma por meio da qual exibimos o nosso
                                            conteúdo <strong>(Não utilizados nesta versão do site)</strong>.
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-auto">
                                        <button class="btn btn-link shadow-none" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#mc_collapse_4" aria-expanded="false"
                                                aria-controls="mc_collapse_4">
                                            <i class="fa fa-plus me-2"></i>Cookies de publicidade
                                        </button>
                                    </div>
                                    <div class="form-check form-switch">
                                        <label for="cw_checkbox_4"></label>
                                        <input class="form-check-input" type="checkbox" role="switch"
                                               id="cw_checkbox_4">
                                    </div>
                                </div>
                                <div class="collapse mc_collapsible" id="mc_collapse_4">
                                    <div class="card">
                                        <div class="card-body">
                                            Esses cookies podem ser definidos em conjunto com parceiros publicitários,
                                            permitindo a criação de anúncios capazes de melhor atender aos seus
                                            interesses e preferências. Para isso, serão utilizados apenas a
                                            identificação exclusiva do seu navegador e dispositivo da internet, sem
                                            qualquer informação que o identifique diretamente <strong>(Não utilizados
                                                nesta versão do site)</strong>.
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>

                        <div class="modal-footer">
                            <button type="button" id="mc_refuse" class="btn btn-danger" onclick="rejeitarCookies()">
                                Rejeitar todos
                            </button>
                            <button type="button" id="mc_confirm_customize" class="btn btn-primary"
                                    onclick="aceitarCookiesPersonalizados()">Aceitar minhas escolhas
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const modalCookies = new bootstrap.Modal('#modal_cookies');
    if (localStorage.getItem('cp_cookies') === null) {
        modalCookies.show(true);
    }

    const aceitarCookies = () => {
        salvarConfiguracoesDeCookies({
            needed: true,
            performance: true,
            functionality: true,
            advertising: true,
        });
    };

    const aceitarCookiesPersonalizados = () => {
        salvarConfiguracoesDeCookies({
            needed: true,
            performance: document.getElementById('cw_checkbox_2').checked,
            functionality: document.getElementById('cw_checkbox_3').checked,
            advertising: document.getElementById('cw_checkbox_4').checked,
        });
    };

    const rejeitarCookies = () => {
        salvarConfiguracoesDeCookies({
            needed: false,
            performance: false,
            functionality: false,
            advertising: false,
        });
    };

    function salvarConfiguracoesDeCookies(config) {
        localStorage.setItem('cp_cookies', JSON.stringify(config));
        modalCookies.hide();
    }

    const tabTrigger = new bootstrap.Tab(document.querySelector('#mc_preferences_tab'));
    const irParaPersonalizarCookies = () => {
        tabTrigger.show();
    };

    const mcCollapsibles = document.getElementsByClassName('mc_collapsible');
    for (const mcCollapsible of mcCollapsibles) {
        mcCollapsible.addEventListener('show.bs.collapse', event => {
            const button = event.target.previousElementSibling.querySelector('button')
            button.innerHTML = button.innerHTML.replace('plus', 'minus');
        });
        mcCollapsible.addEventListener('hide.bs.collapse', event => {
            const button = event.target.previousElementSibling.querySelector('button')
            button.innerHTML = button.innerHTML.replace('minus', 'plus');
        });
    }

</script>

<div class="footer-area">
    <div class="container">
        <div class="row justify-content-around">
            <div class="col-md-6 col-sm-6">
                <div class="footer-item footer-service">
                    <h2>Contato</h2>
                    <ul>
                        <li>E-mail: <?= $contact_email ?></li>
                        <li>Fale conosco: <a href="contact.php"><u>clique aqui</u></a></li>
                        <li>Fale com o DPO: <a href="mailto:dpo@carepeople.com.br"><u>dpo@carepeople.com.br</u></a></li>
                        <!-- <li>WhatsApp: <a href="https://api.whatsapp.com/send?phone=5521981001725&text=teste" target="_blank">https://api.whatsapp.com</a></li> -->
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="footer-item footer-service">
                    <h2>Mídias Sociais</h2>
                    <div class="footer-social-link">
                        <ul>
                            <?php foreach ($resultSocial as $row):
                                if ($row['social_url'] != ''): ?>
                                    <li>
                                        <a href="<?= $row['social_url'] ?>"
                                           style="background: <?= $row['social_color'] ?> !important;">
                                            <i class="<?= $row['social_icon'] ?>"></i></a>
                                    </li>
                                <?php endif;
                            endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row copyright">
            <div class="col-md-6">
                <div class="left">
                    <p><?= $footer_copyright ?></p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="right">
                    <ul>
                        <li>
                            <a data-bs-toggle="modal" data-bs-target="#modal_terms"><?= $page_name_term ?></a>
                        </li>
                        <li><a href="<?= BASE_URL ?>como-funciona.php"><?= $page_name_about ?></a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>

<div id="modal_terms" class="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title d-none d-md-block"><?= $page_name ?></h4>
                <h3 class="modal-title d-block d-md-none"><?= $page_name ?></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><?= $page_content ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>


<?php
// Load More button working
// Finding out the total number of load more buttons to show in a page
global $count_child;
$cur_page = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);
if ($cur_page == 'search.php') {
    if ($count_child > 6) {
//				$rest = $total_res-6;
        $rest = $count_child - 6;
        if ($rest % 2 == 0) {
            $final = $rest / 2;
        } else {
            $rest = $rest + 1;
            $final = $rest / 2;
        }
    } else {
        $final = 0;
    }
}

?>

</body>
</html>