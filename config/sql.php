<?php
require_once "connection.php";
class Tools extends DB
{
    public function autoId($table, $letter)
    {
        $sql = mysqli_query($this->conn, "select max(id) as lastId from $table");
        $data = mysqli_fetch_array($sql);
        $id = $data['lastId'];
        $order = (int) substr($id, 1, 4);
        $order++;
        $id = $letter . sprintf("%04s", $order);
        return $id;
    }

    public function showAllData($table)
    {
        $sql = mysqli_query($this->conn, "select * from $table");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
    public function showSingleData($table, $id)
    {
        $sql = mysqli_query($this->conn, "select * from $table where id = '$id'");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
    public function deleteData($table, $id)
    {
        mysqli_query($this->conn, "delete from $table where id = '$id'");
    }
    public function countData($table)
    {
        $sql = mysqli_query($this->conn, "select count(*) as total from $table");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
}
class Book extends DB
{
    public function showRandomBooks()
    {
        $sql = mysqli_query($this->conn, "select * from book order by rand() limit 8");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
    public function showTopBooks()
    {
        $sql = mysqli_query($this->conn, "select sum(borrow_amount) as borrow_sum,book.* from book,borrow_detail where id = borrow_detail.id_book GROUP by id ORDER BY borrow_sum DESC LIMIT 3");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
    public function showBooksByKeyword($keyword)
    {
        $sql = mysqli_query($this->conn, "select match(id, title, isbn, id_category, author, id_publisher, description, location) against('$keyword' IN NATURAL LANGUAGE MODE) as score, book.* from book where match(id, title, isbn, id_category, author, id_publisher, description, location) against('$keyword' IN NATURAL LANGUAGE MODE) ORDER BY score DESC;");
        if ($sql) {
            while ($row = mysqli_fetch_array($sql)) {
                $data[] = $row;
            }
            if ($data) {
                return $data;
            } else {
                return false;
            }
        }
    }
    public function showBooksByCategory($category)
    {
        $sql = mysqli_query($this->conn, "select * from book_view where category_name like '%$category%'");
        if ($sql) {
            while ($row = mysqli_fetch_array($sql)) {
                $data[] = $row;
            }
            if ($data) {
                return $data;
            } else {
                return false;
            }
        }
    }
    public function showBooksByAuthor($author)
    {
        $sql = mysqli_query($this->conn, "select * from book where author like '%$author%'");
        if ($sql) {
            while ($row = mysqli_fetch_array($sql)) {
                $data[] = $row;
            }
            if ($data) {
                return $data;
            } else {
                return false;
            }
        }
    }
    public function showBooksByPublisher($publisher)
    {
        $sql = mysqli_query($this->conn, "select * from book_view where publisher_name like '%$publisher%'");
        if ($sql) {
            while ($row = mysqli_fetch_array($sql)) {
                $data[] = $row;
            }
            if ($data) {
                return $data;
            } else {
                return false;
            }
        }
    }
    public function inputBook($id, $title, $publication_date, $stock, $isbn, $category, $author, $publisher, $coverimg, $description, $price, $location)
    {
        mysqli_query($this->conn, "insert into book values ('$id','$title','$publication_date','$stock','$isbn','$category','$author','$publisher','$coverimg','$description','$price','$location')");
    }
    public function updateBook($id, $title, $publication_date, $stock, $isbn, $category, $author, $publisher, $coverimg, $description, $price, $location)
    {
        mysqli_query($this->conn, "update book set title = '$title',publication_date = '$publication_date',stock = '$stock',isbn = '$isbn',id_category = '$category',author = '$author',id_publisher = '$publisher',coverimg = '$coverimg',description = '$description',price = '$price',location = '$location' where id = '$id'");
    }
}
class Category extends DB
{
    public function inputCategory($id, $name)
    {
        mysqli_query($this->conn, "insert into category values ('$id','$name')");
    }
    public function updateCategory($id, $name)
    {
        mysqli_query($this->conn, "update category set name = '$name' where id = '$id'");
    }
}
class Publisher extends DB
{

    public function inputPublisher($id, $name, $address, $contact)
    {
        mysqli_query($this->conn, "insert into publisher values ('$id','$name','$address','$contact')");
    }
    public function updatePublisher($id, $name, $address, $contact)
    {
        mysqli_query($this->conn, "update publisher set name = '$name',address = '$address',contact = '$contact' where id = '$id'");
    }
}
class Member extends DB
{

    public function inputMember($id, $name, $username, $password, $sex, $address, $contact, $status)
    {
        mysqli_query($this->conn, "insert into member values ('$id','$name','$username','$password','$sex','$address','$contact','$status')");
    }
    public function updateMember($id, $name, $username, $password, $sex, $address, $contact, $status)
    {
        mysqli_query($this->conn, "update member set name = '$name',username = '$username',password = '$password',sex = '$sex',address = '$address',contact = '$contact',status = '$status' where id = '$id'");
    }
}
class Librarian extends DB
{
    public function inputLibrarian($id, $username, $password, $name, $contact, $address)
    {
        mysqli_query($this->conn, "insert into librarian values ('$id','$username','$password', '$name','$contact','$address')");
    }
    public function updateLibrarian($id, $username, $password, $name, $contact, $address)
    {
        mysqli_query($this->conn, "update librarian set username = '$username',password = '$password',name = '$name',contact = '$contact',address = '$address' where id = '$id'");
    }

    // Dari Pak Acep sementara
    public function tampilPetugasLogin($username, $password)
    {
        $sql = mysqli_query($this->conn, "select * from librarian where username = '$username' and password = '$password'");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
    public function cekLogin($username, $password)
    {
        $sql = mysqli_query($this->conn, "select count(*) as total from librarian where username = '$username' and password = '$password'");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
}
class Borrow extends DB
{
    public function autoId($table, $letter)
    {
        $sql = mysqli_query($this->conn, "select max(id) as lastId from $table");
        $data = mysqli_fetch_array($sql);
        $id = $data['lastId'];
        $order = (int) substr($id, 2, 4);
        $order++;
        $id = $letter . sprintf("%04s", $order);
        return $id;
    }
    public function inputBorrow($id, $returndate, $status, $idmember, $idlibrarian)
    {
        mysqli_query($this->conn, "insert into borrow values ('$id',now(),'$returndate','$status','$idmember','$idlibrarian')");
    }
    public function inputBorrowDetail($idborrow, $idbook, $amount, $status, $reason)
    {
        mysqli_query($this->conn, "insert into borrow_detail values (null,'$idborrow','$idbook','$amount','$status','$reason')");
    }
    public function showBookByIdborrow($idborrow)
    {
        $sql = mysqli_query($this->conn, "SELECT book_view.title,category_name,author,publisher_name,location FROM book_view,borrow_detail_view where borrow_detail_view.id_borrow='$idborrow' AND book_view.id = borrow_detail_view.id_book");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
    public function showBorrowDetail($id)
    {
        $sql = mysqli_query($this->conn, "SELECT * FROM borrow_detail_view where id_borrow='$id'");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
    public function showBorrowedBook($idmember)
    {
        $sql = mysqli_query($this->conn, "SELECT id,id_book FROM borrow_detail_view,borrow_view where borrow_view.id_member='$idmember' AND borrow_view.id = borrow_detail_view.id_borrow");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
    public function showBorrowedStatus()
    {
        $sql = mysqli_query($this->conn, "SELECT * FROM borrow_view where status='borrowed'");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
    public function showBorrowDetailApproved($id)
    {
        $sql = mysqli_query($this->conn, "SELECT * FROM borrow_detail_view where id_borrow='$id' and status='approved'");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
    public function editBorrowDetail($idborrow, $idbook, $amount, $status, $reason)
    {
        $sql = mysqli_query($this->conn, "update borrow_detail set borrow_amount='$amount', status='$status', reason='$reason' where id_borrow='$idborrow' and id_book='$idbook'");
    }
    public function editBorrow($idborrow, $status, $idlibrarian)
    {
        $sql = mysqli_query($this->conn, "update borrow set status='$status',id_librarian = '$idlibrarian' where id='$idborrow'");
    }
    public function showReport($startdate, $enddate)
    {
        $sql = mysqli_query($this->conn, "SELECT * FROM borrow_view
WHERE borrow_date BETWEEN '$startdate' AND '$enddate'");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
}
class ReturnBook extends DB
{
    public function inputReturnDetail($id, $idbuku, $jml, $jmlkembali, $ket, $denbk)
    {
        mysqli_query($this->conn, "insert into return_detail values (null,'$id','$idbuku','$jml', '$jmlkembali','$ket','$denbk')");
    }
    public function inputReturn($id, $tglkbl, $denbk, $fineovertime, $idborrow, $idang, $idptg, $stskem)
    {
        mysqli_query($this->conn, "insert into returnbook values ('$id','$tglkbl',null,'$fineovertime','$idborrow', '$idang','$idptg','$stskem')");
    }
}
class Login extends DB
{
    public function login($table, $username, $password)
    {
        $sql = mysqli_query($this->conn, "select * from $table where username = '$username' and password = '$password'");
        $search = mysqli_num_rows($sql);
        if ($search > 0) {
            $row = mysqli_fetch_array($sql);
            return $row;
        } else {
            return false;
        }
    }
    public function details($sql)
    {
        $query = $this->conn->query($sql);
        $row = mysqli_fetch_array($query);
        return $row;
    }
    public function escapeString($str)
    {
        return $this->conn->real_escape_string($str);
    }
}
class Cart extends DB
{
    public function inputCart($idcart, $idmember, $idbook, $amount)
    {
        mysqli_query($this->conn, "insert into cart values('$idcart','$idmember','$idbook','$amount')");
    }
    public function deleteCart($idcart)
    {
        mysqli_query($this->conn, "delete from cart where id = '$idcart'");
    }
    public function showCarts($idmember)
    {
        $sql = mysqli_query($this->conn, "select * from book,cart where book.id = cart.id_book and cart.id_member = '$idmember'");
        while ($row = mysqli_fetch_array($sql)) {
            $data[] = $row;
        }
        return $data;
    }
}











class datalogin extends DB
{
    public function login($user, $pass)
    {
        $sql = mysqli_query($this->conn, "SELECT * FROM tbl_anggota WHERE username='$user' and password='$pass'");
        $row = mysqli_fetch_array($sql);
        $cari = mysqli_num_rows($sql);
        if ($cari > 0) {
            return $row['id_anggota'];
        } else {
            return false;
        }
    }
    public function details($sql)
    {
        $query = $this->conn->query($sql);
        $row = mysqli_fetch_array($query);
        return $row;
    }
    public function escape_string($value)
    {
        return $this->conn->real_escape_string($value);
    }
}
