<?php

/**
 * @var PDO $pdo
 */

ob_start();
include('../admin/inc/config.php');
include('../admin/inc/CSRF_Protect.php');
CSRF_Protect::setSession();

if (empty($_SESSION['user']['id'])) {
    die;
}

$function = str_replace('/', '', $_SERVER['PATH_INFO']);

switch ($function) {
    case 'checkOccurrence':
        echo checkOccurrence($pdo);
        break;
    case 'saveOccurrence':
        echo saveOccurrence($pdo);
        break;
    case 'loadActivities':
        echo loadActivities($pdo);
        break;
    case 'editAgenda':
        echo editAgenda($pdo);
        break;
    case 'saveAgenda':
        echo saveAgenda($pdo);
        break;
    case 'saveAgenda2':
        echo saveAgenda2($pdo);
        break;
    case 'showUsefulPhones':
        echo showUsefulPhones($pdo);
        break;
    case 'showMedicine':
        echo showMedicine($pdo);
        break;
    case 'showFood':
        echo showFood($pdo);
        break;
    case 'showMedicalDiet':
        echo showMedicalDiet($pdo);
        break;
    case 'showSpecialCare':
        echo showSpecialCare($pdo);
        break;
    case 'editActivity':
        echo editActivity($pdo);
        break;
    case 'saveActivity':
        echo saveActivity($pdo);
        break;
    case 'deleteActivity':
        echo deleteActivity($pdo);
        break;
    default:
        die;
}

