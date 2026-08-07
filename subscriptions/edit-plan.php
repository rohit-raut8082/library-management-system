<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/subscription.php");


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    $_SESSION['error'] = "Invalid record ID.";
    header("Location:" . BASE_URL . "subscriptions/add-plan.php");
    exit();
}

if ($id > 0) {
    $plan = getSubscriptionPlanById($conn, $id);
    if ($plan->num_rows > 0) {
        $plan = mysqli_fetch_assoc($plan);
    }
} else {
    header("LOCATION:" . BASE_URL . "subscriptions/add-plan.php");
    exit;
}

if (isset($_POST['update'])) {
    $errors = [];
    //     echo "<pre>";
    // print_r($id);
    // exit();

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
        if (updateSubscriptionPlan($conn, $_POST)) {
            $_SESSION['success'] = "Subscription Updated Successfully.";

            header("Location: " . BASE_URL . "subscriptions/add-plan.php");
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
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <h3 class="fw-bold text-uppercase">Edit Plans</h3>
                <?php include_once(DIR_URL . "include/alerts.php"); ?>
            </div>
            <div class="col-md-12 mt-2  ">
                <div class="card">
                    <div class="card-header">
                        Edit Subscription Plan
                    </div>
                    <div class="card-body ">
                        <form action="" method="POST">

                            <!--When clicking Update id = 5 is sent again. Otherwise PHP won't know which row to update. -->
                            <input
                                type="hidden"
                                name="id"
                                value="<?php echo e($plan['id']); ?>">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Plan Name <span class="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        name="plan_name"
                                        class="form-control"
                                        placeholder="Enter Plan Name"
                                        value="<?php echo e($plan['plan_name']); ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Duration (Months) <span class="text-danger">*</span></label>
                                    <input
                                        type="number"
                                        name="duration_months"
                                        class="form-control"
                                        placeholder="Enter Duration"
                                        value="<?php echo e($plan['duration_months']); ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Maximum Books <span class="text-danger">*</span></label>
                                    <input
                                        type="number"
                                        name="max_books"
                                        class="form-control"
                                        placeholder="Maximum Books Allowed"
                                        value="<?php echo e($plan['max_books']); ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Price <span class="text-danger">*</span></label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        name="price"
                                        class="form-control"
                                        placeholder="Membership Price"
                                        value="<?php echo e($plan['price']); ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Status</label>

                                    <select name="status" class="form-select">

                                        <option value="1"
                                            <?php echo ($plan['status'] == 1) ? "selected" : "" ?>>
                                            Active
                                        </option>

                                        <option value="0"
                                            <?php echo ($plan['status'] == 0) ? "selected" : "" ?>>
                                            Inactive
                                        </option>
                                    </select>

                                </div>

                            </div>

                            <div class="text-end">
                                <button type="reset" class="btn btn-secondary">
                                    Reset
                                </button>
                                <button name="update" type="submit" class="btn btn-primary">
                                    Update Plan
                                </button>
                            </div>
                        </form>
                    </div>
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