<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Add New Data
    </div>
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="id" value="<?= $otool->autoId('member', 'M'); ?>" placeholder="" readonly>
                <label for="floatingInput">ID</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="name" placeholder="" required>
                <label for="floatingInput">Name</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="username" placeholder="" required>
                <label for="floatingInput">Username</label>
            </div>
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="floatingInput" name="password" placeholder="" required>
                <label for="floatingInput">Password</label>
            </div>
            <div class="form-floating mb-3">
                <textarea class="form-control" id="floatingInput" name="address" placeholder="" required></textarea>
                <label for="floatingInput">Address</label>
            </div>
            <div class="form-floating mb-3">
                <input type="number" class="form-control" id="floatingInput" name="contact" placeholder="" required>
                <label for="floatingInput">Contact</label>
            </div>
            <div class="form-floating mb-3">
                <select name="status" id="floatingInput" class="form-select" required>
                    <option selected>-- Status --</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
                <label for="floatingInput">Member Status</label>
            </div>
            <div class="d-flex mb-3">
                <div class="form-check me-5">
                    <input class="form-check-input" type="radio" name="sex" id="male" value="male">
                    <label class="form-check-label" for="male">
                        Male
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="sex" id="female" value="female">
                    <label class="form-check-label" for="female">
                        Female
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary text-white" name="submit">Save</button>
            <a href="index.php?menu=members" class="btn btn-secondary text-white">Cancel</a>

        </form>
    </div>
</div>
<?php

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sex = $_POST['sex'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];
    $status = $_POST['status'];




    $omember->inputMember($id, $name, $username, $password, $sex, $address, $contact, $status);
}
