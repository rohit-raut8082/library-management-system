<?php
// Funnction to store book
function storeStudent($conn, $param)
{

    extract($param);
    $datetime = date("Y-m-d H:i:s");
    $sql = "INSERT INTO students
            (first_name,last_name,student_id,email,phone,gender,address,created_at) VALUES (?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql); //Here is the SQL query. Don't run it yet. First, prepare it.

    $stmt->bind_param(  //Put the value into the placeholder (?).
        "ssssisss",    //This tells MySQL the data type.
        $first_name,
        $last_name,
        $student_id,
        $email,
        $phone,
        $gender,
        $address,
        $datetime
    );
    return $stmt->execute(); //sends the query to MySQL.
}

// Function to get all students data in manage-student
function getAllStudents($conn)
{
    $sql = "SELECT *
            FROM students";
    $result = $conn->query($sql);
    return $result;
}

//Function Edit Student Records
function getStudentById($conn, $id)
{
    $sql = "SELECT * FROM students WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "i",
        $id
    );
    $stmt->execute();
    $result =  $stmt->get_result();
    return $result;

}

function updateStudent($conn, $param)
{

    extract($param);
    $datetime = date("Y-m-d H:i:s");
    $sql = "UPDATE students
            SET
                first_name=?,
                last_name=?,
                student_id=?,
                email=?,
                phone=?,
                gender=?,
                address=?,
                updated_at=?
            WHERE id=?";

    $stmt = $conn->prepare($sql); //Here is the SQL query. Don't run it yet. First, prepare it.

    $stmt->bind_param(  //Put the value into the placeholder (?).
        "ssssisssi",    //This tells MySQL the data type.
        $first_name,
        $last_name,
        $student_id,
        $email,
        $phone,
        $gender,
        $address,
        $datetime,
        $id
    );
    return $stmt->execute(); //sends the query to MySQL.
}

//Function to Delete Book

function deleteStudent($conn, $id)
{
    $sql = "DELETE FROM students WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "i",
        $id
    );
    return $stmt->execute();
}


// Function to change status
function changeStudentStatus($conn, $id, $status)
{
    $sql = "UPDATE students SET status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii",$status,$id);
    return $stmt->execute();
}


// To check duplicate Student ID numbers
function studentIdExists($conn, $student_id)
{
    $sql = "SELECT id FROM students WHERE student_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "s",
        $student_id
    );
    $stmt->execute();
    $result = $stmt->get_result();   //MySQL returns the result.
    return $result->num_rows > 0;   //This line checks how many rows were returned.
}

// To check duplicate Email
function emailExists($conn, $email)
{
    $sql = "SELECT id FROM students WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "s",
        $email
    );
    $stmt->execute();
    $result = $stmt->get_result();   //MySQL returns the result.
    return $result->num_rows > 0;   //This line checks how many rows were returned.
}

function studentIdExistsForUpdate($conn, $student_id, $id)
{
    $sql = "SELECT id
            FROM students
            WHERE student_id = ?
            AND id != ?";  //Ignore current student.
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $student_id, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}

function emailExistsForUpdate($conn, $email, $id)
{
    $sql = "SELECT id
            FROM students
            WHERE email = ?
            AND id != ?";  //Ignore current student.
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}