function checkOccurrence($pdo): false|string
{
    $statement = $pdo->prepare("SELECT id, occurrence, occurrence_details FROM tbl_patient_activities WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}


function saveOccurrence($pdo): false|string
{
    $id = $_POST['id'] ?? '';
    if (empty($_POST['has_occurrence'])) {
        $occurrence = 'Nenhuma';
        $occurrenceDetails = '';
    } else {
        $occurrence = $_POST['occurrence'] ?? '';
        $occurrenceDetails = $_POST['occurrence_details'] ?? '';
    }
    $data = [
        $occurrence,
        $occurrenceDetails,
        $id,
    ];
    $data = array_map(function ($value) {
        return strlen($value) == 0 ? null : $value;
    }, $data);

    $statement = $pdo->prepare("UPDATE tbl_patient_activities SET occurrence=?,occurrence_details=?,updated_at=NOW() WHERE id=?");
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Ocorrência salva com sucesso.']);
}


function loadActivities($pdo): false|string
{
    $statement = $pdo->prepare("SELECT id, patient_id, service_date FROM tbl_patient_service_dates WHERE id=?");
    $statement->execute([$_POST['service_date_id'] ?? '']);
    $serviceDates = $statement->fetch(PDO::FETCH_ASSOC);
    if (empty($serviceDates)) {
        return json_encode(['status' => false, 'message' => 'Não foi possível carregar as atividades.']);
    }
    $weekdays = [
        'Domingo',
        'Segunda-feira',
        'Terça-feira',
        'Quarta-feira',
        'Quinta-feira',
        'Sexta-feira',
        'Sábado',
    ];
    $weekday = $weekdays[date('w', strtotime($serviceDates['service_date']))] ?? null;
    $statement = $pdo->prepare("SELECT activities, time, details
                                    FROM tbl_patient_work_plans
                                    WHERE patient_id=? AND weekday=?");
    $statement->execute([$serviceDates['patient_id'], $weekday]);
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    if (empty($result)) {
        return json_encode(['status' => false, 'message' => 'Não há atividades a serem carregadas.']);
    }
    $status = 0;
    foreach ($result as $row) {
        $statement = $pdo->prepare("SELECT * FROM tbl_patient_activities
                                    WHERE description=? AND time=?");
        $statement->execute([$row['activities'], $row['time']]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            continue;
        }
        $status = 1;
        $statement = $pdo->prepare("INSERT INTO tbl_patient_activities 
                                    (service_date_id,description,time,occurrence,occurrence_details,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,NOW(),NOW())");
        $statement->execute([$serviceDates['id'], $row['activities'], $row['time'], 0, $row['details']]);
    }
    if (empty($status)) {
        return json_encode(['status' => false, 'message' => 'Não há atividades a serem carregadas.']);
    }
    return json_encode(['status' => true, 'message' => 'Atividades carregadas com sucesso.']);
}

function editAgenda($pdo): false|string
{
    $statement = $pdo->prepare("SELECT service_date FROM tbl_patients WHERE id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveAgenda($pdo): false|string
{
    $patientId = $_POST['patient_id'] ?? null;
    $serviceDate = $_POST['service_date'] ?? null;

    $response = [];

    if (strlen($serviceDate) > 100) {
        $response['service_date'] = 'A data deve conter até 100 caracteres.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $statement = $pdo->prepare("SELECT id FROM tbl_patient_service_dates WHERE patient_id=? AND service_date=?");
    $statement->execute([$patientId, $serviceDate]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    $id = $result['id'] ?? null;

    $data = [
        $patientId,
        $serviceDate,
    ];

    $statement = $pdo->prepare("UPDATE tbl_patients SET service_date=?,updated_at=NOW() WHERE id=?");
    $statement->execute([$serviceDate, $patientId]);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_service_dates 
                                    (patient_id,service_date,created_at,updated_at) 
                                    VALUES (?,?,NOW(),NOW())");
        $statement->execute($data);
        $id = $pdo->lastInsertId();
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_service_dates SET patient_id=?,service_date=?,updated_at=NOW() WHERE id=?");
        $statement->execute($data);
    }

    if (($_POST['import_work_plans'] ?? null) == '1') {
        $weekdays = [
            'Domingo',
            'Segunda-feira',
            'Terça-feira',
            'Quarta-feira',
            'Quinta-feira',
            'Sexta-feira',
            'Sábado',
        ];
        $weekday = $weekdays[date('w', strtotime($serviceDate))] ?? null;
        $statement = $pdo->prepare("SELECT activities, time, details
                                    FROM tbl_patient_work_plans
                                    WHERE patient_id=? AND weekday=?");
        $statement->execute([$patientId, $weekday]);
        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result as $row) {
            $statement = $pdo->prepare("INSERT INTO tbl_patient_activities 
                                    (service_date_id,description,time,occurrence,occurrence_details,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,NOW(),NOW())");
            $statement->execute([$id, $row['activities'], $row['time'], 0, $row['details']]);
        }
    }

    return json_encode(['status' => true, 'message' => 'Agenda salva com sucesso.']);
}

function saveAgenda2($pdo): false|string
{
    $patientId = $_POST['patient_id'] ?? null;
    $serviceDate = $_POST['service_date'] ?? null;

    $response = [];

    if (strlen($serviceDate) == 0) {
        $response['service_date'] = 'A data é obrigatória.';
    }

    if ($response) {
        return (json_encode($response));
    }

    $statement = $pdo->prepare("UPDATE tbl_patients SET service_date=?,updated_at=NOW() WHERE id=?");
    $statement->execute([$serviceDate, $patientId]);

    return json_encode(['status' => true, 'message' => 'Agenda carregada com sucesso.']);
}

function showUsefulPhones($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_useful_phones WHERE patient_id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function showMedicine($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_medicines WHERE patient_id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function showFood($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_foods WHERE patient_id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function showMedicalDiet($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_medical_diets WHERE patient_id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function showSpecialCare($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_special_care WHERE patient_id=?");
    $statement->execute([$_GET['patient_id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function editActivity($pdo): false|string
{
    $statement = $pdo->prepare("SELECT * FROM tbl_patient_activities WHERE id=?");
    $statement->execute([$_GET['id'] ?? null]);
    $result = $statement->fetch(PDO::FETCH_ASSOC);
    return json_encode($result);
}

function saveActivity($pdo): false|string
{
    $id = $_POST['id'] ?? '';
    $serviceDateId = $_POST['service_date_id'] ?? '';
    $serviceDate = $_POST['service_date'] ?? '';
    $description = $_POST['description'] ?? '';
    $time = $_POST['time'] ?? '';
    $occurrence = $_POST['occurrence'] ?? '';
    $occurrenceDetails = $_POST['occurrence_details'] ?? '';

    $response = [];

    if (strlen($time) > 100) {
        $response['time'] = 'A hora deve conter até 100 caracteres.';
    }
    if (strlen($description) == 0) {
        $response['activities'] = 'A atividade é obrigatória.';
    } elseif (strlen($description) > 65535) {
        $response['activities'] = 'A atividade deve conter até 65535 caracteres.';
    }
    if (empty($patientId = $_POST['patient_id'] ?? null)) {
        $response['patient_id'] = 'O acompanhado é obrigatório.';
    }
    if ($response) {
        return (json_encode($response));
    }

    if (empty($serviceDateId)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_service_dates 
                                    (patient_id,service_date,created_at,updated_at) 
                                    VALUES (?,?,NOW(),NOW())");
        $statement->execute([$patientId, $serviceDate]);
        $serviceDateId = $pdo->lastInsertId();
    }

    $data = [
        $serviceDateId,
        $description,
        $time,
        $occurrence,
        $occurrenceDetails
    ];
    $data = array_map(function ($value) {
        return strlen($value) == 0 ? null : $value;
    }, $data);

    if (empty($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patient_activities 
                                    (service_date_id,description,time,occurrence,occurrence_details,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,NOW(),NOW())");
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patient_activities SET service_date_id=?,description=?,time=?,occurrence=?,occurrence_details=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'message' => 'Atividade salva com sucesso.']);
}

function deleteActivity($pdo): false|string
{
    $statement = $pdo->prepare("DELETE FROM tbl_patient_activities WHERE id=?");
    $statement->execute([$_POST['id'] ?? null]);
    return json_encode(['status' => true]);
}
