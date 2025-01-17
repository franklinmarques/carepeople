<?php

/**
 * @var PDO $pdo
 */

require_once('header.php');

$error_message = '';
$success_message = '';

$months = [
    '01' => 'Janeiro',
    '02' => 'Fevereiro',
    '03' => 'Março',
    '04' => 'Abril',
    '05' => 'Maio',
    '06' => 'Junho',
    '07' => 'Julho',
    '08' => 'Agosto',
    '09' => 'Setembro',
    '10' => 'Outubro',
    '11' => 'Novembro',
    '12' => 'Dezembro',
];

if (isset($_POST['form_profile'])) {
    $name = $_POST['name'] ?? null;
    $role = $_POST['role'] ?? null;
    $status = $_POST['status'] ?? null;
    $plan = strlen($_POST['plan'] ?? '') > 0 ? $_POST['plan'] : null;
    $photo = $_FILES['photo']['name'] ?? null;

    $valid = 1;

    if (strlen($name ?? '') == 0) {
        $valid = 0;
        $error_message .= "Name can not be empty<br>";
    } elseif (strlen($name ?? '') > 255) {
        $valid = 0;
        $error_message .= "Name must contain up to 255 characters<br>";
    }

    if (strlen($photo ?? '') > 0) {
        $ext = pathinfo($photo, PATHINFO_EXTENSION);
        if (in_array(strtolower($ext), ['jpg', 'png', 'jpeg', 'gif']) == false) {
            $valid = 0;
            $error_message .= "You must upload jpg, jpeg, gif or png files<br>";
            $photo = null;
        } else {
            $photo = basename($photo, '.' . $ext);
        }
    } else {
        $statement = $pdo->prepare("SELECT photo FROM tbl_user WHERE id=?");
        $statement->execute([$_REQUEST['id']]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $photo = $result['photo'] ?? null;
    }

    if (!empty($_FILES['photo']['tmp_name']) and $photo) {
        if (@move_uploaded_file($_FILES['photo']['tmp_name'], 'assets/uploads/' . $photo) === false) {
            $valid = 0;
            $error_message .= "Error saving image<br>";
        }
    }

    if ($valid == 1) {
        $statement = $pdo->prepare("UPDATE tbl_user SET name=?, role=?, plan=?, status=?, photo=? WHERE id=?");
        $statement->execute([$name, $role, $plan, $status, $photo, $_REQUEST['id']]);
        $success_message = 'User profile is updated successfully.';
    }
}


if (isset($_POST['form_info'])) {
    $statement = $pdo->prepare("SELECT role FROM tbl_user WHERE id=?");
    $statement->execute([$_REQUEST['id']]);
    $actualUser = $statement->fetch(PDO::FETCH_ASSOC);

    $role = $actualUser['role'];
    $zipCode = $_POST['zip_code'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $cpf = $_POST['cpf'] ?? null;
    $cnpj = $_POST['cnpj'] ?? null;
    $rg = $_POST['rg'] ?? null;
    $office = $_POST['office'] ?? null;
    $cnpj = $_POST['cnpj'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $companyName = $_POST['company_name'] ?? null;
    $segmentId = $_POST['segment_id'] ?? null;
    $deficiencyId = $_POST['deficiency_id'] ?? 0;
    $companyURL = $_POST['company_url'] ?? 0;
    $contactName = $_POST['contact_name'] ?? 0;
    $contactRole = $_POST['contact_role'] ?? 0;
    $contactRemuneration = $_POST['contact_remuneration'] ?? 0;
    $productCategories = $_POST['product_categories'] ?? 0;

    $valid = 1;

//    if (strlen($zipCode ?? '') > 0) {
//        $zipCode = preg_replace("/[^0-9\-]/", "", $zipCode);
//        if (preg_match('/^\d{5}-\d{3}$/', $zipCode) == false) {
//            $valid = 0;
//            $error_message .= "Zip code must contain a valid format<br>";
//        }
////    } else {
////        $valid = 0;
////        $error_message .= "Zip code can not be empty<br>";
//    }
//
////    if (strlen($companyName ?? '') == 0 and in_array($role, ['Company', 'Customer'])) {
////        $valid = 0;
////        $error_message .= "Company Name can not be empty<br>";
////    } else
//        if (strlen($companyName ?? '') > 255 and in_array($role, ['Company', 'Customer'])) {
//        $valid = 0;
//        $error_message .= "Company name must contain up to 255 characters<br>";
//    }
//
//    if (in_array($role, ['Company', 'Customer'])) {
////        if (strlen($cnpj ?? '') == 0) {
////            $valid = 0;
////            $error_message .= 'CNPJ can not be empty<br>';
////        } else
//            if (preg_match('/^\d{2}\.\d{3}\.\d{3}\/\d{4}\-\d{2}$/', $cnpj) == false) {
//            $valid = 0;
//            $error_message .= "CNPJ must have a valid format<br>";
//        }
//        $cpf = null;
//    } elseif (in_array($role, ['Professional', 'Purchaser'])) {
////        if (strlen($cpf ?? '') == 0) {
////            $valid = 0;
////            $error_message .= 'O CPF é obrigatório.';
////        } else
//            if (preg_match('/^\d{3}\.\d{3}\.\d{3}\-\d{2}$/', $cpf) == false) {
//            $valid = 0;
//            $error_message .= "CPF must have a valid format<br>";
//        }
//        $cnpj = null;
//    }

    if (strlen($office ?? '') == 0) {
        $office = null;
    }

    if (strlen($segmentId ?? '') == 0) {
        $segmentId = null;
    }

    if (strlen($phone ?? '') > 50) {
        $valid = 0;
        $error_message .= "Phone must contain up to 50 characters<br>";
    }


    if ($valid == 1) {
        /*$ch = curl_init();
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_URL, "viacep.com.br/ws/{$zipCode}/json/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSLVERSION, 3);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
        $result = json_decode(curl_exec($ch));
        curl_close($ch);

        $zipCodeCity = null;
        $zipCodeState = null;
        if (isset($result->erro) or !isset($result->cep)) {
            $valid = 0;
            $error_message .= "Zip code not found<br>";
        } else {
            $zipCodeCity = $result->localidade;
            $zipCodeState = $result->uf;
        }*/

        /*$statement = $pdo->prepare("SELECT a.city_id, b.state_id
                                FROM tbl_cities a 
                                INNER JOIN tbl_states b ON b.state_id = a.state_id 
                                WHERE a.city_name=? AND b.state_code=?");
        $statement->execute([$zipCodeCity, $zipCodeState]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        $cityId = $result['city_id'] ?? null;
        $stateId = $result['state_id'] ?? null;*/

        $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
        $statement->execute([$_REQUEST['id']]);
        $actualUser = $statement->fetch(PDO::FETCH_ASSOC);

        $data = [
            $zipCode,
            $phone,
            in_array($role, ['Professional', 'Purchaser']) ? $cpf : $actualUser['cpf'],
            in_array($role, ['Professional', 'Purchaser']) ? $rg : $actualUser['rg'],
            in_array($role, ['Professional', 'Purchaser']) ? $office : $actualUser['office'],
            in_array($role, ['Company', 'Customer']) ? $cnpj : $actualUser['cnpj'],
            in_array($role, ['Company', 'Customer']) ? $companyName : $actualUser['company_name'],
            $segmentId,
            in_array($role, ['Professional', 'Purchaser']) ? $deficiencyId : $actualUser['deficiency_id'],
            in_array($role, ['Company', 'Customer']) ? $companyURL : $actualUser['company_url'],
            in_array($role, ['Company', 'Customer']) ? $contactName : $actualUser['contact_name'],
            in_array($role, ['Company', 'Customer']) ? $productCategories : $actualUser['product_categories'],
            in_array($role, ['Professional', 'Purchaser']) ? $contactRole : $actualUser['contact_role'],
            in_array($role, ['Professional', 'Purchaser']) ? $contactRemuneration : $actualUser['contact_remuneration'],
            $stateId,
            $cityId,
            $_REQUEST['id']
        ];

        $statement = $pdo->prepare("UPDATE tbl_user SET zip_code=?, phone=?, cpf=?, rg=?, office=?, cnpj=?, company_name=?, segment_id=?, deficiency_id=?, company_url=?, contact_name=?, product_categories=?, contact_role=?, contact_remuneration=?, state_id=?, city_id=? WHERE id=?");
        $statement->execute($data);
        $success_message = 'User Info is updated successfully.';
    }
}


if (isset($_POST['form_account'])) {
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? false;
    $confirmPassword = $_POST['confirm_password'] ?? false;
    $receiveOffersByEmail = $_POST['receive_offers_by_email'] ?? null;

    $valid = 1;

    if (strlen($email ?? '') == 0) {
        $valid = 0;
        $error_message .= "E-mail can not be empty<br>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $valid = 0;
        $error_message .= "E-mail is invalid<br>";
    } elseif (strlen($email ?? '') > 255) {
        $valid = 0;
        $error_message .= "E-mail must contain up to 255 characters<br>";
    } else {
        $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE email=? AND id<>?");
        $statement->execute([$email, $_REQUEST['id']]);
        $count = $statement->rowCount();
        if ($count > 0) {
            $valid = 0;
            $error_message .= "E-mail is already in use<br>";
        }
    }

    if ($password !== false) {
        if (strlen($password ?? '') == 0) {
            $valid = 0;
            $error_message .= "Password can not be empty<br>";
        } elseif (strlen($password ?? '') > 255) {
            $valid = 0;
            $error_message .= "Password must contain up to 255 characters<br>";
        }
    }

    if ($confirmPassword !== false) {
        if (strlen($confirmPassword ?? '') == 0) {
            $valid = 0;
            $error_message .= "Password confirmation can not be empty<br>";
        } elseif (strlen($confirmPassword ?? '') > 255) {
            $valid = 0;
            $error_message .= "Password confirmation must contain up to 255 characters<br>";
        } elseif ($confirmPassword !== $password) {
            $valid = 0;
            $error_message .= "Password confirmation must match the password field<br>";
        }
    }

    if ($valid == 1) {
        if ($password and $confirmPassword) {
            $statement = $pdo->prepare("UPDATE tbl_user SET email=?, password=?, receive_offers_by_email=? WHERE id=?");
            $statement->execute([$email, password_hash($password, PASSWORD_ARGON2I), $receiveOffersByEmail, $_REQUEST['id']]);
        } else {
            $statement = $pdo->prepare("UPDATE tbl_user SET email=?, receive_offers_by_email=? WHERE id=?");
            $statement->execute([$email, $receiveOffersByEmail, $_REQUEST['id']]);
        }

        $success_message = 'User Account is updated successfully.';
    }
}


if (isset($_POST['form_services'])) {
    $offers = $_POST['enable_offers'] ?? null;
    $inserts = $_POST['enable_inserts'] ?? null;
    $sponsored = $_POST['enable_sponsored'] ?? null;
    $banners = $_POST['enable_banners'] ?? null;
    $candidates = $_POST['enable_professionals'] ?? null;
    $courses = $_POST['enable_courses'] ?? null;

    $statement = $pdo->prepare("UPDATE tbl_user SET enable_offers=?, enable_inserts=?, enable_sponsored=?, enable_banners=?, enable_professionals=?, enable_courses=? WHERE id=?");
    $statement->execute([$offers, $inserts, $sponsored, $banners, $candidates, $courses, $_REQUEST['id']]);

    $success_message = 'User Account is updated successfully.';
}


if (isset($_POST['form_plans'])) {

    foreach ($_POST as $key => $value) {
        if (strlen($value ?? '') == 0) {
            $_POST[$key] = null;
        } elseif (str_contains($key, 'total_views_')) {
            $_POST[$key] = str_replace(['.', ','], ['', '.'], $value);
        }
    }

    $data = [
        $_POST['plan_1'] ?? null,
        $_POST['plan_2'] ?? null,
        $_POST['plan_3'] ?? null,
        $_POST['plan_4'] ?? null,
        $_POST['plan_5'] ?? null,
        $_POST['plan_6'] ?? null,
        $_POST['plan_7'] ?? null,
        $_POST['plan_8'] ?? null,
        $_POST['plan_9'] ?? null,
        $_POST['plan_10'] ?? null,
        $_POST['plan_11'] ?? null,
        $_POST['plan_12'] ?? null,
        $_POST['total_views_plan_1'] ?? null,
        $_POST['total_views_plan_2'] ?? null,
        $_POST['total_views_plan_3'] ?? null,
        $_POST['total_views_plan_4'] ?? null,
        $_POST['total_views_plan_5'] ?? null,
        $_POST['total_views_plan_6'] ?? null,
        $_POST['total_views_plan_7'] ?? null,
        $_POST['total_views_plan_8'] ?? null,
        $_POST['total_views_plan_9'] ?? null,
        $_POST['total_views_plan_10'] ?? null,
        $_POST['total_views_plan_11'] ?? null,
        $_POST['total_views_plan_12'] ?? null,
        $_REQUEST['id'],
    ];

    try {
        $statement = $pdo->prepare("UPDATE tbl_plan_management 
                                             SET plan_1=?, plan_2=?, plan_3=?, plan_4=?, plan_5=?, plan_6=?, 
                                                 plan_7=?, plan_8=?, plan_9=?, plan_10=?, plan_11=?, plan_12=?,
                                                 total_views_plan_1=?, total_views_plan_2=?, total_views_plan_3=?, 
                                                 total_views_plan_4=?, total_views_plan_5=?, total_views_plan_6=?, 
                                                 total_views_plan_7=?, total_views_plan_8=?, total_views_plan_9=?, 
                                                 total_views_plan_10=?, total_views_plan_11=?, total_views_plan_12=? 
                                             WHERE user_id=?");
        $statement->execute($data);
        $success_message = 'User Plans is updated successfully.';
    } catch (Exception $e) {
        $error_message = 'User Plans cannot be updated.';
    }
}

?>

<?php
if (!isset($_REQUEST['id'])) {
    header('location: logout.php');
    exit;
} else {
    // Check the id is valid or not
    $statement = $pdo->prepare("SELECT * FROM tbl_user WHERE id=?");
    $statement->execute(array($_REQUEST['id']));
    $total = $statement->rowCount();
    $user = $statement->fetch(PDO::FETCH_ASSOC);
    if (empty($user)) {
        header('location: logout.php');
        exit;
    }
}


$statement = $pdo->prepare("SELECT * FROM tbl_states ORDER BY state_name ASC");
$statement->execute();
$states = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare('SELECT a.city_id, a.city_name
                                     FROM tbl_cities a
                                     INNER JOIN tbl_states b ON b.state_id = a.state_id
                                     WHERE b.state_id=?');
$statement->execute([$user['state_id']]);
$cities = $statement->fetchAll();


$statement = $pdo->prepare('SELECT * FROM tbl_segments ORDER BY segment_name ASC');
$statement->execute();
$segments = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare('SELECT * FROM tbl_deficiency ORDER BY FIELD(id, 0, id), name ASC');
$statement->execute();
$deficiencies = $statement->fetchAll(PDO::FETCH_ASSOC);


$statement = $pdo->prepare('SELECT * FROM tbl_plans ORDER BY plan_id ASC');
$statement->execute();
$plans = $statement->fetchAll(PDO::FETCH_ASSOC);
$planValues = [];
foreach ($plans as $plan) {
    $planValues[$plan['plan_id']] = $plan['plan_value'];
}


$statement = $pdo->prepare("SELECT * FROM tbl_plan_management WHERE user_id=? AND is_active=1 ORDER BY created_at DESC");
$statement->execute([$_REQUEST['id']]);
$planManagement = $statement->fetch(PDO::FETCH_ASSOC);

?>

<section class="content-header">
    <div class="content-header-left">
        <h1>Edit <?php echo $user['name'] ?? 'User'; ?></h1>
    </div>
    <div class="content-header-right">
        <a href="user.php" class="btn btn-primary btn-sm">View All</a>
    </div>
</section>

<section class="content" style="min-height:auto;margin-bottom: -30px;">
    <div class="row">
        <div class="col">
            <?php if ($error_message): ?>
                <div class="callout callout-danger">

                    <p>
                        <?php echo $error_message; ?>
                    </p>
                </div>
            <?php endif; ?>

            <?php if ($success_message): ?>
                <div class="callout callout-success">

                    <p><?php echo $success_message; ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="content">

    <div class="row">
        <div class="col">

            <div class="nav-tabs-custom arr-nav">
                <ul class="nav nav-tabs">
                    <li class="nav-item"><a class="nav-link active" href="#tab_1" data-toggle="tab">Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tab_2" data-toggle="tab">Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tab_3" data-toggle="tab">Access</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tab_4" data-toggle="tab">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tab_5" data-toggle="tab">Plano ativo</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tab_6" data-toggle="tab">Histórico</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tab_7" data-toggle="tab">Boletos</a></li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane active" id="tab_1">
                        <form class="form-horizontal" action="" method="post" enctype="multipart/form-data">
                            <div class="box box-info">
                                <div class="box-body">
                                    <div class="form-group row mb-2">
                                        <label for="" class="col-sm-2 control-label text-right"><strong>Existing
                                                Photo</strong></label>
                                        <div class="col-sm-6" style="padding-top:6px;">
                                            <?php if ($user['photo']) : ?>
                                                <img src="../assets/uploads/<?php echo $user['photo']; ?>"
                                                     class="existing-photo" style="height:80px;" alt="">
                                            <?php else: ?>
                                                <img src="../assets/uploads/user-1.jpg" class="existing-photo"
                                                     style="height:80px;" alt="">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col offset-2">
                                            <button type="submit" class="btn btn-sm btn-danger pull-left"
                                                    name="form_delete_photo_logo" <?= strlen($user['photo'] ?? '') > 0 ? '' : 'disabled'; ?>>
                                                Delete existing photo
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label text-right"><strong>New
                                                Photo</strong></label>
                                        <div class="col-sm-6" style="padding-top:6px;">
                                            <input type="file" name="photo">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>Name </strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control" type="text" name="name"
                                                   value="<?php echo $user['name']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>Role </strong></label>
                                        <div class="col-sm-2">
                                            <select name="role" class="form-control">
                                                <option value="Admin" <?= $user['role'] == 'Admin' ? 'selected' : '' ?>>
                                                    Admin
                                                </option>
                                                <option value="Company" <?= $user['role'] == 'Company' ? 'selected' : '' ?>>
                                                    Company
                                                </option>
                                                <option value="Contractor" <?= $user['role'] == 'Contractor' ? 'selected' : '' ?>>
                                                    Contractor
                                                </option>
                                                <option value="Professional" <?= $user['role'] == 'Professional' ? 'selected' : '' ?>>
                                                    Professional
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>Plan </strong></label>
                                        <div class="col-sm-1">
                                            <select name="plan" class="form-control">
                                                <?php for ($i = 0; $i <= 3; $i++): ?>
                                                    <option value="<?= $i ?>" <?= $user['plan'] == $i ? 'selected' : '' ?>>
                                                        <?= $i ?>
                                                    </option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>Status </strong></label>
                                        <div class="col-sm-2">
                                            <select name="status" class="form-control">
                                                <option value="Active" <?= $user['status'] == 'Active' ? 'selected' : '' ?>>
                                                    Active
                                                </option>
                                                <option value="inactive" <?= $user['status'] == 'Inactive' ? 'selected' : '' ?>>
                                                    Inactive
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label text-right"></label>
                                        <div class="col-sm-6">
                                            <button type="submit" class="btn btn-success pull-left"
                                                    name="form_profile">Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>

                    <div class="tab-pane" id="tab_2">
                        <form class="form-horizontal" action="" method="post">
                            <div class="box box-info">
                                <div class="box-body">
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>CEP </strong></label>
                                        <div class="col-sm-2">
                                            <input class="form-control zip_code" type="text" name="zip_code"
                                                   value="<?php echo $user['zip_code']; ?>">
                                        </div>
                                        <label for=""
                                               class="col-sm-1 control-label text-right"><strong>RG </strong></label>
                                        <div class="col-sm-2">
                                            <input class="form-control rg" type="text" name="rg"
                                                   value="<?php echo $user['rg']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>CPF </strong></label>
                                        <div class="col-sm-2">
                                            <input class="form-control cpf" type="text" name="cpf"
                                                   value="<?php echo $user['cpf']; ?>">
                                        </div>
                                        <label for=""
                                               class="col-sm-1 control-label text-right"><strong>CNPJ </strong></label>
                                        <div class="col-sm-3">
                                            <input class="form-control cnpj" type="text" name="cnpj"
                                                   value="<?php echo $user['cnpj']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>State </strong></label>
                                        <div class="col-sm-6">
                                            <select name="state_id" id="state_id" class="form-control"
                                                    onchange="change_state();">
                                                <option value="" <?= empty($user['state_id']) ? 'selected' : '' ?>>
                                                    none
                                                </option>
                                                <?php foreach ($states as $state): ?>
                                                    <option value="<?= $state['state_id'] ?>" <?= $state['state_id'] == $user['state_id'] ? 'selected' : '' ?>><?= $state['state_name'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>City </strong></label>
                                        <div class="col-sm-6">
                                            <select name="city_id" id="city_id" class="form-control"
                                                    onchange="change_city();">
                                                <option value="" <?= empty($user['city_id']) ? 'selected' : '' ?>>none
                                                </option>
                                                <?php foreach ($cities as $city): ?>
                                                    <option value="<?= $city['city_id'] ?>" <?= $city['city_id'] == $user['city_id'] ? 'selected' : '' ?>><?= $city['city_name'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>Neighborhood </strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control" type="text" name="neighborhood"
                                                   value="<?php echo $user['neighborhood']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>Latitude </strong></label>
                                        <div class="col-sm-2">
                                            <input class="form-control" type="text" name="latitude" id="latitude"
                                                   value="<?php echo $user['latitude']; ?>">
                                        </div>
                                        <label for=""
                                               class="col-sm-1 control-label text-right"><strong>Longitude </strong></label>
                                        <div class="col-sm-2">
                                            <input class="form-control" type="text" name="longitude" id="longitude"
                                                   value="<?php echo $user['longitude']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>Phone </strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control" type="text" name="phone"
                                                   value="<?php echo $user['phone']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>Segment </strong></label>
                                        <div class="col-sm-6">
                                            <select name="segment_id" class="form-control">
                                                <option value="" <?= empty($user['segment_id']) ? 'selected' : '' ?>>
                                                    none
                                                </option>
                                                <?php foreach ($segments as $segment): ?>
                                                    <option value="<?= $segment['segment_id'] ?>" <?= $segment['segment_id'] == $user['segment_id'] ? 'selected' : '' ?>><?= $segment['segment_name'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>Deficiency </strong></label>
                                        <div class="col-sm-6">
                                            <select name="deficiency_id" class="form-control">
                                                <option value="" <?= empty($user['deficiency_id']) ? 'selected' : '' ?>>
                                                    none
                                                </option>
                                                <?php foreach ($deficiencies as $deficiency): ?>
                                                    <option value="<?= $deficiency['id'] ?>" <?= $deficiency['id'] == $user['deficiency_id'] ? 'selected' : '' ?>><?= $deficiency['name'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label text-right"><strong>Company
                                                name</strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control" type="text" name="company_name"
                                                   value="<?php echo $user['company_name']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label text-right"><strong>Company
                                                URL</strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control" type="text" name="company_url"
                                                   value="<?php echo $user['company_url']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label text-right"><strong>Office</strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control" type="text" name="office"
                                                   value="<?php echo $user['office']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label text-right"><strong>Office
                                                contact</strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control" type="text" name="contact_name"
                                                   value="<?php echo $user['contact_name']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label text-right"><strong>Office/position
                                                (last company)</strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control" type="text" name="contact_role"
                                                   value="<?php echo $user['contact_role']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label text-right"><strong>Total
                                                remuneration (last company)</strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control" type="text" name="contact_remuneration"
                                                   value="<?php echo $user['contact_remuneration']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label text-right"><strong>Product
                                                categories</strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control" type="text" name="product_categories"
                                                   value="<?php echo $user['product_categories']; ?>">
                                        </div>
                                    </div>
                                    <div class="form- row">
                                        <label for="" class="col-sm-2 control-label"></label>
                                        <div class="col-sm-6">
                                            <button type="submit" class="btn btn-success pull-left"
                                                    name="form_info">
                                                Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane" id="tab_3">
                        <form class="form-horizontal" action="" method="post">
                            <div class="box box-info">
                                <div class="box-body">
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>E-mail</strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control" type="text" name="email"
                                                   value="<?php echo $user['email']; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for=""
                                               class="col-sm-2 control-label text-right"><strong>Password</strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control password_profile" type="password" name="password"
                                                   value="" disabled="">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label text-right"><strong>Confirm
                                                Password</strong></label>
                                        <div class="col-sm-6">
                                            <input class="form-control password_profile" type="password"
                                                   name="confirm_password" value="" disabled="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col offset-sm-2">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="edit_password_profile"
                                                           name="edit_password">
                                                    Edit new password <span class="help-block text-danger"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col offset-sm-2">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="receive_offers_by_email"
                                                           name="receive_offers_by_email"
                                                           value="1" <?= $user['receive_offers_by_email'] ? 'checked' : ''; ?>>
                                                    Receive new offers by e-mail <span
                                                            class="help-block text-danger"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label"></label>
                                        <div class="col-sm-6">
                                            <button type="submit" class="btn btn-success pull-left"
                                                    name="form_account">Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane" id="tab_4">
                        <form class="form-horizontal" action="" method="post">
                            <div class="box box-info">
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col offset-sm-2">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="enable_offers" name="enable_offers"
                                                           value="1" <?= $user['enable_offers'] ? 'checked' : ''; ?>>
                                                    Enable offers <span class="help-block text-danger"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col offset-sm-2">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="enable_inserts" name="enable_inserts"
                                                           value="1" <?= $user['enable_inserts'] ? 'checked' : ''; ?>>
                                                    Enable inserts <span class="help-block text-danger"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col offset-sm-2">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="enable_sponsored"
                                                           name="enable_sponsored"
                                                           value="1" <?= $user['enable_sponsored'] ? 'checked' : ''; ?>>
                                                    Enable sponsored <span class="help-block text-danger"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col offset-sm-2">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="enable_banners" name="enable_banners"
                                                           value="1" <?= $user['enable_banners'] ? 'checked' : ''; ?>>
                                                    Enable banners <span class="help-block text-danger"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col offset-sm-2">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="enable_professionals"
                                                           name="enable_professionals"
                                                           value="1" <?= $user['enable_professionals'] ? 'checked' : ''; ?>>
                                                    Enable professionals <span class="help-block text-danger"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col offset-sm-2">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" id="enable_courses" name="enable_courses"
                                                           value="1" <?= $user['enable_courses'] ? 'checked' : ''; ?>>
                                                    Enable courses <span class="help-block text-danger"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label"></label>
                                        <div class="col-sm-6">
                                            <button type="submit" class="btn btn-success pull-left"
                                                    name="form_services">Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane" id="tab_5">
                        <form class="form-horizontal" action="" method="post">
                            <div class="box box-info">
                                <div class="box-body">
                                    <div class="form-group row">
                                        <label for="" class="col-sm-3 control-label text-right"><strong>
                                                Data de contratação:<br>
                                                Dia de vencimento:<br>
                                                Valor total do plano:
                                            </strong></label>
                                        <div class="col-sm-2">
                                            <p class="form-control-static">
                                                <?= date('d/m/Y', strtotime($planManagement['created_at'] ?? '')); ?>
                                                <br>
                                                <?= !empty($planManagement['expiration_day']) ? 'Dia ' . $planManagement['expiration_day'] : 'Não definido'; ?>
                                                <br>
                                                R$ <?= number_format($planManagement['total_value_per_month'] ?? 0, 2, ',', '.'); ?>
                                            </p>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Cadastro de
                                                vagas/oportunidades</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_1" class="form-control">
                                                <option value="1"<?= !empty($planManagement['plan_1']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_1']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['1'], 2, ',', '.'); ?></strong></label>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Procura de
                                                plantões</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_2" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_2']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_2']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['2'], 2, ',', '.'); ?></strong></label>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Procura de
                                                profissionais</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_3" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_3']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_3']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['3'], 2, ',', '.'); ?></strong></label>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Cadastro de
                                                cursos</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_4" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_4']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_4']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['4'], 2, ',', '.'); ?></strong></label>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Banner homepage
                                                (abaixo imagem)</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_5" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_5']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_5']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['5'], 2, ',', '.'); ?></strong></label>
                                        <label for=""
                                               class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                        <div class="col-sm-2">
                                            <input name="total_views_plan_5" type="text" class="form-control number"
                                                   value="<?= $planManagement['total_views_plan_5'] ? number_format($planManagement['total_views_plan_5'], 2, ',', '.') : null; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Banner homepage
                                                (abaixo busca categorias)</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_6" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_6']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_6']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['6'], 2, ',', '.'); ?></strong></label>
                                        <label for=""
                                               class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                        <div class="col-sm-2">
                                            <input name="total_views_plan_6" type="text" class="form-control number"
                                                   value="<?= $planManagement['total_views_plan_6'] ? number_format($planManagement['total_views_plan_6'], 2, ',', '.') : null; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Banner sessão
                                                parceiros</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_7" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_7']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_7']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['7'], 2, ',', '.'); ?></strong></label>
                                        <label for=""
                                               class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                        <div class="col-sm-2">
                                            <input name="total_views_plan_7" type="text" class="form-control number"
                                                   value="<?= $planManagement['total_views_plan_7'] ? number_format($planManagement['total_views_plan_7'], 2, ',', '.') : null; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Banner página
                                                procura por cargo (parte superior)</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_8" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_8']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_8']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['8'], 2, ',', '.'); ?></strong></label>
                                        <label for=""
                                               class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                        <div class="col-sm-2">
                                            <input name="total_views_plan_8" type="text" class="form-control number"
                                                   value="<?= $planManagement['total_views_plan_8'] ? number_format($planManagement['total_views_plan_8'], 2, ',', '.') : null; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Banner página
                                                procura por cargo (parte inferior)</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_9" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_9']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_9']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['9'], 2, ',', '.'); ?></strong></label>
                                        <label for=""
                                               class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                        <div class="col-sm-2">
                                            <input name="total_views_plan_9" type="text" class="form-control number"
                                                   value="<?= $planManagement['total_views_plan_9'] ? number_format($planManagement['total_views_plan_9'], 2, ',', '.') : null; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Extra 1</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_10" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_10']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_10']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['10'], 2, ',', '.'); ?></strong></label>
                                        <label for=""
                                               class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                        <div class="col-sm-2">
                                            <input name="total_views_plan_10" type="text" class="form-control number"
                                                   value="<?= $planManagement['total_views_plan_10'] ? number_format($planManagement['total_views_plan_10'], 2, ',', '.') : null; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Extra 2</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_11" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_11']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_11']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['11'], 2, ',', '.'); ?></strong></label>
                                        <label for=""
                                               class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                        <div class="col-sm-2">
                                            <input name="total_views_plan_11" type="text" class="form-control number"
                                                   value="<?= $planManagement['total_views_plan_11'] ? number_format($planManagement['total_views_plan_11'], 2, ',', '.') : null; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Extra 3</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_12" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_12']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_12']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['12'], 2, ',', '.'); ?></strong></label>
                                        <label for=""
                                               class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                        <div class="col-sm-2">
                                            <input name="total_views_plan_12" type="text" class="form-control number"
                                                   value="<?= $planManagement['total_views_plan_12'] ? number_format($planManagement['total_views_plan_12'], 2, ',', '.') : null; ?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 control-label text-right"><strong>Extra 4</strong></label>
                                        <div class="col-sm-2">
                                            <select name="plan_13" class="form-control">
                                                <option value="1" <?= !empty($planManagement['plan_13']) ? 'selected' : ''; ?>>
                                                    Habilitado
                                                </option>
                                                <option value="" <?= empty($planManagement['plan_13']) ? 'selected' : ''; ?>>
                                                    Desabilitado
                                                </option>
                                            </select>
                                        </div>
                                        <label for="" class="col-sm-auto control-label"><strong>Valor:
                                                R$ <?= number_format($planValues['13'], 2, ',', '.'); ?></strong></label>
                                        <label for=""
                                               class="col-sm-auto control-label"><strong>Visualizações</strong></label>
                                        <div class="col-sm-2">
                                            <input name="total_views_plan_13" type="text" class="form-control number"
                                                   value="<?= $planManagement['total_views_plan_13'] ? number_format($planManagement['total_views_plan_13'], 2, ',', '.') : null; ?>">
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="" class="col-sm-2 control-label"></label>
                                        <div class="col-sm-6">
                                            <button type="submit" class="btn btn-success pull-left"
                                                    name="form_plans">Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane" id="tab_6">
                        <form class="form-horizontal" action="" method="post">
                            <div class="box box-info">
                                <div class="box-body">

                                    <div class="box-body table-responsive">
                                        <table id="example6" class="table table-bordered table-striped table-sm"
                                               width="100%">
                                            <thead class="thead-dark">
                                            <tr>
                                                <th scope="col">SL</th>
                                                <th scope="col">Ativo?</th>
                                                <th scope="col">Contratação</th>
                                                <th scope="col">Encerramento</th>
                                                <th scope="col">Vencimento</th>
                                                <th scope="col">Valor mensal</th>
                                                <th scope="col">V1</th>
                                                <th scope="col">V2</th>
                                                <th scope="col">V3</th>
                                                <th scope="col">V4</th>
                                                <th scope="col">V5</th>
                                                <th scope="col">V6</th>
                                                <th scope="col">V7</th>
                                                <th scope="col">V8</th>
                                                <th scope="col">V9</th>
                                                <th scope="col">V10</th>
                                                <th scope="col">V11</th>
                                                <th scope="col">V12</th>
                                                <th scope="col">V13</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $statement = $pdo->prepare('SELECT * FROM tbl_plan_management WHERE user_id=? ORDER BY created_at DESC');
                                            $statement->execute([$_REQUEST['id']]);
                                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                            $i = 0;
                                            foreach ($result as $row) {
                                                $i++;
                                                ?>
                                                <tr>
                                                    <th scope="row" class="text-right"><?php echo $i; ?></th>
                                                    <td class="text-center">
                                                        <i class="<?php echo $row['is_active'] ? 'fa fa-check text-success' : 'fa fa-times text-danger'; ?>"></i>
                                                    </td>
                                                    <td><?php echo $row['created_at'] ? date('d/m/Y H:i', strtotime($row['created_at'])) : null; ?></td>
                                                    <td><?php echo $row['deleted_at'] ? date('d/m/Y H:i', strtotime($row['deleted_at'])) : null; ?></td>
                                                    <td><?php echo $row['expiration_day']; ?></td>
                                                    <td><?php echo number_format($row['total_value_per_month'], 2, ',', '.'); ?></td>

                                                    <?php foreach ($plans as $plan): ?>
                                                        <td><?php echo $row['plan_' . $plan['plan_id']] ? number_format($plan['plan_value'], 2, ',', '.') : null; ?></td>
                                                    <?php endforeach; ?>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane" id="tab_7">
                        <form class="form-horizontal" action="" method="post">
                            <div class="box box-info">
                                <div class="box-body">

                                    <div class="box-body table-responsive">
                                        <table id="example6" class="table table-bordered table-striped table-sm"
                                               width="100%">
                                            <thead class="thead-dark">
                                            <tr>
                                                <th scope="col">SL</th>
                                                <th scope="col">Mês/ano</th>
                                                <th scope="col">valor</th>
                                                <th scope="col">Data de emissão</th>
                                                <th scope="col">Data de vencimento</th>
                                                <th scope="col">Pago em</th>
                                                <th scope="col">Enviado?</th>
                                                <th scope="col">Ação</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                            $statement = $pdo->prepare('SELECT * FROM tbl_payments WHERE user_id=? ORDER BY created_at DESC');
                                            $statement->execute([$_REQUEST['id']]);
                                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                            $i = 0;
                                            foreach ($result as $row) {
                                                $i++;
                                                ?>
                                                <tr>
                                                    <th scope="row" class="text-right"><?php echo $i; ?></th>
                                                    <td><?php echo $row['issue_month'] . '/' . $row['issue_year']; ?></td>
                                                    <td><?php echo number_format($row['generated_value'], 2, ',', '.'); ?></td>
                                                    <td class="text-center"><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                                    <td class="text-center"><?php echo date('d/m/Y', strtotime($row['due_date'])); ?></td>
                                                    <td class="text-center"><?php echo date('d/m/Y', strtotime($row['payday'])); ?></td>
                                                    <td class="text-center">
                                                        <i class="<?php echo $row['billet_sent'] ? 'fa fa-check text-success' : 'fa fa-times text-danger'; ?>">
                                                    </td>
                                                    <td class="text-nowrap">
                                                        <div class="btn-block">
                                                            <button onclick="send_billet_by_email(<?php echo $row['id']; ?>)"
                                                                    class="btn btn-success btn-sm btnSendBilletByEmail">
                                                                <i class="fa fa-email"></i> Enviar por e-mail
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

            </form>
        </div>
    </div>

</section>

<script>

    function change_state() {
        var state_text = $('#state_id option:selected').text();

        $.ajax({
            'url': '<?php echo BASE_URL . 'admin/Ajax.php/searchCities'; ?>',
            'data': {
                'uf': $('#state_id').val(),
                'city': $('#city_id').val()
            },
            'type': 'GET',
            'dataType': 'json',
            'beforeSend': function () {
                $('#state_id, #city_id').prop('disabled', true).find('option:selected').text('Wait...');
            },
            'success': function (json) {
                $('#city_id').html(json.cities);
                $('#latitude, #longitude').val('');
            },
            'complete': function () {
                $('#state_id option:selected').text(state_text);
                $('#state_id, #city_id').prop('disabled', false);
            }
        });
    }

    function change_city() {
        var state_text = $('#state_id option:selected').text();

        $.ajax({
            'url': '<?php echo BASE_URL . 'admin/Ajax.php/getZipCode'; ?>',
            'data': {
                'city': $('#city_id').val()
            },
            'type': 'GET',
            'dataType': 'json',
            'beforeSend': function () {
                // $('#state_id, #city_id').prop('disabled', true).find('option:selected').text('Wait...');
            },
            'success': function (json) {
                // $('#city_id').html(json.cities);
                $('#latitude').val(json.latitude);
                $('#longitude').val(json.longitude);
            },
            'complete': function () {
                $('#state_id option:selected').text(state_text);
                $('#state_id, #city_id').prop('disabled', false);
            }
        });
    }

    function send_billet_by_email(id) {
        $.ajax({
            'url': '<?php echo BASE_URL . 'admin/Ajax.php/sendBilletByEmail'; ?>',
            'data': {'id': id},
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                $('.btnSendBilletByEmail').prop('disabled', true);
            },
            'success': function (json) {
                if (json.error) {
                    alert(json.error);
                } else {
                    location.reload();
                }
            },
            'complete': function () {
                $('.btnSendBilletByEmail').prop('disabled', false);
            }
        });
    }
</script>

<?php require_once('footer.php'); ?>

