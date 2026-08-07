<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/subscription.php");


if (isset($_POST['save'])) {
    $errors = [];

    $plan_name = trim($_POST['plan_name']);
    $duration_months = trim($_POST['duration_months']);
    $max_books = trim($_POST['max_books']);
    $price = trim($_POST['price']);
    $status = $_POST['status'];

    $errors = [];

    if (empty($plan_name)) {
        $errors[] = "Plan name is required.";
    }

    if (empty($duration_months)) {
        $errors[] = "Duration is required.";
    } elseif ($duration_months <= 0) {
        $errors[] = "Duration must be greater than zero.";
    }

    if (empty($max_books)) {
        $errors[] = "Maximum books is required.";
    } elseif ($max_books <= 0) {
        $errors[] = "Maximum books must be greater than zero.";
    }

    if (empty($price)) {
        $errors[] = "Price is required.";
    } elseif ($price <= 0) {
        $errors[] = "Price must be greater than zero.";
    }

    if (empty($errors)) {
        if (storeSubscriptionPlan($conn, $_POST)) {
            $_SESSION['success'] = "Subscription Plan Added Successfully.";

            header("Location: add-plan.php");

            exit;
        }

        $_SESSION['error'] = "Something went wrong.";
    } else {
        $_SESSION['errors'] = $errors;
    }
}





include_once(DIR_URL . "include/header.php");
include_once(DIR_URL . "include/topbar.php");
include_once(DIR_URL . "include/sidebar.php");
?>
<main class="mt-5 pt-4">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row">
            <div class="col-md-12">
                <div class="page-header">
                    <div>
                        <h1 class="page-title">Subscription Plans</h1>
                        <p class="page-description">Create and manage membership plans offered by the library.</p>
                    </div>
                </div>
                <?php include_once(DIR_URL . "include/alerts.php"); ?>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card content-card">
                    <div class="content-card-header">
                        <h5>Add New Subscription Plan</h5>
                        <p>Create a plan with duration, borrowing limit and price.</p>
                    </div>
                    <div class="card-body content-card-body">
                        <form action="<?php echo BASE_URL ?>subscriptions/add-plan.php" method="POST">
                            <div class="row">

                                <div class="mb-3">
                                    <label>Plan Name <span class="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        name="plan_name"
                                        class="form-control"
                                        placeholder="Enter Plan Name">
                                </div>

                                <div class="mb-3">
                                    <label>Duration (Months) <span class="text-danger">*</span></label>
                                    <input
                                        type="number"
                                        name="duration_months"
                                        class="form-control"
                                        placeholder="Enter Duration">
                                </div>

                                <div class="mb-3">
                                    <label>Maximum Books <span class="text-danger">*</span></label>
                                    <input
                                        type="number"
                                        name="max_books"
                                        class="form-control"
                                        placeholder="Maximum Books Allowed">
                                </div>

                                <div class="mb-3">
                                    <label>Price <span class="text-danger">*</span></label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        name="price"
                                        class="form-control"
                                        placeholder="Membership Price">
                                </div>

                                <div class="mb-3">
                                    <label>Status</label>

                                    <select
                                        name="status"
                                        class="form-select">

                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>

                                    </select>

                                </div>

                            </div>

                            <div class="text-end">
                                <button type="reset" class="btn btn-secondary">
                                    Reset
                                </button>
                                <button name="save" type="submit" class="btn btn-primary">
                                    Save Plan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8 mt-3">
                <div class="card content-card">
                    <div class="content-card-header">
                        <h5>All Plans</h5>
                        <p>Review and manage your available membership plans.</p>
                    </div>
                    <!-- <div class="card-body ">
                        <form>
                            <div class="row mb-4">
                                <div class="col-md-5">
                                    <select class="form-select" name="plan-name">
                                        <option value="">Search by Plan</option>
                                        <option>Basic</option>
                                        <option>Standard</option>
                                        <option>Premium</option>
                                        <option>Annual</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select">
                                        <option>All Status</option>
                                        <option>Active</option>
                                        <option>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-3 d-grid">
                                    <button class="btn btn-primary">
                                        <i class="bi bi-search"></i>
                                        Search
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div> -->
                    <?php
                    $plans = getAllSubscriptionPlans($conn);
                    ?>

                    <!-- Table -->
                    <div class="card-body-table p-2 mt-2">
                        <div class="table-responsive">
                            <table id="subscriptionPlansTable" class="table table-hover align-middle data-table w-100">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Sr</th>
                                        <th>Plan Name</th>
                                        <th>Duration</th>
                                        <th>Max Books</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th width="170">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $sr = 1;
                                    while ($row = $plans->fetch_assoc()) {


                                    ?>
                                        <tr>
                                            <td><?php echo $sr++; ?></td>
                                            <td><?php echo e($row['plan_name']); ?></td>
                                            <td><?php echo e($row['duration_months']); ?></td>
                                            <td><?php echo e($row['max_books']); ?></td>
                                            <td><?php echo e($row['price']); ?></td>
                                            <td>
                                                <?php

                                                if ($row['status'] == 1) {
                                                    echo "<span class='badge bg-success'>Active</span>";
                                                } else {
                                                    echo "<span class='badge bg-danger'>Inactive</span>";
                                                }

                                                ?>
                                            </td>
                                            <td>
                                                <a
                                                        href="<?php echo BASE_URL ?>subscriptions/edit-plan.php?id=<?php echo $row['id']; ?>"
                                                        data-confirm="Are you sure you want to edit this record?"
                                                        class="btn btn-outline-secondary btn-sm mt-1" title="Edit">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <a
                                                        href="<?php echo BASE_URL ?>subscriptions/delete-plan.php?id=<?php echo $row['id']; ?>"
                                                        data-confirm="Are you sure you want to delete this plan?"
                                                        class="btn btn-outline-danger btn-sm mt-1" title="Delete">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                            </td>
                                        </tr>

                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pagination -->

                    <!-- <nav>
                        <ul class="pagination justify-content-end p-2">
                            <li class="page-item disabled">
                                <a class="page-link">Previous</a>
                            </li>
                            <li class="page-item active">
                                <a class="page-link">1</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link">2</a>
                            </li>
                            <li class="page-item">
                                <a class="page-link">Next</a>
                            </li>
                        </ul>
                    </nav> -->

                </div>
            </div>



        </div>
    </div>
</main>

</div>
</div>
</main>
<?php
include_once(DIR_URL . "include/footer.php")
?>