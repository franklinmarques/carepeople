<?php

include('header.php');

/**
 * @var CSRF_Protect $csrf
 * @var string $color_front_end
 */
?>

    <div class="container">
        <div class="row my-4">
            <div class="col">
                <h4 class="color-theme">Plantões</h4>
            </div>
        </div>
        <hr class="mb-4" style="border: 1px solid <?= '#' . $color_front_end ?>;">

    </div>

<?php include('scripts_js.php'); ?>


<?php include('footer.php'); ?>