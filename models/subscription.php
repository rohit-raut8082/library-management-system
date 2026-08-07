<?php

// Store Subscription Plan
function storeSubscriptionPlan($conn, $param)
{
    extract($param);

    $created_at = date("Y-m-d H:i:s");

    $sql = "INSERT INTO subscription_plans
            (plan_name, duration_months, max_books, price, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "siidis",
        $plan_name,
        $duration_months,
        $max_books,
        $price,
        $status,
        $created_at
    );

    return $stmt->execute();
}

// Get All Subscription Plans

function getAllSubscriptionPlans($conn)
{
    $sql = "SELECT *
            FROM subscription_plans
            ORDER BY id DESC";

    return $conn->query($sql);
}

// Edit Plan Records

function getSubscriptionPlanById($conn, $id){
    $sql = "SELECT * FROM subscription_plans WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i",$id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();

}

function updateSubscriptionPlan($conn, $param)
{
    extract($param);

    $updated_at = date("Y-m-d H:i:s");

    $sql = "UPDATE subscription_plans
            SET
                plan_name=?,
                duration_months=?,
                max_books=?,
                price=?,
                status=?,
                updated_at=?
            WHERE id=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "siidisi",
        $plan_name,
        $duration_months,
        $max_books,
        $price,
        $status,
        $updated_at,
        $id
    );

    return $stmt->execute();
}


// Delete Subscription Record

function deleteSubscriptionPlan($conn, $id){
    $sql = "DELETE FROM subscription_plans WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "i",
        $id);
    return $stmt->execute();
}

//Get Active Subscription Plans

function getActiveSubscriptionPlans($conn){
    $sql = "SELECT id, plan_name, duration_months, price
            FROM subscription_plans
            WHERE status = 1
            ORDER BY plan_name ASC";

    return $conn->query($sql);
}


//Check Active Subscription
function studentHasActiveSubscription($conn,$student_id)
{
    $today = date("Y-m-d");

    $sql = "SELECT id
            FROM subscription_purchases
            WHERE student_id=?
            AND expiry_date>=?
            AND status=1";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "is",
        $student_id,
        $today
    );

    $stmt->execute();

    return $stmt->get_result()->num_rows > 0;
}



// Store Purchase
function storeSubscriptionPurchase($conn,$param)
{
    extract($param);

    $plan = getSubscriptionPlanById($conn,$plan_id);

    $start_date = date("Y-m-d");

    $expiry_date = date(
        "Y-m-d",
        strtotime("+".$plan['duration_months']." months")
    );

    $amount = $plan['price'];

    $created_at = date("Y-m-d H:i:s");

    $status = 1;

    $sql = "INSERT INTO subscription_purchases
            (
                student_id,
                plan_id,
                start_date,
                expiry_date,
                amount,
                payment_status,
                status,
                created_at
            )
            VALUES(?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "iissdiis",
        $student_id,
        $plan_id,
        $start_date,
        $expiry_date,
        $amount,
        $payment_status,
        $status,
        $created_at
    );

    return $stmt->execute();
}

// Get all subscription purchases
function getAllSubscriptionPurchases($conn)
{
    $sql = "SELECT

                subscription_purchases.id,

                students.first_name,

                students.last_name,

                subscription_plans.plan_name,

                subscription_purchases.start_date,

                subscription_purchases.expiry_date,

                subscription_purchases.amount,

                subscription_purchases.payment_status,

                subscription_purchases.status

            FROM subscription_purchases

            INNER JOIN students
                ON students.id = subscription_purchases.student_id

            INNER JOIN subscription_plans
                ON subscription_plans.id = subscription_purchases.plan_id

            ORDER BY subscription_purchases.id DESC";

    return $conn->query($sql);
}

