<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Add New Data
    </div>
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="">Book Image</label><br>
                <input type="file" name="img" id="img" onchange="previewImage()" accept="image/*">
                <img id="uploadPreview" style="width: 100px; height:100px;">
            </div>

            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="id" value="<?= $otool->autoId('book','B'); ?>" placeholder="" readonly>
                <label for="floatingInput">ID</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="title" placeholder="" required>
                <label for="floatingInput">Title</label>
            </div>
            <div class="form-floating mb-3">
                <input type="date" class="form-control" id="floatingInput" name="publicationdate" placeholder="" required>
                <label for="floatingInput">Publication Date</label>
            </div>
            <div class="form-floating mb-3">
                <input type="number" class="form-control" id="floatingInput" name="stock" placeholder="" required>
                <label for="floatingInput">Stock</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="isbn" placeholder="" required>
                <label for="floatingInput">ISBN</label>
            </div>
            <div class="form-floating mb-3">
                <select name="category" id="floatingInput" class="form-select" required>
                    <option value="">-- Choose Category --</option>
                    <?php
                    foreach ($otool->showAllData('category') as $showcategory) {
                    ?>
                        <option value="<?= $showcategory['id']; ?>"><?= $showcategory['name']; ?></option>
                    <?php } ?>
                </select>
                <label for="floatingInput">Book Category</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="author" placeholder="" required>
                <label for="floatingInput">Author</label>
            </div>
            <div class="form-floating mb-3">
                <select name="publisher" id="floatingInput" class="form-select" required>
                    <option>-- Choose Publisher --</option>
                    <?php
                    
                    foreach ($otool->showAllData('publisher') as $showpublisher) {
                    ?>
                        <option value="<?= $showpublisher['id']; ?>"><?= $showpublisher['name']; ?></option>
                    <?php } ?>
                </select>
                <label for="floatingInput">Publisher</label>
            </div>
            <div class="form-floating mb-3">
                <input type="number" class="form-control" id="floatingInput" name="price" placeholder="" required>
                <label for="floatingInput">Price</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="location" placeholder="" required>
                <label for="floatingInput">Location</label>
            </div>
            <div class="form-floating mb-3">
                <textarea type="text" class="form-control" id="floatingInput" name="description" placeholder="" required></textarea>
                <label for="floatingInput">Description</label>
            </div>
            <button type="submit" class="btn btn-primary text-white" name="submit" data-bs-toggle="modal" data-bs-target="#staticBackdrop">Save</button>
            <a href="index.php?menu=books" class="btn btn-secondary text-white">Cancel</a>

        </form>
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

<?php

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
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


    $img = $_FILES['img'];
    $tmp_name = $img['tmp_name'];
    $filename = $img['name'];


    // $filename = preg_replace("/\s+/", "-", $filename);
    $moveto = "../assets/img/books/$filename";
    move_uploaded_file($tmp_name, $moveto);


   

    $obook->inputBook($id, $title, $publication_date, $stock, $isbn, $category, $author, $publisher, $filename, $description, $price, $location);
    // echo "<script>
    //     $(window).load(function(){
    //          $('#staticBackdrop').modal('show');
    //      });
    // </script>";
}
?>
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div>
    
<?php //} ?>