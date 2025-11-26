<?php
$qBlog = "SELECT * FROM blogs";
$resBlog = mysqli_query($connect, $qBlog) or die(mysqli_error($connect));
?>

<section class="ftco-section" id="blog-section">
    <div class="container">
        <div class="row justify-content-center mb-5 pb-5">
            <div class="col-md-7 heading-section text-center ftco-animate">
                <h1 class="big big-2">Blog</h1>
                <h2 class="mb-4">Our Blog</h2>
                <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia</p>
            </div>
        </div>
        <div class="row d-flex">
            <?php
                while($item = $resBlog->fetch_object()):
            ?>
            <div class="col-md-4 d-flex ftco-animate">
                <div class="blog-entry justify-content-end">
                    <a href="single.html" class="block-20" style="background-image: url(../../storages/blogs/<?= $item->image?>);">
                    </a>
                    <div class="text mt-3 float-right d-block">
                        <div class="d-flex align-items-center mb-3 meta">
                            <p class="mb-0">
                                <span class="mr-2"><?= $item->date?></span>
                                <a href="#" class="mr-2"><?= $item->author?></a>
                                <a href="#" class="meta-chat"></a>
                            </p>
                        </div>
                        <h3 class="heading"><a href="single.html"><?= $item->tittle?></a></h3>
                        <p><?= $item->description?></p>
                    </div>
                </div>
            </div>
            <?php
                endwhile;
            ?>
        </div>
    </div>
</section>