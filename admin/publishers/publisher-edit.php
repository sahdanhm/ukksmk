<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Edit Data
    </div>
    <div class="card-body">
        <?php

        $id = $_GET['id'];

        foreach ($otool->showSingleData('publisher', $id) as $showpublisher) {
        ?>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="id" value="<?= $otool->autoId('publisher', 'P'); ?>" placeholder="" readonly>
                    <label for="floatingInput">ID</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="floatingInput" name="name" placeholder="" value="<?= $showpublisher['name'] ?>" required>
                    <label for="floatingInput">Name</label>
                </div>
                <div class="form-floating mb-3">
                    <textarea class="form-control" id="floatingInput" name="address" placeholder="" required><?= $showpublisher['address'] ?></textarea>
                    <label for="floatingInput">Address</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="number" class="form-control" id="floatingInput" name="contact" placeholder="" value="<?= $showpublisher['contact'] ?>" required>
                    <label for="floatingInput">Contact</label>
                </div>
                <button type="submit" class="btn btn-primary text-white" name="save">Save</button>
                <a href="index.php?menu=publishers" class="btn btn-secondary text-white">Cancel</a>


            </form>
        <?php }

        if (isset($_POST['save'])) {
            $id = $_GET['id'];
            $name = $_POST['name'];
            $address = $_POST['address'];
            $contact = $_POST['contact'];

            
            $opublisher->updatePublisher($id, $name, $address, $contact);
            echo "<script>alert('data has been updated')</script>";
            echo '<meta http-equiv="refresh" content="0; url=index.php?menu=publishers">';
        }
        ?>
    </div>
</div>