<div class="container-fluid px-4">
    <h1 class="mt-4">Librarians</h1>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page"><a href="index.php?menu=librarians">Librarians</a></li>
    </ol>
    <?php
    if (isset($_GET['act'])) {

        $act = $_GET['act'];
        switch ($act) {
            case 'input':
                include 'librarian-input.php';
                break;
            case 'edit':
                include 'librarian-edit.php';
                break;
            default:
                include 'librarian-data.php';
        }
    } else {
        include 'librarian-data.php';
    }
    ?>

</div>