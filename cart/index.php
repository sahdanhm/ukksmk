<style>
    .card-text {
        font-size: 1em;
    }
</style>
<?php
error_reporting(0);
$idmember = $_SESSION['user']['id'];
if ($ocart->showCarts($idmember)) {
?>
    <div class="container">
        <div class="row">

            <?php
            $datacount = 0;
            foreach ($ocart->showCarts($idmember) as $showcart) {
                $datacount++;
            ?>
                <div class="col-6 col-md-4">
                    <div class="card mb-3 mt-5">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="assets/img/books/<?= $showcart['coverimg'] ?>" class="img-fluid rounded-start" alt="<?= $showcart['coverimg'] ?>">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title fs-6 text-truncate"><?= $showcart['title'] ?></h5>
                                    <p class="card-text text-truncate"><small><?= $showcart['author'] ?></small></p>
                                    <a href="cart/cart-delete.php?id=<?= $showcart['id'] ?>" class="text-end"><i class="bi bi-trash fs-4 text-danger"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="position-sticky bottom-0 bg-body p-5 z-1 shadow rounded-3 w-25 ms-auto">
        <p class=""><?= $datacount ?> book(s) in your cart</p>
        <form action="cart/cart-to-borrow.php">
            <div class="d-grid">
                <input type="text" name="idmember" value="<?= $_SESSION['user']['id'] ?>" hidden>
                <button class="btn btn-outline-secondary">Borrow</button>
            </div>
        </form>
    </div>
<?php } else {
    include 'assets/error/datanotfound.html';
}
?>
<div class="alert alert-success top-50 start-50 z-2 translate-middle position-fixed" role="alert" id="borrowalert">
    <i class="bi bi-send-check me-3"></i>
    You've successfully borrowed, check your <a href="index.php?page=transactions" class="alert-link">proof of transaction</a>
</div>

    <div class="alert alert-success top-50 start-50 z-2 translate-middle position-fixed" role="alert" id="deletealert">
        <i class="bi bi-check-circle me-3"></i>
       Deleted from Cart</a>
    </div>