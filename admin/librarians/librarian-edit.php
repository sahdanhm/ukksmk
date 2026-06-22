<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Edit Data
    </div>
    <div class="card-body">
        <?php
        $id = $_GET['id'];
        foreach ($otool->showSingleData('librarian', $id) as $showlibrarian) {
        ?>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="id" placeholder="" value="<?= $showlibrarian['id'] ?>" disabled>
                    <label for="floatingInput">ID</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="username" placeholder="" value="<?= $showlibrarian['username'] ?>" required>
                    <label for="floatingInput">Username</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="floatingInput" name="password" placeholder="" value="<?= $showlibrarian['password'] ?>" required>
                    <label for="floatingInput">Password</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="name" placeholder="" value="<?= $showlibrarian['name'] ?>" required>
                    <label for="floatingInput">Name</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="floatingInput" name="contact" placeholder="" value="<?= $showlibrarian['contact'] ?>" required>
                    <label for="floatingInput">Contact</label>
                </div>
                <div class="form-floating mb-3">
                    <textarea type="text" class="form-control" id="floatingInput" name="address" placeholder="" required><?= $showlibrarian['address'] ?></textarea>
                    <label for="floatingInput">Address</label>
                </div>
                <button type="submit" class="btn btn-primary text-white" name="save">Save</button>
                <a href="index.php?menu=librarians" class="btn btn-secondary text-white">Cancel</a>

            </form>
        <?php }

        if (isset($_POST['save'])) {
            $id = $_GET['id'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            $name = $_POST['name'];
            $contact = $_POST['contact'];
            $address = $_POST['address'];

            $olibrarian->updateLibrarian($id, $username, $password, $name, $contact, $address);
            echo "<script>alert('data has been updated')</script>";
            echo '<meta http-equiv="refresh" content="0; url=index.php?menu=librarians">';
        }
        ?>
    </div>
</div>