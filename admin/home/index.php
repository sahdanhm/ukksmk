<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <p>Borrow Transactions</p>
                    <?php
                    foreach ($otool->countData('borrow') as $borrow) {
                    ?>
                        <p class="small text-white stretched-link">
                            <b>Total : <?= $borrow['total'] ?> data(s)</b>
                        </p>
                    <?php } ?>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="index.php?menu=borrow">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <p>Return Transactions</p>
                    <?php
                    foreach ($otool->countData('returnbook') as $return) {
                    ?>
                        <p class="small text-white stretched-link">
                            <b>Total : <?= $return['total'] ?> data(s)</b>
                        </p>
                    <?php } ?>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="index.php?menu=return">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <p>Members</p>
                    <?php
                    foreach ($otool->countData('member') as $members) {
                    ?>
                        <p class="small text-white stretched-link">
                            <b>Total : <?= $members['total'] ?> data(s)</b>
                        </p>
                    <?php } ?>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="index.php?menu=members">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <p>Books</p>
                    <?php
                    foreach ($otool->countData('book') as $books) {
                    ?>
                        <p class="small text-white stretched-link">
                            <b>Total : <?= $books['total'] ?> data(s)</b>
                        </p>
                    <?php } ?>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="index.php?menu=books">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <p>Categories</p>
                    <?php
                    foreach ($otool->countData('category') as $categories) {
                    ?>
                        <p class="small text-white stretched-link">
                            <b>Total : <?= $categories['total'] ?> data(s)</b>
                        </p>
                    <?php } ?>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="index.php?menu=categories">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <p>Publishers</p>
                    <?php
                    foreach ($otool->countData('publisher') as $publishers) {
                    ?>
                        <p class="small text-white stretched-link">
                            <b>Total : <?= $publishers['total'] ?> data(s)</b>
                        </p>
                    <?php } ?>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="index.php?menu=publishers">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <p>Librarians</p>
                    <?php
                    foreach ($otool->countData('librarian') as $librarians) {
                    ?>
                        <p class="small text-white stretched-link">
                            <b>Total : <?= $librarians['total'] ?> data(s)</b>
                        </p>
                    <?php } ?>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="index.php?menu=librarians">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        

    </div>

</div>