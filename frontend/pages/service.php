<?php
$qService = "  SELECT * FROM services ";
$resService = mysqli_query($connect, $qService) or die(mysqli_error($connect));
$item = $resAbout->fetch_object();

?>

<section class="ftco-section" id="services-section">
    <div class="container">
        <div class="row justify-content-center py-5 mt-5">
            <div class="col-md-12 heading-section text-center ftco-animate">
                <h1 class="big big-2">Services</h1>
                <h2 class="mb-4">Services</h2>
                <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p>
            </div>
        </div>
        <div class="row">
            <?php
            while ($item = $resService->fetch_object()) :
            ?>
                <div class="col-md-4 text-center d-flex ftco-animate">
                    <a href="#" class="services-1">
                        <span class="icon">
                            <img src="../../storages/services/<?= $item->icon ?>" style="width: 100px; height: 100px; border-radius: 100%;" alt="image">
                        </span>
                        <div class="desc">
                            <h3 class="mb-5"><?= $item->job ?></h3>
                        </div>
                    </a>
                </div>
            <?php
            endwhile;
            ?>
        </div>
    </div>
</section>