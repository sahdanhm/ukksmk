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
                    <img src="../assets/img/books/<?php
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
                                <td> : </td>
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
                                <td>Stock</td>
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
        <a href="index.php?menu=books" class="btn btn-dark">Back</a>
    </div>
</div>