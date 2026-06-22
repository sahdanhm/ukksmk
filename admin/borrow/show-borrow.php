<div class="card mb-4">

    <div class="card-header">

        <i class="fas fa-table me-1"></i>
        Transaction Details

    </div>
    <div class="card-body">
        <div class="container-fluid">
            <form action="borrow/borrow-process.php" method="post">
                <div class="row">
                    <div id="print">
                        <div class="col-md-12">
                            <?php
                            // error_reporting(0);
                            $id = $_GET['id'];
                            $status = $_GET['status'];
                            foreach ($otool->showSingleData('borrow_view', $id) as $showdata) {
                                echo 'ID Borrow   : ' . $showdata['id'] . "<br/>";
                                echo 'Borrow Date : ' . $showdata['borrow_date'] . "<br/>";
                                echo 'Return Date : ' . $showdata['return_date'] . "<br/>";
                                echo 'Member      : ' . $showdata['member_name'] . "<br/>";
                                echo 'Librarian   : ' . $showdata['librarian_name'] . "<br/>";
                            }
                            ?>
                        </div>
                        <div class="col-md-12">
                            <br>
                            <table class="table table-bordered">

                                <tr>
                                    <td>Title</td>
                                    <td>Amount</td>
                                    <td>Status</td>
                                    <td>Reason</td>
                                </tr>
                                <?php
                                $i = 1;
                                foreach ($oborrow->showBorrowDetail($id) as $showdata) {
                                ?>
                                    <tr>
                                        <td>
                                            <input type="hidden" name="idbook<?= $i; ?>" value="<?= $showdata['id_book']; ?>" />
                                            <?= $showdata['title']; ?>
                                        </td>
                                        <td class="col-md-2"><input type="number" name='amount<?= $i; ?>' value="<?= $showdata['borrow_amount']; ?>" class="form-control" id="amount<?= $i; ?>" oninput='amountVal(<?= $i; ?>)'></td>
                                        <td class="col-md-2">
                                            <select name='status<?= $i; ?>' id="status<?= $i; ?>" class="form-control" onchange="approvementChange(<?= $i; ?>)">
                                                <option value="approved"> Approved </option>
                                                <option value="disapproved" <?= $showdata['status'] == 'disapproved' ? 'selected' : '' ?> > Disapproved </option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name='reason<?= $i; ?>' value="<?= $showdata['reason']; ?>">
                                        </td>
                                    </tr>
                                <?php
                                    $i++;
                                }
                                $totaldata = $i - 1;
                                ?>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <input type="hidden" name="n" value="<?= $totaldata; ?>" />
                        <input type="hidden" name="idborrow" value="<?= $id; ?>">
                        <input type="hidden" name="idlibrarian" value="<?= $_SESSION['librarian']['id']; ?>">
                        <select name="process" class="" style="width: 120px; height: 40px; border-radius:5px; border-color:cadetblue; padding:5px;">
                            <option value="finished">Finish</option>
                            <option value="canceled">Cancel</option>
                        </select>
                        <button type="submit" class="btn btn-primary" onClick="return confirm('Are you sure you want to process this transaction ? ')" <?= $status !== 'process' ? 'disabled' : ''; ?>>Process</button>
                        <button type="button" class="btn btn-primary" onClick="printDokumen()" <?= $status == 'process' ? 'disabled' : '' ?>>Print</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-footer">
            <a href="index.php?menu=borrow"> <button class="btn btn-dark">Back</button></a>
        </div>
    </div>

    <script>
        function printDokumen() {
            var printContents = document.getElementById('print').innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            location.reload();
        }
        let amountvalue = 1;

        function amountVal(i) {
            amountvalue = document.getElementById("amount" + i).value;
        }

        function approvementChange(i) {
            const select = document.getElementById('status' + i);
            const amount = document.getElementById('amount' + i);
            if (select.value == 'disapproved') {
                amount.value = 0;
            } else {
                amount.value = amountvalue;
            }
        }
    </script>