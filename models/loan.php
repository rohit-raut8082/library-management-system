<?php

// Get Active Students
function getStudents($conn)
{
    $sql = "SELECT id, student_id, first_name, last_name
            FROM students
            WHERE status = 1
            ORDER BY student_id";

    return $conn->query($sql);
}

// Get Available Books
function getAvailableBooks($conn)
{
    $sql = "SELECT id, title
            FROM books
            WHERE status = 1
            AND quantity > 0
            ORDER BY title";

    return $conn->query($sql);
}


function storeLoan($conn, $param)
{
    extract($param);

    $datetime = date("Y-m-d H:i:s");

    $sql = "INSERT INTO loans
            (student_id, book_id, issue_date, due_date, created_at)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "iisss",
        $student_id,
        $book_id,
        $issue_date,
        $due_date,
        $datetime
    );

    return $stmt->execute();
}


//Reduce Book Quantity
function decreaseBookQuantity($conn, $book_id)
{
    $sql = "UPDATE books
            SET quantity = quantity - 1
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $book_id);

    return $stmt->execute();
}

//Prevent Duplicate Active Loans
function loanAlreadyExists($conn, $student_id, $book_id)
{
    $sql = "SELECT id
            FROM loans
            WHERE student_id = ?
            AND book_id = ?
            AND loan_status = 1";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ii",
        $student_id,
        $book_id
    );

    $stmt->execute();

    $result = $stmt->get_result();

    return $result->num_rows > 0;
}

function getAllLoans($conn)
{
    $sql = "SELECT
                loans.id,
                students.first_name,
                students.last_name,
                students.student_id,
                books.title,
                books.isbn,
                loans.issue_date,
                loans.due_date,
                loans.return_date,
                loans.loan_status
            FROM loans
            INNER JOIN students
                ON students.id = loans.student_id
            INNER JOIN books
                ON books.id = loans.book_id
            ORDER BY loans.id DESC";

    return $conn->query($sql);
}

// Return Book

function getLoanById($conn, $loan_id)
{
    $sql = "SELECT *
            FROM loans
            WHERE id=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i",$loan_id);

    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}


function updateLoanStatus($conn, $loan_id)
{
    $return_date = date("Y-m-d");

    $updated_at = date("Y-m-d H:i:s");

    $sql = "UPDATE loans
            SET
                loan_status = 2,
                return_date = ?,
                updated_at = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssi",
        $return_date,
        $updated_at,
        $loan_id
    );

    return $stmt->execute();
}

function increaseBookQuantity($conn, $book_id)
{
    $sql = "UPDATE books
            SET quantity = quantity + 1
            WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $book_id);

    return $stmt->execute();
}


// Delete Loan Record
function deleteLoan($conn, $id)
{
    $sql = "DELETE FROM loans WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "i",
        $id
    );
    return $stmt->execute();
}