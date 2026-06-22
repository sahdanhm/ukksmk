<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Add New Data
    </div>
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="id" placeholder="" value="<?= $otool->autoId('librarian', 'L') ?>" readonly>
                <label for="floatingInput">ID</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="username" placeholder="">
                <label for="floatingInput">Username</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="floatingInput" name="password" placeholder="">
                <label for="floatingInput">Password</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="name" placeholder="">
                <label for="floatingInput">Name</label>
            </div>
            <div class="form-floating mb-3">
                <input type="number" class="form-control" id="floatingInput" name="contact" placeholder="">
                <label for="floatingInput">Contact</label>
            </div>
            <div class="form-floating mb-3">
                <textarea type="text" class="form-control" id="floatingInput" name="address" placeholder=""></textarea>
                <label for="floatingInput">Address</label>
            </div>
            <button type="submit" class="btn btn-primary text-white" name="submit">Save</button>
            <a href="index.php?menu=librarians" class="btn btn-secondary text-white">Cancel</a>
        </form>
    </div>
</div>
<?php

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];

    $olibrarian->inputLibrarian($id, $username, $password, $name, $contact, $address);
}
