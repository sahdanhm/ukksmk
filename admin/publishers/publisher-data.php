<div class="card mb-4">
    <div class="card-body">
        <a href="index.php?menu=publishers&act=input">
            <button class="btn btn-primary">Add Data</button>
        </a>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Publisher Data
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Contact</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Contact</th>
                    <th>Action</th>
                </tr>
            </tfoot>
            <tbody>
                <?php
                foreach ($otool->showAllData('publisher') as $showpublishers) {
                ?>
                    <tr>
                        <td><?= $showpublishers['id'] ?></td>
                        <td><?= $showpublishers['name'] ?></a></td>
                        <td><?= $showpublishers['address'] ?></td>
                        <td><?= $showpublishers['contact'] ?></td>
                        <td>
                            <a href="index.php?menu=publishers&act=edit&id=<?= $showpublishers['id']; ?>" class="btn btn-secondary">Edit</a>
                            <a href="publishers/publisher-delete.php?id=<?= $showpublishers['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure want to delete this data?')">Delete</a>
                        </td>

                    </tr>
                <?php }
                ?>
            </tbody>
        </table>
    </div>
</div>