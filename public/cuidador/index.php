<?php

include('header.php');

/**
 * @var PDO $pdo
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */

$statement = $pdo->prepare('SELECT * FROM tbl_patients WHERE user_id = ?');
$statement->execute([$_SESSION['user']['id'] ?? null]);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
$patients = [];
foreach ($result as $row) {
    $patients[] = [
        $row['name'],
        $row['phone'],
        $row['service_date'],
        '<a href="' . APP_CUIDADOR_URL . 'cadastro-de-acompanhado?id=' . $row['id'] . '" class="btn btn-primary btn-sm" title="Editar cadastro">Cadastro</a>
         <button class="btn btn-primary btn-sm" title="Atendimento">Atendimento</button>'
    ];
}
?>

    <div class="container">
        <div class="row my-4">
            <div class="col">
                <h4 class="color-theme font-weight-bold">Acompanhados</h4>
            </div>
            <div class="col-auto">
                <a href="<?= APP_CUIDADOR_URL ?>cadastro-de-acompanhado.php" class="btn btn-sm btn-outline-primary">
                    <i class="fa fa-plus"></i> Novo acompanhado
                </a>
            </div>
        </div>
        <hr class="mb-4" style="border: 1px solid <?= '#' . $color_front_end ?>;">
        <div class="table-responsive">
            <table id="table_pacientes" class="table table-sm w-100">
                <thead>
                <tr class="bg-theme">
                    <th scope="col" nowrap>Nome do acompanhado</th>
                    <th scope="col" class="d-none d-md-table-cell">Telefone</th>
                    <th scope="col" class="d-none d-md-table-cell" nowrap>Datas de atendimento</th>
                    <th scope="col">Ações</th>
                </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

<?php include('scripts_js.php'); ?>

    <script>

        $('#table_pacientes').DataTable({
            info: false,
            lengthChange: false,
            iDisplayLength: 50,
            lengthMenu: [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            searching: false,
            data: <?= json_encode($patients) ?>,
            columnDefs: [
                {
                    width: '40%',
                    targets: [0, 2]
                },
                {
                    visible: false,
                    width: '20%',
                    targets: 1
                },
                {
                    className: 'text-center',
                    targets: 2
                },
                {
                    width: 'auto',
                    className: 'text-center text-nowrap',
                    orderable: false,
                    targets: -1
                }
            ]
        });

    </script>

<?php include('footer.php'); ?>