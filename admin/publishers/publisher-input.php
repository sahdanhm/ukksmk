<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Add New Data
    </div>
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="id" value="<?= $otool->autoId('publisher', 'P'); ?>" placeholder="" readonly>
                <label for="floatingInput">ID</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="name" placeholder="" required>
                <label for="floatingInput">Name</label>
            </div>
            <div class="form-floating mb-3">
                <textarea class="form-control" id="floatingInput" name="address" placeholder="" required></textarea>
                <label for="floatingInput">Address</label>
            </div>
            <div class="form-floating mb-3">
                <input type="number" class="form-control" id="floatingInput" name="contact" placeholder="" required>
                <label for="floatingInput">Contact</label>
            </div>
            <button type="submit" class="btn btn-primary text-white" name="submit">Save</button>
            <a href="index.php?menu=publishers" class="btn btn-secondary text-white">Cancel</a>

        </form>
    </div>
</div>

<?php

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    $opublisher->inputpublisher($id, $name, $address, $contact);
}
