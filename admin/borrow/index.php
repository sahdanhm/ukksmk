<div class="container-fluid px-4">
    <h1 class="mt-4">Borrow Transactions</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Borrow Transactions</li>
    </ol>
    <?php
    error_reporting(0);
    $act=$_GET["act"];
    if ($act=="show")
    {
        include "show-borrow.php";
    }
    else
    {
        include "borrow-data.php";
    }
    ?>
</div>