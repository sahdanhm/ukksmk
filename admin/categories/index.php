<div class="container-fluid px-4">
    <h1 class="mt-4">Categories</h1>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page"><a href="index.php?menu=categories">Categories</a></li>
    </ol>
    <?php
        if (isset($_GET['act'])) {

            $act = $_GET['act'];
            switch ($act) {
                case 'input':
                    include 'category-input.php';
                    break;
                case 'edit':
                    include 'category-edit.php';
                    break;
                default:
                include 'category-data.php';
            }
        }else{
            include 'category-data.php';
        }
            ?>

</div>