<div class="card mb-4">
    <div class="card-body">
        <a href="index.php?menu=categories&act=input">
            <button type="button" class="btn btn-primary">Add Data</button>
        </a>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Category Data
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Action</th>
                </tr>
            </tfoot>
            <tbody>
                <?php
            
                foreach ($otool->showAllData('category') as $showcategories) {
                ?>
                    <tr>
                        <td><?= $showcategories['id'] ?></td>
                        <td><?= $showcategories['name'] ?></td>
                        <td class="text-center">
                            <a href="index.php?menu=categories&act=edit&id=<?= $showcategories['id']; ?>" type="button" class="btn btn-secondary">Edit</a>
                            <a href="categories/category-delete.php?id=<?= $showcategories['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure want to delete this data?')">Delete</a>

                        </td>
                    </tr>
                <?php }
                ?>
            </tbody>
        </table>
    </div>
</div>