<div class="container-fluid px-4">
    <h1 class="mt-4">Publishers</h1>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page"><a href="index.php?menu=publishers">Publishers</a></li>
    </ol>
    <?php
    if (isset($_GET['act'])) {

        $act = $_GET['act'];
        switch ($act) {
            case 'input':
                include 'publisher-input.php';
                break;
            case 'show':
                include 'show-publisher.php';
                break;
            case 'edit':
                include 'publisher-edit.php';
                break;
            default:
                include 'publisher-data.php';
        }
    } else {
        include 'publisher-data.php';
    }
    ?>

</div>