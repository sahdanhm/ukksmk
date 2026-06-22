    <div class="card-header mb-3">
        <b>Return Detail :</b>
    </div>
    <div class="card-body mb-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <form action="return/return-process.php" method="post">
                        <br />
                        <?php
                        $idborrow = $_GET['id'];
                        $status = $_GET['status'];
                        foreach ($otool->showSingleData('borrow_view', $idborrow) as $data) {
                            echo '<input type="hidden" name="idborrow" value="' . $data['id'] . '" /> ID Borrow  : ' . $data['id'] . "<br/>";
                            echo '<input type="hidden" name="borrow_date" value="' . $data['borrow_date'] . '" /> Borrow Date : ' . $data['borrow_date'] . "<br/>";
                            echo '<input type="hidden" name="return_date" value="' . $data['return_date'] . '" /> Return Date: ' . $data['return_date'] . "<br/>";
                            echo '<input type="hidden" name="idmember" value="' . $data['id_member'] . '" /> Member : ' . $data['member_name'] . "<br/>";
                            echo '<input type="hidden" name="idlibrarian" value="' . $_SESSION['librarian']['id'] . '" /> Librarian : ' . $data['librarian_name'] . "<br/><br/>";
                            $time2 = new DateTime($data['return_date']);
                        }

                        $time1 = new DateTime(date("Y-m-d"));
                        $interval = $time2->diff($time1)->format("%r%a");
                        if ($interval < 0) {
                            $interval = 0;
                        }
                        echo "Late : $interval day(s)";
                        $fineovertime = $interval * 2000;

                        echo '<input type="hidden" name="fineovertime" value="' . $fineovertime . '" /><h5 style="color:red;">Fine : Rp. ' . number_format($fineovertime, '0', ',', '.') . '</h5>';
                        ?>

                </div>
                <div class="col-md-12">
                    <br>
                    <table class="table table-bordered">

                        <tr>
                            <td>Title</td>
                            <td>Borrow Amount</td>
                            <td>Return Amount</td>
                            <td>Note</td>
                            <td>Fine</td>
                        </tr>
                        <?php
                        $i = 1;
                        foreach ($oborrow->showBorrowDetailApproved($idborrow) as $data) {
                        ?>
                            <tr>
                                <td>
                                    <input type="hidden" name="idbook<?= $i; ?>" value="<?= $data['id_book']; ?>" />
                                    <?= $data['title']; ?>
                                </td>
                                <td class="col-md-2">
                                    <input type="hidden" id='borrowamount<?= $i; ?>' name='borrowamount<?= $i; ?>' value="<?= $data['borrow_amount']; ?>">
                                    <?= $data['borrow_amount']; ?>
                                </td>
                                <td class="col-md-2">
                                    <input type="number" class="form-control" id='returnamount<?= $i; ?>' name='returnamount<?= $i; ?>' required="required" onchange="changeValue(order='<?= $i ?>')">
                                </td>
                                <td>
                                    <input type="text" class="form-control" id='note<?= $i; ?>' name='note<?= $i; ?>' required="required" readonly="readonly">
                                </td>
                                <td><input type="hidden" class="form-control" id='price<?= $i; ?>' name='price<?= $i; ?>' value="<?= $data['price']; ?>">
                                    <input type="text" class="form-control" id='finebook<?= $i; ?>' name='finebook<?= $i; ?>' required="required" readonly="readonly">
                                </td>
                            </tr>
                        <?php
                            $i++;
                        }
                        $totaldata = $i - 1;
                        ?>
                    </table>
                    <input type="hidden" name="n" value="<?= $totaldata; ?>" />
                    <input type="hidden" name="idborrow" value="<?= $idborrow; ?>">
                    <button type="submit" class="btn btn-primary" onClick="return confirm('Are you sure want to process this transaction ? ')" <?= $status == 'finished' ? 'disabled' : '' ?> >Process</button>
                    <br /><br />
                    </form>
                </div>
            </div>
        </div>
        <div class="card-footer">
        </div>
    </div>

    <script type="text/javascript">
        function changeValue(ord = order) {
            var borrowAmount = document.getElementById("borrowamount" + ord).value;
            var returnAmount = document.getElementById("returnamount" + ord).value;
            var price = document.getElementById("price" + ord).value;
            var finebook = (borrowAmount - returnAmount) * price;
            if (returnAmount < borrowAmount) {
                document.getElementById("note" + ord).value = "Fined";
            } else if (returnAmount > borrowAmount) {
                document.getElementById("returnamount" + ord).value = returnAmount - 1;
                finebook = 0;
                alert('Too much book returned!!');
            } else {
                document.getElementById("note" + ord).value = "Match";
            }
            document.getElementById("finebook" + ord).value = finebook;

        };
    </script>