
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Has not returned yet
    </div>
    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>ID Borrow</th>
                    <th>Borrow Date</th>
                    <th>Return Date</th>
                    <th>Member</th>
                    <th>Librarian</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>ID Borrow</th>
                    <th>Borrow Date</th>
                    <th>Return Date</th>
                    <th>Member</th>
                    <th>Librarian</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </tfoot>
            <tbody>
                <?php
				foreach($oborrow->showBorrowedStatus() as $data){
				?>
                <tr>
                    
                    <td><?= $data['id'];?></td>
                    <td><?= $data['borrow_date'];?></td>
                    <td><?= $data['return_date'];?></td>
                    <td><?= $data['member_name'];?></td>
                    <td><?= $data['librarian_name'];?></td>
                    <td><?= $data['status'];?></td>
                    <td>
                        <a href="index.php?menu=return&act=show&status=<?= $data['status'];?>&id=<?= $data['id'];?>"><button type="button" class="btn btn-secondary"> See </button></a>
                    </td>
                </tr>
                <?php
					}
				?>
            </tbody>
        </table>
    </div>
</div>