<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Add New Data
    </div>
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">


            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="id" placeholder="" value="<?= $otool->autoId('category', 'C'); ?>" hidden>
                <label for="floatingInput">ID</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="name" placeholder="">
                <label for="floatingInput">Name</label>
            </div>
            <button type="submit" class="btn btn-primary text-white" name="submit">Save</button>
            <a class="btn btn-secondary text-white" href="index.php?menu=categories">Cancel</a>

        </form>
    </div>
</div>
<?php
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];

    $ocategory->inputCategory($id, $name);
}
