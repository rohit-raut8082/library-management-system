<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/loan.php");

if (isset($_POST['issue'])) {
    $errors = [];

    $student_id = trim($_POST['student_id']);
    $book_id = trim($_POST['book_id']);
    $issue_date = trim($_POST['issue_date']);
    $due_date = trim($_POST['due_date']);

    if (empty($student_id)) {
        $errors[] = "Please select a student.";
    }
    if (empty($book_id)) {
        $errors[] = "Please select a book.";
    }
    if (loanAlreadyExists($conn, $student_id, $book_id)) {

        $errors[] = "This student has already borrowed this book.";
    }
    if (empty($issue_date)) {
        $errors[] = "Issue date is required.";
    }
    if (empty($due_date)) {
        $errors[] = "Due date is required.";
    } elseif ($due_date <= $issue_date) {
        $errors[] = "Due date must be after issue date.";
    }

    if (empty($errors)) {
        $loan = storeLoan($conn, $_POST);

        if ($loan) {
            decreaseBookQuantity($conn, $book_id);

            $_SESSION['success'] = "Book Issued Successfully.";

            header("Location: " . BASE_URL . "loans/manage-loan.php");

            exit();
        } else {
            $_SESSION['error'] = $conn->error;
        
        }
    } else{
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
                <?php include_once(DIR_URL . "include/alerts.php"); ?>

                <h3 class="fw-bold text-uppercase">Issue Book</h3>
            </div>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        Fill the Form
                    </div>
                    <div class="card-body">
                        <form action="<?php echo BASE_URL ?>loans/add-loan.php" method="POST">

                            <div class="row">

                                <!-- Loan ID -->
                                <!-- <div class="col-md-6 mb-3">
                                    <label class="form-label">Loan ID</label>
                                    <input type="text" class="form-control" name="loan_id" value="LN0001" readonly>
                                </div> -->

                                <!-- Student -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Student</label>
                                    <?php
                                    $students = getStudents($conn);
                                
                                    ?>

                                    <select class="form-select" name="student_id" required>
                                        <option value="">Select Student</option>
                                        <?php while ($row = $students->fetch_assoc()) { ?>
                                            <option value="<?php echo e($row['id']); ?>"><?php echo e($row['student_id']); ?> - <?php echo e($row['first_name']); ?> <?php echo e($row['last_name']); ?></option>
                                        <?php } ?>
                                    </select>

                                </div>

                                <!-- Book -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Book</label>
                                    <?php
                                    $books = getAvailableBooks($conn);
                                    ?>
                                    <select class="form-select" name="book_id" required>
                                        <option value="">Select Book</option>
                                        <?php while ($row = $books->fetch_assoc()) { ?>
                                            <option value="<?php echo e($row['id']); ?>"><?php echo e($row['title']); ?></option>
                                        <?php } ?>
                                    </select>

                                </div>

                                <!-- Issue Date -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Issue Date</label>

                                    <input type="date" class="form-control" name="issue_date" value="<?php echo date('Y-m-d'); ?>" required>

                                </div>

                                <!-- Due Date -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Due Date</label>

                                    <input type="date" class="form-control" name="due_date" required>

                                </div>

                                <!-- Remarks -->
                                <!-- <div class="col-12 mb-3">

                                    <label class="form-label">Remarks</label>

                                    <textarea class="form-control" name="remarks" rows="4"
                                        placeholder="Optional remarks"></textarea>

                                </div> -->

                            </div>

                            <div class="text-end">

                                <button type="reset" class="btn btn-secondary">
                                    Reset
                                </button>

                                <button name="issue" type="submit" class="btn btn-primary">
                                    Issue Book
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