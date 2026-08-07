<?php

include_once("config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();

include_once("config/database.php");
include_once(DIR_URL . "models/dashboard.php");

// Dashboard Statistics
$totalBooks = getTotalBooks($conn);
$totalStudents = getTotalStudents($conn);
$totalIssuedBooks = getTotalIssuedBooks($conn);
$totalOverdueBooks = getTotalOverdueBooks($conn);
$totalActiveSubscriptions = getTotalActiveSubscriptions($conn);
$totalRevenue = getTotalRevenue($conn);

// Dashboard Tables
$recentStudents = getRecentStudents($conn);
$recentLoans = getRecentLoans($conn);
$recentSubscriptions = getRecentSubscriptions($conn);

include_once(DIR_URL . "include/header.php");
include_once(DIR_URL . "include/topbar.php");
include_once(DIR_URL . "include/sidebar.php");

?>

<!--Dashboard Start-->
<main class="mt-5 pt-3">
    <div class="container-fluid px-3 px-lg-4">
        <!--Cards-->
        <div class="row g-3">
            <div class="col-md-12 mb-3 pt-2">

                <h3 class="fw-bold">
                    Dashboard
                </h3>

                <p class="text-muted mb-0">
                    Welcome back! Here's what's happening in your library today.
                </p>

            </div>

            <!-- Total Books -->
            <div class="col-md-6 col-xl-3">
                <div class="card dashboard-card h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-1">Total Books</p>

                                <h2 class="fw-bold mb-0">
                                    <?= $totalBooks; ?>
                                </h2>
                            </div>

                            <div class="stat-icon primary">
                                <i class="fa-solid fa-book"></i>
                            </div>

                        </div>

                        <a href="<?= BASE_URL ?>books/manage-book.php"
                            class="small text-decoration-none">

                            View Books →

                        </a>

                    </div>
                </div>
            </div>


            <!-- Total Students -->
            <div class="col-md-6 col-xl-3">
                <div class="card dashboard-card h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-1">Total Students</p>

                                <h2 class="fw-bold mb-0">
                                    <?= $totalStudents; ?>
                                </h2>
                            </div>

                            <div class="stat-icon success">
                                <i class="fa-solid fa-users"></i>
                            </div>

                        </div>

                        <a href="<?= BASE_URL ?>students/manage-student.php"
                            class="small text-decoration-none">

                            View Students →

                        </a>

                    </div>
                </div>
            </div>


            <!-- Issued Books -->
            <div class="col-md-6 col-xl-3">
                <div class="card dashboard-card h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-1">Books Issued</p>

                                <h2 class="fw-bold mb-0">
                                    <?= $totalIssuedBooks; ?>
                                </h2>
                            </div>

                            <div class="stat-icon warning">
                                <i class="fa-solid fa-book-open"></i>
                            </div>

                        </div>

                        <a href="<?= BASE_URL ?>loans/manage-loan.php"
                            class="small text-decoration-none">

                            View Loans →

                        </a>

                    </div>
                </div>
            </div>


            <!-- Overdue -->
            <div class="col-md-6 col-xl-3">
                <div class="card dashboard-card h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-1">Overdue Books</p>

                                <h2 class="fw-bold mb-0 text-danger">
                                    <?= $totalOverdueBooks; ?>
                                </h2>
                            </div>

                            <div class="stat-icon danger">
                                <i class="fa-solid fa-clock"></i>
                            </div>

                        </div>

                        <a href="<?= BASE_URL ?>loans/manage-loan.php"
                            class="small text-decoration-none">

                            View Overdue →

                        </a>

                    </div>
                </div>
            </div>


            <!-- Active Subscriptions -->
            <div class="col-md-6 col-xl-3">
                <div class="card dashboard-card h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-1">Active Subscriptions</p>

                                <h2 class="fw-bold mb-0">
                                    <?= $totalActiveSubscriptions; ?>
                                </h2>
                            </div>

                            <div class="stat-icon info">
                                <i class="fa-solid fa-id-card"></i>
                            </div>

                        </div>

                        <a href="<?= BASE_URL ?>subscriptions/subscription-history.php"
                            class="small text-decoration-none">

                            View Subscriptions →

                        </a>

                    </div>
                </div>
            </div>


            <!-- Revenue -->
            <div class="col-md-6 col-xl-3">
                <div class="card dashboard-card h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>
                                <p class="text-muted mb-1">Membership Revenue</p>

                                <h2 class="fw-bold mb-0">
                                    ₹<?= number_format($totalRevenue, 2); ?>
                                </h2>
                            </div>

                            <div class="stat-icon success">
                                <i class="fa-solid fa-indian-rupee-sign"></i>
                            </div>

                        </div>

                        <a href="<?= BASE_URL ?>subscriptions/subscription-history.php"
                            class="small text-decoration-none">

                            View Payments →

                        </a>

                    </div>
                </div>
            </div>

        </div>

        <!-- Recent Activity Tabs -->
        <div class="row mt-5">
            <div class="col-md-12">
                <!-- Tab Navigation -->
                <ul class="nav nav-tabs" id="recentTabs" role="tablist">
                    <!-- New Students -->
                    <li class="nav-item" role="presentation">
                        <button
                            class="nav-link active text-uppercase fw-medium"
                            id="new-students-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#new-students-pane"
                            type="button"
                            role="tab"
                            aria-controls="new-students-pane"
                            aria-selected="true">

                            New Students

                        </button>
                    </li>


                    <!-- Recent Loans -->
                    <li class="nav-item" role="presentation">
                        <button
                            class="nav-link text-uppercase fw-medium"
                            id="recent-loans-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#recent-loans-pane"
                            type="button"
                            role="tab"
                            aria-controls="recent-loans-pane"
                            aria-selected="false">

                            Recent Loans

                        </button>
                    </li>

                    <!-- Recent Subscriptions -->
                    <li class="nav-item" role="presentation">
                        <button
                            class="nav-link text-uppercase fw-medium"
                            id="recent-subscriptions-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#recent-subscriptions-pane"
                            type="button"
                            role="tab"
                            aria-controls="recent-subscriptions-pane"
                            aria-selected="false">

                            Recent Subscriptions

                        </button>
                    </li>
                </ul>


                <!-- Tab Content -->
                <div class="tab-content" id="recentTabsContent">
                    <!-- NEW STUDENTS -->

                    <div
                        class="tab-pane fade show active"
                        id="new-students-pane"
                        role="tabpanel"
                        aria-labelledby="new-students-tab"
                        tabindex="0">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mt-3">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Registered On</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = 1;
                                    if ($recentStudents && $recentStudents->num_rows > 0) {
                                        while ($student = $recentStudents->fetch_assoc()) {
                                    ?>
                                            <tr>
                                                <td>
                                                    <?= $sr++; ?>
                                                </td>

                                                <td>
                                                    <strong>
                                                        <?= htmlspecialchars(
                                                            $student['first_name']
                                                        ); ?>
                                                        <?= htmlspecialchars(
                                                            $student['last_name']
                                                        ); ?>
                                                    </strong>
                                                </td>
                                                <td>
                                                    <?= date(
                                                        "d-M-Y, h:i A",
                                                        strtotime(
                                                            $student['created_at']
                                                        )
                                                    ); ?>
                                                </td>

                                                <td>
                                                    <?php
                                                    if (
                                                        $student['status'] == 1
                                                    ) {
                                                    ?>
                                                        <span class="badge text-bg-success">
                                                            Active
                                                        </span>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <span class="badge text-bg-danger">
                                                            Inactive
                                                        </span>
                                                    <?php
                                                    }
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td
                                                colspan="4"
                                                class="text-center text-muted py-4">
                                                No students found.
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- RECENT LOANS -->

                    <div
                        class="tab-pane fade"
                        id="recent-loans-pane"
                        role="tabpanel"
                        aria-labelledby="recent-loans-tab"
                        tabindex="0">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mt-3">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Book Name</th>
                                        <th>Student Name</th>
                                        <th>Loan Date</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = 1;
                                    if (
                                        $recentLoans &&
                                        $recentLoans->num_rows > 0
                                    ) {
                                        while (
                                            $loan =
                                            $recentLoans->fetch_assoc()
                                        ) {
                                            $today = date("Y-m-d");

                                            // Returned
                                            if (
                                                $loan['loan_status'] == 0
                                            ) {

                                                $status = "Returned";
                                                $badge = "danger";
                                            }

                                            // Overdue
                                            elseif (
                                                $loan['due_date'] < $today
                                            ) {

                                                $status = "Overdue";
                                                $badge = "warning";
                                            }

                                            // Currently Issued
                                            else {

                                                $status = "Issued";
                                                $badge = "success";
                                            }

                                    ?>
                                            <tr>
                                                <td>
                                                    <?= $sr++; ?>
                                                </td>

                                                <!-- Book -->
                                                <td>
                                                    <strong>
                                                        <?= htmlspecialchars(
                                                            $loan['title']
                                                        ); ?>
                                                    </strong>
                                                </td>
                                                <!-- Student -->
                                                <td>
                                                    <?= htmlspecialchars(
                                                        $loan['first_name']
                                                    ); ?>
                                                    <?= htmlspecialchars(
                                                        $loan['last_name']
                                                    ); ?>
                                                </td>
                                                <!-- Loan Date -->
                                                <td>
                                                    <?= date(
                                                        "d-M-Y",
                                                        strtotime(
                                                            $loan['issue_date']
                                                        )
                                                    ); ?>
                                                </td>
                                                <!-- Due Date -->
                                                <td>

                                                    <?= date(
                                                        "d-M-Y",
                                                        strtotime(
                                                            $loan['due_date']
                                                        )
                                                    ); ?>
                                                </td>
                                                <!-- Status -->
                                                <td>
                                                    <span
                                                        class="badge text-bg-<?= $badge; ?>">
                                                        <?= $status; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td
                                                colspan="6"
                                                class="text-center text-muted py-4">
                                                No recent loans found.
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- RECENT SUBSCRIPTIONS -->

                    <div
                        class="tab-pane fade"
                        id="recent-subscriptions-pane"
                        role="tabpanel"
                        aria-labelledby="recent-subscriptions-tab"
                        tabindex="0">

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mt-3">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Plan</th>
                                        <th>Amount</th>
                                        <th>Start Date</th>
                                        <th>Expiry Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr = 1;
                                    if (
                                        $recentSubscriptions &&
                                        $recentSubscriptions->num_rows > 0
                                    ) {
                                        while (
                                            $subscription =
                                            $recentSubscriptions->fetch_assoc()
                                        ) {
                                            $today = date("Y-m-d");
                                            /*
                                     * Check Membership Status
                                     */
                                            if (
                                                $subscription['expiry_date']
                                                >= $today
                                            ) {
                                                $status = "Active";
                                                $badge = "success";
                                            } else {
                                                $status = "Expired";
                                                $badge = "danger";
                                            }
                                    ?>
                                            <tr>
                                                <!-- Serial Number -->
                                                <td>
                                                    <?= $sr++; ?>
                                                </td>
                                                <!-- Student -->
                                                <td>
                                                    <strong>
                                                        <?= htmlspecialchars(
                                                            $subscription['first_name']
                                                        ); ?>
                                                        <?= htmlspecialchars(
                                                            $subscription['last_name']
                                                        ); ?>
                                                    </strong>
                                                </td>
                                                <!-- Plan -->
                                                <td>
                                                    <?= htmlspecialchars(
                                                        $subscription['plan_name']
                                                    ); ?>
                                                </td>
                                                <!-- Amount -->
                                                <td>
                                                    <strong>
                                                        ₹<?= number_format(
                                                                $subscription['amount'],
                                                                2
                                                            ); ?>
                                                    </strong>
                                                </td>
                                                <!-- Start Date -->
                                                <td>
                                                    <?= date(
                                                        "d-M-Y",
                                                        strtotime(
                                                            $subscription['start_date']
                                                        )
                                                    ); ?>
                                                </td>
                                                <!-- Expiry Date -->
                                                <td>
                                                    <?= date(
                                                        "d-M-Y",
                                                        strtotime(
                                                            $subscription['expiry_date']
                                                        )
                                                    ); ?>
                                                </td>
                                                <!-- Status -->
                                                <td>
                                                    <span
                                                        class="badge text-bg-<?= $badge; ?>">
                                                        <?= $status; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td
                                                colspan="7"
                                                class="text-center text-muted py-4">
                                                No subscription records found.
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <?php include_once(DIR_URL . "include/footer.php") ?>