<div class="card mb-4">
    <div class="card-body">
        <a href="index.php?menu=books&act=input">
            <button class="btn btn-primary">Add Data</button>
        </a>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Book Data
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Publisher</th>
                    <th>Amount</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Image</th>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Publisher</th>
                    <th>Amount</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
            </tfoot>
            <tbody>
                <?php
                foreach ($otool->showAllData('book') as $showbooks) {
                ?>
                    <tr>
                        <td><img src="../assets/img/books/<?php
                                                            $photo = $showbooks['coverimg'];
                                                            if ($photo == '') {
                                                                echo 'no_photo.jpg';
                                                            } else {
                                                                echo $showbooks['coverimg'];
                                                            }

                                                            ?>" alt="" width="50px" height="50px"></td>

                        <td><?= $showbooks['id'] ?></td>
                        <td><a href="index.php?menu=books&act=show&id=<?= $showbooks['id'] ?>"><?= $showbooks['title'] ?></a></td>
                        <td><?= $showbooks['id_category'] ?></td>
                        <td><?= $showbooks['id_publisher'] ?></td>
                        <td><?= $showbooks['stock'] ?></td>
                        <td><?= $showbooks['location'] ?></td>
                        <td>
                            <a href="index.php?menu=books&act=edit&id=<?= $showbooks['id']; ?>" class="btn btn-secondary">Edit</a>
                            <a href="books/book-delete.php?id=<?= $showbooks['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure want to delete this data?')">Delete</a>
                        </td>

                    </tr>
                <?php }
                ?>
            </tbody>
        </table>
    </div>
</div>