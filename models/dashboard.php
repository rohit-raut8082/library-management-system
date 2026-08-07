<?php


// DASHBOARD STATISTICS


// Total Books
function getTotalBooks($conn)
{
    $sql = "SELECT COUNT(*) AS total FROM books";

    $result = $conn->query($sql);

    return $result->fetch_assoc()['total'];
}


// Total Students
function getTotalStudents($conn)
{
    $sql = "SELECT COUNT(*) AS total FROM students";

    $result = $conn->query($sql);

    return $result->fetch_assoc()['total'];
}


// Currently Issued Books
function getTotalIssuedBooks($conn)
{
    $sql = "SELECT COUNT(*) AS total
            FROM loans
            WHERE loan_status = 1";

    $result = $conn->query($sql);

    return $result->fetch_assoc()['total'];
}


// Overdue Books
function getTotalOverdueBooks($conn)
{
    $today = date("Y-m-d");

    $sql = "SELECT COUNT(*) AS total
            FROM loans
            WHERE loan_status = 1
            AND due_date < ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $today);

    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_assoc()['total'];
}


// Active subscriptions
function getTotalActiveSubscriptions($conn)
{
    $today = date("Y-m-d");

    $sql = "SELECT COUNT(*) AS total
            FROM subscription_purchases
            WHERE expiry_date >= ?
            AND status = 1";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $today);

    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_assoc()['total'];
}


// Total Revenue
function getTotalRevenue($conn)
{
    $sql = "SELECT COALESCE(SUM(amount), 0) AS revenue
            FROM subscription_purchases
            WHERE payment_status = 1";

    $result = $conn->query($sql);

    return $result->fetch_assoc()['revenue'];
}



// RECENT STUDENTS


function getRecentStudents($conn)
{
    $sql = "SELECT
                id,
                first_name,
                last_name,
                created_at,
                status
            FROM students
            ORDER BY id DESC
            LIMIT 5";

    return $conn->query($sql);
}



// RECENT LOANS


function getRecentLoans($conn)
{
    $sql = "SELECT
                loans.id,
                books.title,
                students.first_name,
                students.last_name,
                loans.issue_date,
                loans.due_date,
                loans.loan_status
            FROM loans

            INNER JOIN books
                ON loans.book_id = books.id

            INNER JOIN students
                ON loans.student_id = students.id

            ORDER BY loans.id DESC

            LIMIT 5";

    return $conn->query($sql);
}



// RECENT SUBSCRIPTIONS


function getRecentSubscriptions($conn)
{
    $sql = "SELECT
                subscription_purchases.id,
                students.first_name,
                students.last_name,
                subscription_plans.plan_name,
                subscription_purchases.amount,
                subscription_purchases.start_date,
                subscription_purchases.expiry_date,
                subscription_purchases.payment_status
            FROM subscription_purchases

            INNER JOIN students
                ON subscription_purchases.student_id = students.id

            INNER JOIN subscription_plans
                ON subscription_purchases.plan_id = subscription_plans.id

            ORDER BY subscription_purchases.id DESC

            LIMIT 5";

    return $conn->query($sql);
}
