<footer class="site-footer section-padding">
    <div class="container">
        <div class="row">

            <div class="col-lg-3 col-12 mb-4 pb-2">
                <a class="navbar-brand mb-2" href="index.php">
                    <img src="assets/img/logo-white.png" alt="" class="rounded" width="150px">
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-6">
                <h6 class="site-footer-title mb-3">Resources</h6>

                <ul class="site-footer-links">
                    <li class="site-footer-link-item">
                        <a href="index.php?page=books" class="site-footer-link">Books</a>
                    </li>
                    <li class="site-footer-link-item">
                        <a href="index.php?page=contact-form" class="site-footer-link">Contact</a>
                    </li>
                    <?php
                    if (isset($_SESSION['user'])) {
                    ?>

                        <li class="site-footer-link-item">
                            <a href="index.php?page=cart" class="site-footer-link">Cart</a>
                        </li>
                        <li class="site-footer-link-item">
                            <a href="index.php?page=transactions" class="site-footer-link">Transactions</a>
                        </li>
                    <?php } ?>

                </ul>
            </div>

            <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                <h6 class="site-footer-title mb-3">Information</h6>
                <p class="text-white d-flex">
                    <a href="mailto:sahdanhusna057@gmail.com" class="site-footer-link">
                        sahdanhusna057@gmail.com
                    </a>
                </p>
            </div>

            <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                <p class="copyright-text mt-lg-5 mt-4">
                    Copyright &copy; 2024 Syahdan Kasep. All rights reserved.
                </p>

            </div>

        </div>
    </div>
</footer>


<!-- JAVASCRIPT FILES -->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jquery.sticky.js"></script>
<script src="assets/js/click-scroll.js"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/totop.js"></script>
<script src="assets/js/showhide.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function searchNavbar() {
        document.getElementById('formSearchNavbar').submit();
    }
    var search = document.getElementById('search');
    search.addEventListener('keypress', function(event) {
        if (event.key === 'Enter') {
            document.getElementById('formSearchNavbar').submit();
        }
    });
</script>

</body>

</html>
<?php

if (isset($_GET['borrowed']) && $_GET['borrowed'] == true) {
    echo "<script>showAlert('borrowalert')</script>";
}
if (isset($_GET['carted']) && $_GET['carted'] == true) {
    echo "<script>showAlert('cartalert')</script>";
}
if (isset($_GET['contacted']) && $_GET['contacted'] == true) {
    echo "<script>showAlert('contactalert')</script>";
}
if (isset($_GET['deleted']) && $_GET['deleted'] == true) {
    echo "<script>showAlert('deletealert')</script>";
}
