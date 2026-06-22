<div class="container-fluid px-4">
    <h1 class="mt-4">Books</h1>
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page"><a href="index.php?menu=books">Books</a></li>
    </ol>
    <?php
    if (isset($_GET['act'])) {

        $act = $_GET['act'];
        switch ($act) {
            case 'input':
                include 'book-input.php';
                break;
            case 'show':
                include 'show-book.php';
                break;
            case 'edit':
                include 'book-edit.php';
                break;
            default:
                include 'book-data.php';
        }
    } else {
        include 'book-data.php';
    }
    ?>

</div>