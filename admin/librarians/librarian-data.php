<div class="card mb-4">
    <div class="card-body">
        <a href="index.php?menu=librarians&act=input">
            <button type="button" class="btn btn-primary">Add Data</button>
        </a>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Librarian Data
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </tfoot>
            <tbody>
                <?php
                foreach ($otool->showAllData('librarian') as $showlibrarians) {
                ?>
                    <tr>
                        <td><?= $showlibrarians['id'] ?></td>
                        <td><?= $showlibrarians['username']; ?></td>
                        <td><?= $showlibrarians['password'] ?></td>
                        <td><?= $showlibrarians['name'] ?></td>
                        <td><?= $showlibrarians['contact'] ?></td>
                        <td><?= $showlibrarians['address'] ?></td>
                        <td>
                            <a href="index.php?menu=librarians&act=edit&id=<?= $showlibrarians['id']; ?>" type="button" class="btn btn-secondary">Edit</a>
                            <a href="librarians/librarian-delete.php?id=<?= $showlibrarians['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure want to delete this data?')">Delete</a>

                        </td>

                    </tr>
                <?php }
                ?>
            </tbody>
        </table>
    </div>
</div>