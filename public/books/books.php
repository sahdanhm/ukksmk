<style>
    .card {
        /* height: 550px; */
        transition: 0.5s;
        overflow: hidden;
    }

    .card:hover {
        transform: scale(1.1);
        z-index: 1;
        box-shadow: 1px 2px 126px 0px rgba(0, 0, 0, 0.75);
        -webkit-box-shadow: 1px 2px 126px 0px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: 1px 2px 126px 0px rgba(0, 0, 0, 0.75);

        .btn-container {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .card-text {
        display: -webkit-box;
        max-width: 200px;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 15px;
    }


    /* General Button Styling */
    .btn-container {
        position: absolute;
        transition: 0.8s;
        transform: translateY(80px);
        opacity: 0;
        bottom: 20px;
        left: 5%;
        right: 5%;
        display: flex;
    }

    .button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 20px;
        font-size: 1rem;
        font-weight: bold;
        border: 2px solid #80d0c7;
        border-radius: 8px;
        color: #000;
        background-color: #fff;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        /* width: fit-content; */
    }

    /* Hover Effect */
    .button:hover {
        background-color: #80d0c7;
        color: #fff;
    }

    /* Icon Styling */
    .button i {
        font-size: 18px;
    }

    #btn-back-to-top {
        position: fixed;
        bottom: 20%;
        right: 2%;
        display: block;
        z-index: 2;
    }

    form {
        display: inline-flex;
    }
</style>
<!-- Button Go to Top -->
<button
    type="button"
    class="btn btn-lg rounded-circle"
    style="background-color: #80d0c7;"
    onclick="toTop()"
    id="btn-back-to-top">
    <i class="fas fa-arrow-up"></i>
</button>

<section class="section-padding">
    <div class="container">
        <?php
        error_reporting(0);
        if (isset($_GET["search"])) {
            $keyword = $_GET["search"];
            $data = $obook->showBooksByKeyword($keyword);
            $paramname = 'search';
            $paramvalue = $_GET['search'];
        } else if (isset($_GET["sbcategory"])) {
            $category = $_GET["sbcategory"];
            $data = $obook->showBooksByCategory($category);
            $paramname = 'sbcategory';
            $paramvalue = $_GET['sbcategory'];
        } else if (isset($_GET["sbauthor"])) {
            $author = $_GET["sbauthor"];
            $data = $obook->showBooksByAuthor($author);
            $paramname = 'sbauthor';
            $paramvalue = $_GET['sbauthor'];
        } else if (isset($_GET["sbpublisher"])) {
            $publisher = $_GET['sbpublisher'];
            $data = $obook->showBooksByPublisher($publisher);
            $paramname = 'sbpublisher';
            $paramvalue = $_GET['sbpublisher'];
        } else {
            $data = $otool->showAllData('book');
        }

        if ($data != false) { ?>
            <div class="row row-cols-3 row-cols-md-5 g-1">

                <?php
                foreach ($data as $books) {

                ?>
                    <div class="col">
                        <div class="card-book card h-100 rounded-4">
                            <a href="index.php?page=book-detail&id=<?= $books['id'] ?>" class="top-0 bottom-0 end-0 start-0 position-absolute z-0"></a>
                            <div class="con" style="height:60%;">
                                <img src="assets/img/books/<?= $books['coverimg'] ?>" class="card-img-top object-fit-cover h-100 w-100" alt="<?= $books['coverimg'] ?>">
                            </div>
                            <div class="card-body">
                                <div class="btn-container d-flex flex-wrap">
                                    <form action="public/books/borrow-process.php" method="post" class="flex-grow-1" id="borrowForm">
                                        <!-- Buttons with Icons -->
                                        <?php
                                        $borrow = $oborrow->showBorrowedBook($_SESSION['user']['id']);
                                        $isborrowed = false;
                                        foreach ($borrow as $borrowed) {
                                            if ($borrowed['id_book'] == $books['id']) {
                                                $isborrowed = true;
                                            }
                                        }
                                        if ($isborrowed) {
                                        ?>
                                            <button class="button borrow flex-fill text-secondary" title="You have borrowed this book" disabled>
                                                <i class="fas fa-book"></i> Borrowed
                                            </button>
                                        <?php } else {
                                        ?>

                                            <input type="text" name="idbook" value="<?= $books['id'] ?>" hidden>
                                            <button type="<?= isset($_SESSION['user']) ? 'submit' : 'button' ?>" onclick="permissionCheck(<?= isset($_SESSION['user']) ? 'true' : 'false' ?>)" class="button borrow flex-fill">
                                                <i class="fas fa-book"></i> Borrow
                                            </button>
                                        <?php }
                                        ?>

                                    </form>
                                    <form action="public/books/cart-process.php" method="post" class="ms-2">
                                        <input type="text" name="idbook" value="<?= $books['id'] ?>" hidden>
                                        <input type="number" name="amount" value="1" hidden>
                                        <button type="<?= isset($_SESSION['user']) ? 'submit' : 'button' ?>" onclick="permissionCheck(<?= isset($_SESSION['user']) ? 'true' : 'false' ?>)" class="button cart flex-fill">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </form>

                                </div>
                                <h5 class="book-title card-title mb-0 text-truncate"><?= $books['title'] ?></h5>
                                <p class="book-author card-text" style="font-size:x-small;"><?= $books['author'] ?></p>
                                <p class="book-desc card-text text-sm"><?= $books['description'] ?></p>
                            </div>
                        </div>

                    </div>
                <?php } ?>
            </div>
        <?php } else {
            include 'assets/error/datanotfound.html';
        }
        ?>
    </div>
</section>
</main>
<!-- alert for borrow sucess -->

<div class="alert alert-success top-50 start-50 z-2 translate-middle position-fixed" role="alert" id="borrowalert">
    <i class="bi bi-check-circle me-3"></i>
    Borrowed successfully!!!
</div>
<!-- alert add to cart success -->
<div class="alert alert-success top-50 start-50 z-2 translate-middle position-fixed" role="alert" id="cartalert">
    <i class="bi bi-check-circle me-3"></i>
    Add to cart successfully!!!
</div>
<!-- alert for login first -->
<div class="alert alert-danger top-50 start-50 z-2 translate-middle position-fixed" role="alert" id="alert">
    <i class="bi bi-exclamation-triangle me-3"></i>
    You must <a href="index.php?page=login" class="alert-link text-decoration-underline">login</a> first!!!
</div>

