<?php
$noLogin = 'awoooooooooooooooooooooooooooooooooo';
include('_config.php');

$_SESSION['url'] = 'request';

include('_main_header.php');  ?>

<!-- Page Header Start -->

<div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">

    <div class="container text-center py-5">

        <h1 class="display-2 text-dark mb-4 animated slideInDown">Pesan Layanan</h1>



    </div>

</div>

<!-- Page Header End -->

<!-- Contact Start -->

<div class="container-xxl contact py-5">

    <div class="container">

        <div class="row g-5">

            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">

                <h3 class="mb-4">Pesan layanan EcoMedCare sekarang!</h3>

                <p class="mb-4">Isi formulir dibawah ini, dan tim kami akan membalas anda dalam waktu 24 jam.</p>

                <form action="main_request_create.php" method="POST" class="row g-3">

                    <div class="col-12">

                        <div class="form-floating">

                            <input type="text" class="form-control" name="request_instansi" placeholder="Facility Name" required>

                            <label>Nama RS/Instansi</label>

                        </div>

                    </div>

                    <div class="col-12">

                        <div class="form-floating">

                            <input type="text" class="form-control" name="request_kontak" placeholder="Contact Info" required>

                            <label>E-mail / Nomor Telepon</label>

                        </div>

                    </div>

                    <div class="col-12">

                        <div class="form-floating">

                            <textarea class="form-control" name="request_keterangan" placeholder="Additional Info" style="height: 120px"></textarea>

                            <label>Keterangan Tambahan</label>

                        </div>

                    </div>

                    <div class="col-12 mt-2">

                        <button type="submit" class="btn btn-primary rounded-pill py-3 px-5">

                            <i class="bi bi-send-fill me-2"></i>Pesan Layanan

                        </button>

                    </div>

                </form>

            </div>

            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s"> <img class="img-fluid rounded" src="https://media.istockphoto.com/id/957987754/photo/woman-working-in-a-recycling-factory.jpg?s=612x612&w=0&k=20&c=d2BDBoywDTs3jQixcmmk2i_95_ZfpblXDCtqeTIbZM8=" alt=""> </div>

        </div>

    </div>

</div>

<!-- Contact End --> 

<?php include('_main_footer.php') ?>