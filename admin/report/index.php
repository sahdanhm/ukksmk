<div class="container-fluid px-4">
    <h1 class="mt-4">Report</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Report</li>
    </ol>
    <div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Filter by Date
    </div>
    <div class="card-body">
        <form action="" method="post">

			<div class=" mb-3">
              <label>Start Date : </label>
			  <input type="date" name="startdate" required="required">
			</div>

            <div class="mb-3">
              <label>End Date : </label>
			  <input type="date" name="enddate" required="required">
			</div>
            <button type="submit" class="btn btn-primary" name="bshow">Show Data</button>
        </form>
        <div id="print">
        <?php
        require_once '../config/connection.php';
        require_once '../config/sql.php';
        $oborrow = new Borrow();
        if(isset($_POST['bshow'])){

            $startdate=$_POST['startdate'];
            $enddate=$_POST['enddate'];
            ?>
            <br/>
            <h3 align="center">TRANSACTIONS REPORT</h3>
            <h4 align="center">LIBRERA</h4>
            <h4 align="center">______________________________________________________________________</h4>
            <br/>
            <p align="center"><b>FROM : <?= $startdate; ?> | UNTIL : <?= $startdate; ?></b></p>
            <table class="table table-bordered">
            <thead>
                <tr border="1">
                    <th>ID Borrow</th>
                    <th>Borrow Date</th>
                    <th>Return Date</th>
                    <th>Member</th>
                    <th>Librarian</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
				foreach($oborrow->showReport($startdate, $enddate) as $show){
				?>
                <tr border="1">
                    
                    <td><?= $show['id'];?></td>
                    <td><?= $show['borrow_date'];?></td>
                    <td><?= $show['return_date'];?></td>
                    <td><?= $show['member_name'];?></td>
                    <td><?= $show['librarian_name'];?></td>
                    <td><?= $show['status'];?></td>
                </tr>
                <?php
					}
				?>
            </tbody>
        </table>
        </div>
        <button type="button" class="btn btn-primary" onClick="printDocument()" >Print</button>
        <?php

        }
        ?>
        
            </div>
    <div class="card-footer">
    </div>
</div>

<script>
    function printDocument() {
        var printContents = document.getElementById('print').innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
        location.reload();
    }
    </script>