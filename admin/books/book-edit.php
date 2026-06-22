<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Edit Data
    </div>
    <div class="card-body">
        <?php

        $id = $_GET['id'];

        foreach ($otool->showSingleData('book', $id) as $showbook) {
        ?>
            <form action="" method="post" enctype="multipart/form-data">
                <input type="text" name="coverimg" value="<?= $showbook['coverimg'] ?>" hidden>
                <div class="mb-3">
                    <label for="">Book Image</label><br>
                    <input type="file" name="img" id="img" onchange="previewImage()" accept="image/*">
                    <img src="../assets/img/books/<?php
                                                    $photo = $showbook['coverimg'];
                                                    if ($photo == '') {
                                                        echo 'no_photo.jpg';
                                                    } else {
                                                        echo $showbook['coverimg'];
                                                    }

                                                    ?>" alt="" width="50px" height="50px" id="uploadPreview" style="width: 100px; height:100px;">
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="id" placeholder="" value="<?= $showbook['id'] ?>" readonly>
                    <label for="floatingInput">ID</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="title" placeholder="" value="<?= $showbook['title'] ?>" required>
                    <label for="floatingInput">Title</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="date" class="form-control" id="floatingInput" name="publicationdate" placeholder="" value="<?= $showbook['publication_date'] ?>" required>
                    <label for="floatingInput">Publication Date</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="floatingInput" name="stock" placeholder="" value="<?= $showbook['stock'] ?>" required>
                    <label for="floatingInput">Stock</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="isbn" placeholder="" value="<?= $showbook['isbn'] ?>" required>
                    <label for="floatingInput">ISBN</label>
                </div>
                <div class="form-floating mb-3">
                    <select name="category" id="floatingInput" class="form-select" required>
                        <option value="">-- Choose Category --</option>
                        <?php

                        foreach ($otool->showAllData('category') as $showcategory) {
                        ?>
                            <option value="<?= $showcategory['id']; ?>" <?= $showcategory['id'] === $showbook['id_category'] ? 'selected' : '' ?>><?= $showcategory['name']; ?></option>
                        <?php } ?>
                    </select>
                    <label for="floatingInput">Book Category</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="author" placeholder="" value="<?= $showbook['author'] ?>" required>
                    <label for="floatingInput">Author</label>
                </div>
                <div class="form-floating mb-3">
                    <select name="publisher" id="floatingInput" class="form-select" required>
                        <option>-- Choose Publisher --</option>
                        <?php

                        foreach ($otool->showAllData('publisher') as $showpublisher) {
                        ?>
                            <option value="<?= $showpublisher['id']; ?>" <?= $showpublisher['id'] === $showbook['id_publisher'] ? 'selected' : '' ?>><?= $showpublisher['name']; ?></option>
                        <?php } ?>
                    </select>
                    <label for="floatingInput">Publisher</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="price" placeholder="" value="<?= $showbook['price'] ?>" required>
                    <label for="floatingInput">Price</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="location" placeholder="" value="<?= $showbook['location'] ?>" required>
                    <label for="floatingInput">Location</label>
                </div>
                <div class="form-floating mb-3">
                    <textarea type="text" class="form-control" id="floatingInput" name="description" placeholder="" required><?= $showbook['description'] ?></textarea>
                    <label for="floatingInput">Description</label>
                </div>
                <button type="submit" class="btn btn-primary text-white" name="save">Save</button>
                <a href="index.php?menu=books" class="btn btn-secondary text-white">Cancel</a>

            </form>
        <?php }

        if (isset($_POST['save'])) {
            $id = $_GET['id'];
            $title = $_POST['title'];
            $publication_date = $_POST['publicationdate'];
            $stock = $_POST['stock'];
            $isbn = $_POST['isbn'];
            $category = $_POST['category'];
            $author = $_POST['author'];
            $publisher = $_POST['publisher'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $location = $_POST['location'];

            if (empty($_FILES['img']['tmp_name'])) {
                $filename = $_POST['coverimg'];
            } else {
                $img = $_FILES['img'];
                $tmp_name = $img['tmp_name'];
                $filename = $img['name'];


                $filename = preg_replace("/\s+/", "-", $filename);
                $moveto = "../assets/img/books/$filename";
                move_uploaded_file($tmp_name, $moveto);
            }
            $obook->updateBook($id, $title, $publication_date, $stock, $isbn, $category, $author, $publisher, $filename, $description, $price, $location);
            echo "<script>alert('data has been updated')</script>";
            echo '<meta http-equiv="refresh" content="0; url=index.php?menu=books">';
        }
        ?>
    </div>
</div>
<script>
    function previewImage() {
        var oFReader = new FileReader();
        oFReader.readAsDataURL(document.getElementById('img').files[0]);
        oFReader.onload = function(oFREvent) {
            document.getElementById('uploadPreview').src = oFREvent.target.result;
        }
    }
</script>