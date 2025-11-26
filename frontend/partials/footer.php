<footer class="ftco-footer ftco-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">About</h2>
                    <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
                    <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                        <?php

                            $qSocmeds = "SELECT * FROM socmeds LIMIT 1";
                            $resSocmeds = mysqli_query($connect, $qSocmeds) or die(mysqli_error($connect));
                           
                            while($item = $resSocmeds->fetch_object()) :
                        ?>
                        <li class="ftco-animate"><a href="#">
                            <span><img src="../../storages/socmeds/<?= $item->icon?>" style="width: 60px; height: 60px; border-radius: 100px;" alt=""></span></a></li>

                        <?php
                            endwhile
                        ?>
                    </ul>
                </div>
            </div>
            <div class="col-md">
                <div class="ftco-footer-widget mb-4 ml-md-4">
                    <h2 class="ftco-heading-2">Links</h2>
                    <ul class="list-unstyled">
                        <li><a href="#home-section"><span class="icon-long-arrow-right mr-2"></span>Home</a></li>
                        <li><a href="#about-section"><span class="icon-long-arrow-right mr-2"></span>About</a></li>
                        <li><a href="#services-section"><span class="icon-long-arrow-right mr-2"></span>Services</a></li>
                        <li><a href="#projects-section"><span class="icon-long-arrow-right mr-2"></span>Projects</a></li>
                        <li><a href="#contact-section"><span class="icon-long-arrow-right mr-2"></span>Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">Have a Questions?</h2>
                    <div class="block-23 mb-3">
                        <ul>
                            <?php

                            $qAbout = "SELECT * FROM abouts LIMIT 1";
                            $resAbout = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
                            $item = $resAbout->fetch_object();
                            ?>


                            <li><span class="icon icon-map-marker"></span><span class="text"><?= $item->address?></span></li>
                            <li><a href="#"><span class="icon icon-phone"></span><span class="text"><?= $item->phone?></span></a></li>
                            <li><a href="#"><span class="icon icon-envelope"></span><span class="text"><?= $item->email?></span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-center">

                <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    Copyright &copy;<script>
                        document.write(new Date().getFullYear());
                    </script> All rights reserved by <a href="https://colorlib.com" target="_blank">Anas Ganteng</a>
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
            </div>
        </div>
    </div>
</footer>