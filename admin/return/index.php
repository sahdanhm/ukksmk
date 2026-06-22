<div class="container-fluid px-4">
    <h1 class="mt-4">Return Transactions</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Return Transactions</li>
    </ol>
    <?php
    $act=$_GET["act"];
    if ($act=="show")
    {
        include("show-return.php");
    }
    else
    {
        include("return-data.php");
    }
    ?>
</div>