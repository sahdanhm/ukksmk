<?php

$allborrow = $otool->showAllData('borrow');
foreach ($allborrow as $data) {
    if ($data['id_member'] == $_SESSION['user']['id']) {
        $transaction[] = $data;
    }
}
if ($transaction) {
?>

    <div class="container mt-5">
        <div class="row g-3 row-cols-2 row-cols-lg-4">
            <?php
            $i = 0;
            foreach ($transaction as $data) {
                $totaldata = 0;
                foreach ($oborrow->showBorrowDetail($data['id']) as $borrowdetail) {
                    $totaldata++;
                    $books[] = $borrowdetail['title'];
                }
            ?>
                <div class="col" style="order:<?= $i ?>;">
                    <div class="card h-100">
                        <h5 class="card-header"><?= $data['borrow_date'] ?></h5>
                        <div class="card-body">
                            <h5 class="card-title"><?= $totaldata  ?> book(s)</h5>
                            <p class="card-text fs-6"><?= implode(', ', $books)  ?></p>
                        </div>
                        <div class="card-footer bg-body">
                            <a href="public/print-transaction.php?id=<?= $data['id'] ?>" class="btn btn-outline-secondary">Print</a>
                        </div>
                    </div>
                </div>
            <?php unset($books);
                $i--;
            } ?>
        </div>
    </div>
<?php } else {
    include 'assets/error/datanotfound.html';
}
