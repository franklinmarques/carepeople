<?php require_once('header.php'); ?>

<?php

/**
 * @var PDO $pdo
 */

$locationName = $_REQUEST['location'] ?? null;
$stateCode = $_REQUEST['state'] ?? null;
$cityName = $_REQUEST['city'] ?? null;
$companyName = $_REQUEST['company'] ?? null;

$locations = [
    'Home Page (Below What We Do)' => 'Home Page (Below What We Do)',
    'Home Page (Below Company Section)' => 'Home Page (Below Super Offers Section)',
    'Home Page (Below Category Section)' => 'Home Page (Below Vacancies by Category Section)',
    'Search Page (Top of Page)' => 'Search Page (Top of Page)',
    'Search Page (Bottom of Page)' => 'Search Page (Bottom of Page)',
];

$statement = $pdo->prepare('SELECT state_code FROM tbl_states ORDER BY state_code');
$statement->execute();
$states = $statement->fetchAll();

$statement = $pdo->prepare('SELECT a.city_name
                                      FROM tbl_cities a
                                      INNER JOIN tbl_states b ON b.state_id = a.state_id
                                      LEFT JOIN tbl_states c ON c.state_id = b.state_id AND b.state_capital_id = a.city_id
                                      WHERE b.state_code=?
                                      ORDER BY c.state_id DESC, a.city_name');
$statement->execute([$stateCode]);
$cities = $statement->fetchAll();

$statement = $pdo->prepare("SELECT b.name 
                                      FROM tbl_advertisement a
                                      INNER JOIN tbl_user b ON b.id = a.company_id 
                                      LEFT JOIN tbl_states c ON c.state_id = a.state_id
                                      LEFT JOIN tbl_cities d ON d.city_id = a.city_id
                                      WHERE b.role = 'Company' AND
                                            (a.adv_location=? OR CHAR_LENGTH('$locationName') = 0) AND
                                            (c.state_code=? OR CHAR_LENGTH('$stateCode') = 0) AND
                                            (d.city_name=? OR CHAR_LENGTH('$cityName') = 0)
                                      GROUP BY b.id, b.name                                      
                                      ORDER BY b.name");
$statement->execute([$locationName, $stateCode, $cityName]);
$companies = $statement->fetchAll();
?>

    <section class="content-header">
        <div class="content-header-left">
            <h1>Advertisement</h1>
        </div>
        <div class="content-header-right">
            <a href="advertisement-add.php" class="btn btn-primary btn-sm">Add New</a>
            <a href="#" class="btn btn-danger btn-sm" data-href="advertisement-delete-all.php" data-toggle="modal"
               data-target="#confirm-delete-all">Delete All Unused</a>
        </div>
    </section>


    <section class="content">

        <div class="row">
            <div class="col">


                <div class="box box-info">

                    <div class="form-group row">
                        <label for="location" class="col-sm-3 control-label text-right"><strong>Search Location</strong></label>
                        <div class="col-sm-6">
                            <select id="location" class="form-control" onchange="filter_advertiser();">
                                <?php
                                echo '<option value=""' . (strlen($locationName) == 0 ? 'selected' : '') . '>All</option>';
                                foreach ($locations as $location => $locationName2) {
                                    echo '<option value="' . $location . '"' . ($locationName == $location ? 'selected' : '') . '>' . $locationName2 . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="state_id" class="col-sm-3 control-label text-right"><strong>Search
                                State/City</strong></label>
                        <div class="col-sm-2">
                            <select id="state_id" class="form-control" onchange="filter_advertiser();">
                                <?php
                                echo '<option value=""' . (strlen($stateCode) == 0 ? 'selected' : '') . '>All</option>';
                                foreach ($states as $state) {
                                    echo '<option value="' . $state['state_code'] . '"' . ($stateCode == $state['state_code'] ? 'selected' : '') . ' translate="no">' . $state['state_code'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-sm-5">
                            <label for="city_id" class="d-none"></label>
                            <select id="city_id" class="form-control" onchange="filter_advertiser();">
                                <?php
                                echo '<option value=""' . (strlen($cityName) == 0 ? 'selected' : '') . '>All</option>';
                                foreach ($cities as $city) {
                                    echo '<option value="' . $city['city_name'] . '"' . ($cityName == $city['city_name'] ? 'selected' : '') . '>' . $city['city_name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="company_id" class="col-sm-3 control-label text-right"><strong>Search Advertiser
                                Company</strong></label>
                        <div class="col-sm-6">
                            <select id="company_id" class="form-control" onchange="filter_advertiser();">
                                <?php
                                echo '<option value=""' . (strlen($companyName) == 0 ? 'selected' : '') . '>All</option>';
                                foreach ($companies as $company) {
                                    echo '<option value="' . $company['name'] . '"' . ($companyName == $company['name'] ? 'selected' : '') . '>' . $company['name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="box-body table-responsive">
                        <table id="example1" class="table table-bordered table-striped table-sm">
                            <thead class="thead-dark">
                            <tr>
                                <th scope="col">SL</th>
                                <th scope="col" style="width: 10%">Location</th>
                                <th scope="col" style="width: 10%" data-searchable="false">Type</th>
                                <th scope="col" style="width: 20%">Advertiser Company</th>
                                <th scope="col" style="width: 20%">State</th>
                                <th scope="col" style="width: 20%">City</th>
                                <th scope="col" style="width: 20%" data-searchable="false" data-orderable="false">
                                    Photo
                                </th>
                                <th scope="col" data-searchable="false" data-orderable="false">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $i = 0;
                            $statement = $pdo->prepare("SELECT a.*, 
                                                                         b.name AS company_name,
                                                                         c.state_name,
                                                                         d.city_name
                                                                  FROM tbl_advertisement a 
                                                                  LEFT JOIN tbl_user b ON b.id = a.company_id
                                                                  LEFT JOIN tbl_states c ON c.state_id = a.state_id
                                                                  LEFT JOIN tbl_cities d ON d.city_id = a.city_id
                                                                  WHERE (a.adv_location=? OR CHAR_LENGTH('$locationName') = 0) 
                                                                        AND (b.name=? OR CHAR_LENGTH('$companyName') = 0)
                                                                        AND (c.state_code=? OR CHAR_LENGTH('$stateCode') = 0)
                                                                        AND (d.city_name=? OR CHAR_LENGTH('$cityName') = 0)
                                                                  ORDER BY a.adv_id");
                            $statement->execute([$locationName, $companyName, $stateCode, $cityName]);
                            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($result as $row) {
                                $i++;
                                ?>
                                <tr>
                                    <th scope="row" class="text-right"><?php echo $i; ?></th>
                                    <td><?php echo $row['adv_location']; ?></td>
                                    <td><?php echo $row['adv_type']; ?></td>
                                    <td><?php echo $row['company_name']; ?></td>
                                    <td><?php echo $row['state_name']; ?></td>
                                    <td><?php echo $row['city_name']; ?></td>
                                    <td>
                                        <?php
                                        if ($row['adv_photo'] == '') {
                                            echo '<img src="../assets/uploads/no-photo1.jpg" alt="" style="width:180px;">';
                                        } else {
                                            echo '<img src="../assets/uploads/' . $row['adv_photo'] . '" alt="' . $row['company_name'] . ' - ' . $row['adv_location'] . '" style="width:180px;">';
                                        }
                                        ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="advertisement-edit.php?id=<?php echo $row['adv_id']; ?>"
                                           class="btn btn-primary btn-sm">Edit</a>
                                        <a href="#" class="btn btn-danger btn-sm"
                                           data-href="advertisement-delete.php?id=<?php echo $row['adv_id']; ?>"
                                           data-toggle="modal" data-target="#confirm-delete">Delete</a>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>


    </section>


    <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel">Delete Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure want to delete this item?<br>
                    Be Careful! All the news under this advertisement will be deleted too.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-danger btn-ok">Delete</a>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="confirm-delete-all" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myModalLabel2">Delete Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure want to delete all unused items?<br>
                    Be Careful! All the news under these advertisements will be deleted too.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-danger btn-ok">Delete</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filter_advertiser() {
            const host = window.location.hostname;
            const path = window.location.pathname;
            const location = document.getElementById('location').value.replace(' ', '+');
            const state_id = document.getElementById('state_id').value.replace(' ', '+');
            const city_id = document.getElementById('city_id').value.replace(' ', '+');
            const company_id = document.getElementById('company_id').value.replace(' ', '+');

            const q = [];
            let request = '';

            if (location.length > 0) {
                q.push('location=' + location);
            }
            if (state_id.length > 0) {
                q.push('state=' + state_id);
            }
            if (city_id.length > 0) {
                q.push('city=' + city_id);
            }
            if (company_id.length > 0) {
                q.push('company=' + company_id);
            }
            if (q.length > 0) {
                request = '?' + q.join('&');
            }

            window.location = 'https://' + host + path + request;
        }
    </script>

<?php require_once('footer.php'); ?>