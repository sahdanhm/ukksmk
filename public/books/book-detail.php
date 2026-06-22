<?php

use function PHPSTORM_META\type;

$id = $_GET['id'];
$showbook = $otool->showSingleData('book_view', $id);
$showbook = $showbook[0];
?>

<div class="card">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Book Detail
    </div>
    <div class="card-body">
        <table>
            <tr>
                <h2 class="text-truncate"><?= $showbook['title'] ?></h2>
                <td>
                    <img src="assets/img/books/<?php
                                                $photo = $showbook['coverimg'];
                                                if ($photo == '') {
                                                    echo 'no_photo.jpg';
                                                } else {
                                                    echo $showbook['coverimg'];
                                                }

                                                ?>" alt="" width="200px" height="250px">
                </td>

                <td>
                    <div class="container">
                        <table>
                            <tr>
                                <td>Author</td>
                                <td>:</td>
                                <td><?= $showbook['author'] ?></td>
                            </tr>
                            <tr>
                                <td>Publication Date</td>
                                <td>:</td>
                                <td><?= $showbook['publication_date'] ?></td>
                            </tr>
                            <tr>
                                <td>ISBN</td>
                                <td>:</td>
                                <td><?= $showbook['isbn'] ?></td>
                            </tr>
                            <tr>
                                <td>Category</td>
                                <td>:</td>
                                <td> <?= $showbook['category_name'] ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Publisher</td>
                                <td>:</td>
                                <td><?= $showbook['publisher_name'] ?></td>
                            </tr>
                            <tr>
                                <td>Location</td>
                                <td>:</td>
                                <td><?= $showbook['location'] ?></td>
                            </tr>
                            <tr>
                                <td>Available</td>
                                <td>:</td>
                                <td><?= $showbook['stock'] ?></td>
                            </tr>
                            <tr>
                                <td>Price</td>
                                <td>:</td>
                                <td><?= $showbook['price'] ?></td>
                            </tr>
                            <tr>
                                <td>ID</td>
                                <td>:</td>
                                <td><?= $showbook['id'] ?></td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
        <h5 class="mt-5">Description</h5>
        <p class="show-toggle"
            x-data="{ show: false, maxLength: 220, text: '', content: '' }"
            x-init="text = $el.firstElementChild.textContent.trim(); content = text.slice(0, maxLength)">
            <span x-text="show ? text : content">
                <?= $showbook['description'] ?>
            </span>
            <button
                class="show-toggle-btn btn btn-link"
                @click="show = !show"
                x-show="text.length > maxLength"
                x-text="show ? 'show less' : '..read more'">
            </button>
        </p>
        <div class="d-flex flex-wrap">
            <?php
            error_reporting(0);
            $borrow = $oborrow->showBorrowedBook($_SESSION['user']['id']);
            $isborrowed = false;
            foreach ($borrow as $borrowed) {
                if ($borrowed['id_book'] == $showbook['id']) {
                    $isborrowed = true;
                }
            }
            if ($isborrowed) {
            ?>
                <button class="btn btn-outline-dark" disabled>
                    <i class="fas fa-book"></i> Borrowed
                </button>
            <?php } else { ?>

                <form action="public/books/borrow-process.php" method="post" id="borrowForm">
                    <input type="text" name="idbook" value="<?= $showbook['id'] ?>" hidden>
                    <button type="<?= isset($_SESSION['user']) ? 'submit' : 'button' ?>" onclick="permissionCheck(<?= isset($_SESSION['user']) ? 'true' : 'false' ?>)" class="btn btn-outline-dark">
                        <i class="fas fa-book"></i> Borrow
                    </button>
                </form>
            <?php } ?>

            <form action="public/books/cart-process.php" method="post" class="ms-3 me-3">
                <input type="text" name="idbook" value="<?= $showbook['id'] ?>" hidden>
                <input type="number" name="amount" value="1" hidden>
                <button type="<?= isset($_SESSION['user']) ? 'submit' : 'button' ?>" onclick="permissionCheck(<?= isset($_SESSION['user']) ? 'true' : 'false' ?>)" class="btn btn-outline-dark">
                    <i class="fas fa-shopping-cart"></i>
                </button>
            </form>

            <button onclick="history.back()" class="btn btn-dark">Back</button>
        </div>
    </div>
</div>

<!-- alert for login first -->
<div class="alert alert-danger top-50 start-50 z-2 translate-middle position-fixed" role="alert" id="alert">
    <i class="bi bi-exclamation-triangle me-3"></i>
    You must <a href="public/log/login.php" class="alert-link text-decoration-underline">login</a> first!!!
</div>