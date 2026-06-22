
<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Borrow Data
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
				foreach($otool->showAllData('borrow_view') as $showborrow){
				?>
                <tr>
                    
                    <td><?= $showborrow['id'];?></td>
                    <td><?= $showborrow['borrow_date'];?></td>
                    <td><?= $showborrow['return_date'];?></td>
                    <td><?= $showborrow['member_name'];?></td>
                    <td><?= $showborrow['librarian_name'];?></td>
                    <td><?= $showborrow['status'];?></td>
                    <td>
                        <a href="index.php?menu=borrow&act=show&status=<?= $showborrow['status'];?>&id=<?= $showborrow['id'];?>"><button type="button" class="btn btn-secondary"> See Details </button></a>
                    </td>
                </tr>
                <?php
					}
				?>
            </tbody>
        </table>
    </div>
</div>