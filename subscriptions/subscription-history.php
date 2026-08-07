<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/student.php");
include_once(DIR_URL . "models/subscription.php");
include_once(DIR_URL . "models/loan.php");

if (isset($_POST['purchase'])) {
    $errors = [];

    $student_id = $_POST['student_id'] ?? '';
    $plan_id = $_POST['plan_id'] ?? '';
    $payment_status = $_POST['payment_status'] ?? 1;

    if (empty($student_id)) {
        $errors[] = "Please select a student.";
    }

    if (empty($plan_id)) {
        $errors[] = "Please select a subscription plan.";
    }

    if (empty($errors) && studentHasActiveSubscription($conn, $student_id)) {
        $errors[] = "Student already has an active subscription.";
    }

    if (empty($errors)) {
        if (storeSubscriptionPurchase($conn, $_POST)) {
            $_SESSION['success'] = "Subscription purchased successfully.";
            header("Location: subscription-history.php");
            exit;
        }
        $_SESSION['error'] = "Something went wrong.";
    } else {
        $_SESSION['errors'] = $errors;
    }
}

$purchases = getAllSubscriptionPurchases($conn);
$allPlans = getAllSubscriptionPlans($conn);
$students = getStudents($conn);
$plans = getActiveSubscriptionPlans($conn);

include_once(DIR_URL . "include/header.php");
include_once(DIR_URL . "include/topbar.php");
include_once(DIR_URL . "include/sidebar.php");
?>

<main class="mt-5 pt-4">
    <div class="container-fluid px-3 px-lg-4">
        <?php include_once(DIR_URL . "include/alerts.php"); ?>

        <div class="page-header">
            <div>
                <h1 class="page-title">Subscription History</h1>
                <p class="page-description">Manage membership purchases, payments and expiry status.</p>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#purchaseModal">
                <i class="fa-solid fa-plus me-2"></i>Purchase Subscription
            </button>
        </div>

        <div class="content-card table-card">
            <div class="content-card-header">
                <h5>Purchase Records</h5>
                <p>Search and filter membership transactions.</p>
            </div>
            <div class="content-card-body">
                <div class="filter-bar mb-3">
                    <div class="row g-2">
                        <div class="col-12 col-lg-5">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-secondary"></i></span>
                                <input id="subscriptionSearch" type="search" class="form-control" data-table-search="subscriptionsTable" placeholder="Search student or plan...">
                            </div>
                        </div>
                        <div class="col-12 col-sm-4 col-lg-2">
                            <select class="form-select" data-table-column="subscriptionsTable" data-column-index="2">
                                <option value="">All Plans</option>
                                <?php while ($plan = $allPlans->fetch_assoc()) { ?>
                                    <option value="<?php echo htmlspecialchars($plan['plan_name']); ?>"><?php echo htmlspecialchars($plan['plan_name']); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-lg-2">
                            <select class="form-select" data-table-column="subscriptionsTable" data-column-index="6">
                                <option value="">All Payments</option>
                                <option value="Paid">Paid</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-lg-2">
                            <select class="form-select" data-table-column="subscriptionsTable" data-column-index="7">
                                <option value="">All Status</option>
                                <option value="Active">Active</option>
                                <option value="Expired">Expired</option>
                            </select>
                        </div>
                        <div class="col-12 col-lg-1">
                            <button type="button" class="btn btn-light border w-100" onclick="document.getElementById('subscriptionSearch').value=''; document.getElementById('subscriptionSearch').dispatchEvent(new Event('input')); document.querySelectorAll('[data-table-column=&quot;subscriptionsTable&quot;]').forEach(function(s){s.value='';s.dispatchEvent(new Event('change'));});" title="Reset filters"><i class="fa-solid fa-rotate-left"></i></button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="subscriptionsTable" class="table table-hover align-middle data-table w-100">
                        <thead>
                            <tr>
                                <th>Sr</th>
                                <th>Student</th>
                                <th>Plan</th>
                                <th>Purchase Date</th>
                                <th>Expiry Date</th>
                                <th>Amount</th>
                                <th>Payment</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $sr = 1;
                        if ($purchases && $purchases->num_rows > 0) {
                            while ($row = $purchases->fetch_assoc()) {
                                $expired = strtotime($row['expiry_date']) < strtotime(date('Y-m-d'));
                        ?>
                            <tr>
                                <td><?php echo $sr++; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['plan_name']); ?></td>
                                <td><?php echo date('d-M-Y', strtotime($row['start_date'])); ?></td>
                                <td><?php echo date('d-M-Y', strtotime($row['expiry_date'])); ?></td>
                                <td><strong>₹<?php echo number_format($row['amount'], 2); ?></strong></td>
                                <td><span class="badge text-bg-<?php echo $row['payment_status'] == 1 ? 'success' : 'warning'; ?>"><?php echo $row['payment_status'] == 1 ? 'Paid' : 'Pending'; ?></span></td>
                                <td><span class="badge text-bg-<?php echo $expired ? 'danger' : 'success'; ?>"><?php echo $expired ? 'Expired' : 'Active'; ?></span></td>
                            </tr>
                        <?php
                            }
                        }
                        ?>
                        </tbody>
                    </table>
                    <?php if (!$purchases || $purchases->num_rows === 0) { ?>
                        <div class="empty-state"><i class="fa-solid fa-credit-card"></i>No subscription purchases found.</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="purchaseModal" tabindex="-1" aria-labelledby="purchaseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="purchaseModalLabel">Purchase Subscription</h5>
                    <small class="text-muted">Create a new membership for a student.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL ?>subscriptions/subscription-history.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">Select Student</option>
                            <?php while ($row = $students->fetch_assoc()) { ?>
                                <option value="<?php echo (int)$row['id']; ?>">
                                    <?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subscription Plan</label>
                        <select name="plan_id" class="form-select" required>
                            <option value="">Select Subscription Plan</option>
                            <?php while ($row = $plans->fetch_assoc()) { ?>
                                <option value="<?php echo (int)$row['id']; ?>">
                                    <?php echo htmlspecialchars($row['plan_name']); ?> · ₹<?php echo number_format($row['price'], 2); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" class="form-select">
                            <option value="1">Paid</option>
                            <option value="0">Pending</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button name="purchase" type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-check me-1"></i>Purchase Plan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include_once(DIR_URL . "include/footer.php"); ?>
