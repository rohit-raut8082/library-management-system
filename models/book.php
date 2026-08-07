<?php
// Funnction to store book
function storeBook($conn, $param)
{

    extract($param);
    $datetime = date("Y-m-d H:i:s");
    $sql = "INSERT INTO books
            (title,isbn,author,category_id,publisher,quantity,shelf_location,publication_year,created_at) VALUES (?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql); //Here is the SQL query. Don't run it yet. First, prepare it.

    $stmt->bind_param(  //Put the value into the placeholder (?).
        "sssisisis",    //This tells MySQL the data type.
        $title,
        $isbn,
        $author,
        $category_id,
        $publisher,
        $quantity,
        $shelf_location,
        $publication_year,
        $datetime
    );
    return $stmt->execute(); //sends the query to MySQL.
}

//Function to get categories
function getCategories($conn)
{
    $sql = "SELECT id, category_name FROM categories";
    $result = $conn->query($sql);
    return $result;
}

// Function to get all book data in manage-book
function getAllBooks($conn)
{
    $sql = "SELECT
                books.id,
                books.title,
                books.isbn,
                books.author,
                categories.category_name,
                books.publisher,
                books.quantity,
                books.shelf_location,
                books.publication_year,
                books.created_at,
                books.status
            FROM books
            INNER JOIN categories
            ON books.category_id = categories.id
            ORDER BY books.id DESC";

    $result = $conn->query($sql);

    return $result;
}

//Function Edit Book Records
function getBookById($conn, $id)
{
    $sql = "SELECT * FROM books WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "i",
        $id
    );
    $stmt->execute();
    $result =  $stmt->get_result();
    return $result;

}

function updateBook($conn, $param)
{

    extract($param);
    $datetime = date("Y-m-d H:i:s");
    $sql = "UPDATE books
            SET
                title=?,
                isbn=?,
                author=?,
                category_id=?,
                publisher=?,
                quantity=?,
                shelf_location=?,
                publication_year=?,
                updated_at=?
            WHERE id=?";

    $stmt = $conn->prepare($sql); //Here is the SQL query. Don't run it yet. First, prepare it.

    $stmt->bind_param(  //Put the value into the placeholder (?).
        "sssisisisi",    //This tells MySQL the data type.
        $title,
        $isbn,
        $author,
        $category_id,
        $publisher,
        $quantity,
        $shelf_location,
        $publication_year,
        $datetime,
        $id
    );
    return $stmt->execute(); //sends the query to MySQL.
}

//Function to Delete Book

function deleteBook($conn, $id)
{
    $sql = "DELETE FROM books WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "i",
        $id
    );
    return $stmt->execute();
}


// Function to change status
function changeBookStatus($conn,$id,$status)
{
    $sql = "UPDATE books SET status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii",$status,$id);
    return $stmt->execute();
}


// To check duplicate ISBN numbers
function isbnExists($conn, $isbn)
{
    $sql = "SELECT id FROM books WHERE isbn=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "s",
        $isbn
    );
    $stmt->execute();
    $result = $stmt->get_result();   //MySQL returns the result.
    return $result->num_rows > 0;   //This line checks how many rows were returned.
}

function isbnExistsForUpdate($conn, $isbn, $id)
{
    $sql = "SELECT id
            FROM books
            WHERE isbn = ?
            AND id != ?";  //Ignore current book.
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $isbn, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}
