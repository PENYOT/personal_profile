<?php
    $qAbout = "  SELECT * FROM abouts LIMIT 1";
    $resAbout = mysqli_query($connect, $qAbout) or die (mysqli_error($connect));
    $item = $resAbout->fetch_object();

?>

<section class="ftco-about img ftco-section ftco-no-pb" id="about-section">
        <div class="container">
            <div class="row d-flex">
                <div class="col-md-6 col-lg-5 d-flex">
                    <div class="img-about img d-flex align-items-stretch">
                        <div class="overlay"></div>
                        <div class="img d-flex align-self-stretch align-items-center" style="background-image:url(../../storages/abouts/<?= $item->image?>);">
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-7 pl-lg-5 pb-5">
                    <div class="row justify-content-start pb-3">
                        <div class="col-md-12 heading-section ftco-animate">
                            <h1 class="big">About</h1>
                            <h2 class="mb-4">About Me</h2>
                            <p>A small river named Duden flows by their place and supplies it with the necessary regelialia.</p>
                            <ul class="about-info mt-4 px-md-0 px-2">
                                <li class="d-flex"><span>Name:</span> <span><?= $item->name ?></span></li>
                                <li class="d-flex"><span>Date of birth:</span> <span><?= $item->born?></span></li>
                                <li class="d-flex"><span>Address:</span> <span><?= $item->address ?></span></li>
                                <li class="d-flex"><span>Zip code:</span> <span><?= $item->zip_code ?></span></li>
                                <li class="d-flex"><span>Email:</span> <span><?= $item->email ?></span></li>
                                <li class="d-flex"><span>Phone: </span> <span><?= $item->phone ?></span></li>
                            </ul>
                        </div>
                    </div>
                    <div class="counter-wrap ftco-animate d-flex mt-md-3">
                        <div class="text">
                            <p class="mb-4">
                                <span class="number" data-number="<?= $item->total_project ?>">0</span>
                                <span>Project complete</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>