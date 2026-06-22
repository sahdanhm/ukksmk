<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">

    <title>librera</title>

    <!-- CSS FILES -->
    <link href="assets/css/styles.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link href="assets/css/bootstrap.min.css" rel="stylesheet">

    <link href="assets/css/bootstrap-icons.css" rel="stylesheet">

    <link href="assets/css/templatemo-topic-listing.css" rel="stylesheet">

    <style>
        .navbar {
            transition: 0.5s;
        }

        #search:focus {
            outline: none;
        }

        .alert {
            display: none;
        }
    </style>
    <!--

TemplateMo 590 topic listing

https://templatemo.com/tm-590-topic-listing

-->
</head>

<body>
    <main>

        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="assets/img/logo.png" alt="" class="rounded" width="150px">
                </a>

                <div class="d-lg-none ms-auto me-4">
                    <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
                </div>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-lg-5 me-lg-auto me-5">
                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="./">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="./#section_2">Browse Books</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="./#section_3">How to Borrow</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="./#section_4">Get in touch</a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarLightDropdownMenuLink" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">Pages</a>

                            <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                                <li><a class="dropdown-item" href="index.php?page=contact-form">Contact Form</a></li>
                                <li><a class="dropdown-item" href="index.php?page=books">Books</a></li>
                                <li style="display: <?= isset($_SESSION['user']) ? 'block' : 'none' ?>;"><a class="dropdown-item" href="index.php?page=cart">Cart</a></li>
                                <li style="display: <?= isset($_SESSION['user']) ? 'block' : 'none' ?>;"><a class="dropdown-item" href="index.php?page=transactions">Transactions</a></li>
                                <li><a class="dropdown-item" href="<?= isset($_SESSION['user']) ? 'public/log/logout.php' : 'index.php?page=login' ?>"><?= isset($_SESSION['user']) ? 'Log out' : 'Log in' ?></a></li>
                            </ul>
                        </li>
                    </ul>

                    <div class="me-5 position-relative">
                        <form action="index.php" method="get" id="formSearchNavbar">
                            <a onclick="searchNavbar()" class="position-absolute border-end rounded-pill h-100 px-2"><i class="fa-solid fa-magnifying-glass align-middle pt-1"></i></a>
                            <input type="text" name="page" value="books" hidden>
                            <input type="text" name="search" id="search" class="form-control form-control-sm bg-transparent rounded-pill shadow-none border-light ps-5" placeholder="Search a book..." style="box-sizing:border-box;" id="search">
                        </form>
                    </div>
                    <div class="d-none d-lg-block">
                        <a href="<?= isset($_SESSION['user']) ? 'index.php?page=profile' : 'index.php?page=login' ?>" class="navbar-icon bi-person smoothscroll"></a>
                    </div>
                </div>
            </div>
        </nav>
        <?php if (isset($_GET['page'])) {
            if ($_GET['page'] != 'company-profile') { ?>
                <header class="site-header d-flex flex-column justify-content-center align-items-center">
                    <div class="container">
                        <div class="row align-items-center">

                            <div class="col-lg-5 col-12">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.php">Homepage</a></li>

                                        <li class="breadcrumb-item active text-capitalize" aria-current="page"><?= str_replace('-', ' ', $_GET['page']) ?></li>
                                    </ol>
                                </nav>

                                <h2 class="text-white text-capitalize"><?= str_replace('-', ' ', $_GET['page']) ?></h2>
                            </div>

                        </div>
                    </div>
                </header>
        <?php }
        } ?>