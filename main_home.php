<?php
$noLogin = 'rua';
include('_config.php');

$_SESSION['url'] = 'index';

include('_main_header.php');

?>



<!-- Carousel Start -->

<div class="container-fluid px-0 mb-5">

    <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

        <div class="carousel-inner">

            <?php foreach ($carousels as $idx => $carousel): ?>

                <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">

                    <img class="w-100" src="<?= htmlspecialchars($carousel['carousel_url']) ?>" alt="Image">

                    <div class="carousel-caption">

                        <div class="container">

                            <div class="row justify-content-center">

                                <div class="col-lg-7 text-center">

                                    <p class="fs-4 text-white">Welcome to <strong class="text-white"><?= htmlspecialchars($config['config_judul']) ?></strong></p>

                                    <h1 class="display-3 text-white mb-4" style="text-shadow: 2px 2px 5px rgba(0,0,0,0.3);"><?= htmlspecialchars($config['config_teks_carousel']) ?></h1>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">

            <span class="carousel-control-prev-icon" aria-hidden="true"></span>

            <span class="visually-hidden">Previous</span>

        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">

            <span class="carousel-control-next-icon" aria-hidden="true"></span>

            <span class="visually-hidden">Next</span>

        </button>

    </div>

</div>

<!-- Carousel End -->



<!-- Article Start -->

<div class="container-xxl py-5">

    <div class="container">

        <div class="row g-5">

            <div class="col-lg-5 wow fadeIn" data-wow-delay="0.1s">

                <img class="img-fluid rounded" src="https://media.istockphoto.com/id/957987754/photo/woman-working-in-a-recycling-factory.jpg?s=612x612&w=0&k=20&c=d2BDBoywDTs3jQixcmmk2i_95_ZfpblXDCtqeTIbZM8=" alt="">

            </div>

            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">

                <div class="section-title">

                    <p class="fs-5 fw-medium fst-italic text-primary">About Us</p>

                    <h1 class="display-6">Apa itu <?= htmlspecialchars($config['config_judul']) ?>?</h1>

                </div>

                <p class="mb-4"><?= htmlspecialchars($config['config_about']) ?></p>

            </div>

        </div>

    </div>

</div>

<!-- Article End -->



<!-- Products Start -->

<div class="container-fluid product py-5 my-5">

    <div class="container py-5">

        <div class="section-title text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">

            <p class="fs-5 fw-medium fst-italic text-primary">Keunggulan Kami</p>

            <h1 class="display-6">Mengapa <?= htmlspecialchars($config['config_judul']) ?>?</h1>

        </div>

        <div class="owl-carousel product-carousel wow fadeInUp" data-wow-delay="0.5s">

            <?php foreach ($keunggulans as $keunggulan): ?>

                <div class="d-block product-item rounded">

                    <img src="<?= htmlspecialchars($keunggulan['keunggulan_image']) ?>" alt="">

                    <div class="bg-white shadow-sm text-center p-4 position-relative mt-n5 mx-4">

                        <h5 class="text-primary"><?= htmlspecialchars($keunggulan['keunggulan_title']) ?></h5>

                        <span class="text-body"><?= htmlspecialchars($keunggulan['keunggulan_text']) ?></span>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</div>

<!-- Products End -->



<!-- Store Start -->

<div class="container-xxl py-5">

    <div class="container">

        <div class="section-title text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">

            <p class="fs-5 fw-medium fst-italic text-primary">Layanan Kami</p>

            <h1 class="display-6">Apa saja yang kami tawarkan?</h1>

        </div>

        <div class="row g-4">

            <?php

            $delays = ['0.1s', '0.3s', '0.5s', '0.5s'];

            foreach ($layanans as $idx => $layanan):

                $delay = $delays[$idx] ?? '0.1s';

            ?>

                <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="<?= $delay ?>">

                    <div class="store-item position-relative text-center">

                        <img class="img-fluid" src="<?= htmlspecialchars($layanan['layanan_image']) ?>" alt="">

                        <div class="p-4">

                            <h4 class="mb-3"><?= htmlspecialchars($layanan['layanan_title']) ?></h4>

                            <p><?= htmlspecialchars($layanan['layanan_text']) ?></p>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</div>

<!-- Store End -->



<!-- Contact Start -->

<div class="container-xxl contact py-5">

    <div class="container">

        <div class="section-title text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">

            <p class="fs-5 fw-medium fst-italic text-primary">Pemesanan Layanan</p>

            <h1 class="display-6">Tertarik? Pesan Sekarang!</h1>

        </div>

        <div class="row justify-content-center wow fadeInUp" data-wow-delay="0.1s">

            <div class="col-lg-8">

                <p class="text-center mb-5">Pesan layanan kami sekarang, dan tim kami akan membalas anda dalam waktu 24 jam</p>

                <div class="row g-5">

                    <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.1s">

                        <a href="main_request.php" class="btn btn-primary rounded-pill py-3 px-5">Pesan Sekarang</a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Contact End -->

<?php include('_main_footer.php') ?>