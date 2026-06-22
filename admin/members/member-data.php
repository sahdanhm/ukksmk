<div class="card mb-4">
    <div class="card-body">
        <a href="index.php?menu=members&act=input">
            <button class="btn btn-primary">Add Data</button>
        </a>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Member Data
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Sex</th>
                    <th>Address</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Sex</th>
                    <th>Address</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </tfoot>
            <tbody>
                <?php
                foreach ($otool->showAllData('member') as $showmembers) {
                ?>
                    <tr>
                        <td><?= $showmembers['id'] ?></td>
                        <td><?= $showmembers['name'] ?></td>
                        <td><?= $showmembers['username'] ?></td>
                        <td><?= $showmembers['password'] ?></td>
                        <td><?= $showmembers['sex'] ?></td>
                        <td><?= $showmembers['address'] ?></td>
                        <td><?= $showmembers['contact'] ?></td>
                        <td><?= $showmembers['status'] ?></td>
                        <td>
                            <a href="index.php?menu=members&act=edit&id=<?= $showmembers['id']; ?>" class="btn btn-secondary">Edit</a>
                            <a href="members/member-delete.php?id=<?= $showmembers['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure want to delete this data?')">Delete</a>
                        </td>

                    </tr>
                <?php }
                ?>
            </tbody>
        </table>
    </div>
</div>