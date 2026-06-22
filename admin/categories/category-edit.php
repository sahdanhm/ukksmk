<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Edit Data
    </div>
    <div class="card-body">
        <?php
        $id = $_GET['id'];
        foreach ($otool->showSingleData('category', $id) as $showcategory) {
        ?>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="id" placeholder="" value="<?= $showcategory['id'] ?>" disabled>
                    <label for="floatingInput">ID</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="name" placeholder="" value="<?= $showcategory['name'] ?>" required>
                    <label for="floatingInput">Name</label>
                </div>
                <button type="submit" class="btn btn-primary text-white" name="save">Save</button>
                <a href="index.php?menu=categories" class="btn btn-secondary text-white">Cancel</a>

            </form>
        <?php }

        if (isset($_POST['save'])) {
            $id = $_GET['id'];
            $name = $_POST['name'];
            $ocategory->updateCategory($id, $name);
            echo "<script>alert('data has been updated')</script>";
            echo '<meta http-equiv="refresh" content="0; url=index.php?menu=categories">';
        }
        ?>
    </div>
</div>