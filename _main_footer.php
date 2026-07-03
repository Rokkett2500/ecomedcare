

    <!-- Footer Start -->

    <div class="container-fluid bg-dark footer mt-5 py-5 wow fadeIn" data-wow-delay="0.1s">

        <div class="container py-5">

            <div class="row g-5">

                <div class="col-lg-3 col-md-6">

                    <h4 class="text-primary mb-4">Our Office</h4>

                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i><?= htmlspecialchars($config['config_lokasi']) ?></p>

                    <p class="mb-2"><i class="fa fa-phone-alt text-primary me-3"></i><?= htmlspecialchars($config['config_telp']) ?></p>

                    <p class="mb-2"><i class="fa fa-envelope text-primary me-3"></i><?= htmlspecialchars($config['config_email']) ?></p>

                    <div class="d-flex pt-3">

                        <a class="btn btn-square btn-primary rounded-circle me-2" href=""><i class="fab fa-twitter"></i></a>

                        <a class="btn btn-square btn-primary rounded-circle me-2" href=""><i class="fab fa-facebook-f"></i></a>

                        <a class="btn btn-square btn-primary rounded-circle me-2" href=""><i class="fab fa-youtube"></i></a>

                        <a class="btn btn-square btn-primary rounded-circle me-2" href=""><i class="fab fa-linkedin-in"></i></a>

                    </div>

                </div>

                <div class="col-lg-3 col-md-6">

                    <h4 class="text-primary mb-4">Quick Links</h4>

                    <a class="btn btn-link" href="main_home.php">Home</a>

                    <a class="btn btn-link" href="main_request.php">Request Service</a>

                    <a class="btn btn-link" href="auth_login.php">Log In</a>

                </div>

            </div>

        </div>

    </div>

    <!-- Footer End -->



    <!-- Copyright Start -->

    <div class="container-fluid copyright py-4">

        <div class="container">

            <div class="row">

                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">

                    &copy; <a class="fw-medium" href="#"><?= htmlspecialchars($config['config_judul']) ?></a>, All Right Reserved.

                </div>

            </div>

        </div>

    </div>

    <!-- Copyright End -->



    <!-- Back to Top -->

    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>



    <!-- JavaScript Libraries -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="assets/teahouse/lib/wow/wow.min.js"></script>

    <script src="assets/teahouse/lib/easing/easing.min.js"></script>

    <script src="assets/teahouse/lib/waypoints/waypoints.min.js"></script>

    <script src="assets/teahouse/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->

    <script src="assets/teahouse/js/main.js"></script>

</body>



</html>