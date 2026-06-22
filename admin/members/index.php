<div class="container-fluid px-4">
    <h1 class="mt-4">Members</h1>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page"><a href="index.php?menu=members">Members</a></li>
    </ol>
    <?php
    if (isset($_GET['act'])) {

        $act = $_GET['act'];
        switch ($act) {
            case 'input':
                include 'member-input.php';
                break;
            case 'edit':
                include 'member-edit.php';
                break;
            default:
                include 'member-data.php';
        }
    } else {
        include 'member-data.php';
    }
    ?>

</div>