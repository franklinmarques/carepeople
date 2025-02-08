<?php


/**
 * @var PDO $pdo
 */

ob_start();
include('../admin/inc/config.php');
include('../admin/inc/CSRF_Protect.php');
CSRF_Protect::setSession();

$function = str_replace('/', '', $_SERVER['PATH_INFO']);

switch ($function) {
    case 'savePatient':
        echo savePatient($pdo);
        break;
    default:
        die;
}
function savePatient($pdo)
{
    $userId = $_SESSION['user']['id'] ?? null;
    if (empty($userId)) {
        die;
    }
    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? null;
    $age = $_POST['age'] ?? null;
    $genre = $_POST['genre'] ?? null;
    $street = $_POST['street'] ?? null;
    $number = $_POST['number'] ?? null;
    $neighborhood = $_POST['neighborhood'] ?? null;
    $cityId = $_POST['city_id'] ?? null;
    $stateId = $_POST['state_id'] ?? null;
    $zipCode = $_POST['zip_code'] ?? null;
    $phone = $_POST['phone'] ?? null;

    $response = [];

    if (strlen($name) == 0) {
        $response['name'] = 'O nome é obrigatório.';
    } elseif (strlen($name) > 255) {
        $response['name'] = 'O nome deve conter até 255 caracteres.';
    }


    if ($response) {
        return (json_encode($response));
    }

    $data = [
        $userId,
        $name,
        $age,
        $genre,
        $street,
        $number,
        $neighborhood,
        $cityId,
        $stateId,
        $zipCode,
        $phone,
    ];

    if (is_null($id)) {
        $statement = $pdo->prepare("INSERT INTO tbl_patients 
                                    (user_id,name,age,genre,street,number,neighborhood,
                                     city_id,state_id,zip_code,phone,created_at,updated_at) 
                                    VALUES (?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())");
        $id = $pdo->lastInsertId();
    } else {
        $data[] = $id;
        $statement = $pdo->prepare("UPDATE tbl_patients SET user_id=?,name=?,age=?,genre=?,
                                    street=?,number=?,neighborhood=?,city_id=?,state_id=?,
                                    zip_code=?,phone=?,updated_at=NOW() WHERE id=?");
    }
    $statement->execute($data);

    return json_encode(['status' => true, 'id' => $id]);
}