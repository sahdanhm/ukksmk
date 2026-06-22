<style>
    @media print {
        body{
            font-family: Tahoma, Geneva, Verdana, sans-serif;
        }
        h1 {
            font-weight: bold;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .text-center {
            text-align: center;
        }

        .table {
            border-collapse: collapse;
            width: 100%;
            margin: 50px 0;
        }

        .table th,
        td {
            text-align: left;
            padding: 8px;
        }

        .table thead tr {
            border-bottom: 0.5px solid;
        }

        .table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .float-right {
            float: right;
        }
    }
</style>
<?php
$idborrow = $_GET['id'];
require_once "../config/connection.php";
require_once "../config/sql.php";
$otool = new Tools();
$oborrow = new Borrow();
$data = $otool->showSingleData('borrow_view', $idborrow);
$data = $data[0];
date_default_timezone_set('Asia/Jakarta');

?>
<h1>librera</h1>
<h1 class="text-center">Reciept</h1>
<h5 class="float-right"><?= date("l\, j M Y h:i a"); ?></h5>

<table>
    <tr>
        <td>ID Member</td>
        <td>:</td>
        <td><?= $data['id_member'] ?>
        </td>
    </tr>
    <tr>
        <td>Member</td>
        <td>:</td>
        <td><?= $data['member_name'] ?>
        </td>
    </tr>
    <tr>
        <td>Librarian</td>
        <td>:</td>
        <td><?= $data['librarian_name'] ?>
        </td>
    </tr>
    <tr>
        <td>ID Borrow</td>
        <td>:</td>
        <td><?= $data['id'] ?>
        </td>
    </tr>
    <tr>
        <td>Borrow Date</td>
        <td>:</td>
        <td><?= $data['borrow_date'] ?>
        </td>
    </tr>
    <tr>
        <td>Return Date</td>
        <td>:</td>
        <td><?= $data['return_date'] ?>
        </td>
    </tr>
    <tr>
        <td>Status</td>
        <td>:</td>
        <td><?= $data['status'] ?>
        </td>
    </tr>
</table>

<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Title</th>
            <th>Author</th>
            <th>Publisher</th>
            <th>Category</th>
            <th>Location</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        foreach ($oborrow->showBookByIdborrow($idborrow) as $data) {

        ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= $data['title']; ?></td>
                <td><?= $data['author']; ?></td>
                <td><?= $data['publisher_name']; ?></td>
                <td><?= $data['category_name']; ?></td>
                <td><?= $data['location']; ?></td>

            </tr>
        <?php } ?>
    </tbody>

</table>

<script>
    window.print()
</script>
<?php
echo '<meta http-equiv="refresh" content="0; url=../index.php?page=transactions">';

?>