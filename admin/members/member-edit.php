<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Edit Data
    </div>
    <div class="card-body">
        <?php

        $id = $_GET['id'];

        foreach ($otool->showSingleData('member', $id) as $showmember) {
        ?>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="id" placeholder="" value="<?= $showmember['id'] ?>" disabled>
                    <label for="floatingInput">ID</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="name" placeholder="" value="<?= $showmember['name'] ?>" required>
                    <label for="floatingInput">Name</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="username" placeholder="" value="<?= $showmember['username'] ?>" required>
                    <label for="floatingInput">Username</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="floatingInput" name="password" placeholder="" value="<?= $showmember['password'] ?>" required>
                    <label for="floatingInput">Password</label>
                </div>
                <div class="form-floating mb-3">
                    <textarea type="text" class="form-control" id="floatingInput" name="address" placeholder="" required><?= $showmember['address'] ?></textarea>
                    <label for="floatingInput">Address</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="floatingInput" name="contact" placeholder="" value="<?= $showmember['contact'] ?>" required>
                    <label for="floatingInput">Contact</label>
                </div>
                <div class="form-floating mb-3">
                    <select name="status" id="floatingInput" class="form-select" required>
                        <option selected>-- Status --</option>
                        <option value="active" <?= $showmember['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $showmember['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                    <label for="floatingInput">Member Status</label>
                </div>
                <div class="d-flex mb-3">
                    <div class="form-check me-5">
                        <input class="form-check-input" type="radio" name="sex" id="male" value="male" <?= $showmember['sex'] == 'male' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="male">
                            Male
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="sex" id="female" value="female" <?= $showmember['sex'] == 'female' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="female">
                            Female
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary text-white" name="save">Save</button>
                <a href="index.php?menu=members" class="btn btn-secondary text-white">Cancel</a>

            </form>
        <?php }

        if (isset($_POST['save'])) {
            $id = $_GET['id'];
            $name = $_POST['name'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            $address = $_POST['address'];
            $contact = $_POST['contact'];
            $status = $_POST['status'];
            $sex = $_POST['sex'];

            $omember->updateMember($id, $name, $username, $password, $sex, $address, $contact, $status);
            echo "<script>alert('data has been updated')</script>";
            echo '<meta http-equiv="refresh" content="0; url=index.php?menu=members">';
        }
        ?>
    </div>
</div>