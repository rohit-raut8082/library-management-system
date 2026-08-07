<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/student.php");


if (isset($_POST['save'])) {
    $errors = [];


    // Get values
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $student_id = trim($_POST['student_id']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = trim($_POST['gender']);
    $address = trim($_POST['address']);

    // First Name
    if (empty($first_name)) {
        $errors[] = "First Name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $first_name)) {
        $errors[] = "First Name should contain only letters.";
    }
    // Last Name
    if (empty($last_name)) {
        $errors[] = "Last Name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $last_name)) {
        $errors[] = "Last Name should contain only letters.";
    }

    // Student ID
    if (empty($student_id)) {
        $errors[] = "Student ID is required.";
    } elseif (strlen($student_id) < 3) {
        $errors[] = "Student ID must be at least 3 characters.";
    }
    if(studentIdExists($conn, $student_id)){
        $errors[] = "Student ID already exists.";
    }

    // Email
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid Email Address.";
    }
    if(emailExists($conn, $email)){
        $errors[] = "Email already registered.";
    }

    // Phone
    if (empty($phone)) {
        $errors[] = "Phone Number is required.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = "Phone Number must contain exactly 10 digits.";
    }

    // Gender
    if (empty($gender)) {
        $errors[] = "Please select Gender.";
    }
    // Address
    if (empty($address)) {
        $errors[] = "Address is required.";
    }



    // If validation fails
    if (empty($errors)) {

        $res = storeStudent($conn, $_POST);

        if ($res) {
            $_SESSION['success'] = "Student added successfully.";
            header("Location: " . BASE_URL . "students/manage-student.php");
            exit();
        } else {
            $_SESSION['error'] = $conn->error;
        }
    } else {
        $_SESSION['errors'] = $errors;
    }
}

?>

<?php
include_once(DIR_URL . "include/header.php");
include_once(DIR_URL . "include/topbar.php");
include_once(DIR_URL . "include/sidebar.php");
?>
<!--Add Student Start-->
<main class="mt-5 pt-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <h3 class="fw-bold text-uppercase">Add New Student</h3>
            </div>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        Fill the Form
                    </div>
                    <div class="card-body">
                        <?php include_once(DIR_URL . "include/alerts.php") ?>
                        <form action="<?php echo BASE_URL ?>students/add-student.php" method="POST" enctype="multipart/form-data">

                            <div class="row">

                                <!-- Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control" name="first_name"
                                        placeholder="Enter Full Name" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="last_name"
                                        placeholder="Enter Full Name" required>
                                </div>

                                <!-- Student ID -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Student ID</label>
                                    <input type="text" class="form-control" name="student_id" placeholder="LMS001" required
                                        >
                                </div>

                                <!-- Email -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" class="form-control" name="email" placeholder="Enter Email"
                                        required>
                                </div>

                                <!-- Mobile -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mobile Number</label>
                                    <input type="tel" class="form-control" name="phone"
                                        placeholder="Enter Mobile Number" required>
                                </div>

                                <!-- Gender -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gender</label>

                                    <select class="form-select" name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option>Male</option>
                                        <option>Female</option>
                                        <option>Other</option>
                                    </select>
                                </div>

                                <!-- Course -->
                                <!-- <div class="col-md-6 mb-3">
                                        <label class="form-label">Course</label>

                                        <select class="form-select" name="course" required>
                                            <option value="">Select Course</option>
                                            <option>B.Tech</option>
                                            <option>BCA</option>
                                            <option>MCA</option>
                                            <option>M.Tech</option>
                                        </select>
                                    </div> -->

                                <!-- Department -->
                                <!-- <div class="col-md-6 mb-3">
                                        <label class="form-label">Department</label>

                                        <select class="form-select" name="department" required>
                                            <option value="">Select Department</option>
                                            <option>Computer Science</option>
                                            <option>Information Technology</option>
                                            <option>Mechanical</option>
                                            <option>Civil</option>
                                        </select>
                                    </div> -->

                                <!-- Semester -->
                                <!-- <div class="col-md-6 mb-3">
                                        <label class="form-label">Year / Semester</label>

                                        <select class="form-select" name="semester" required>
                                            <option value="">Select Semester</option>
                                            <option>Semester 1</option>
                                            <option>Semester 2</option>
                                            <option>Semester 3</option>
                                            <option>Semester 4</option>
                                            <option>Semester 5</option>
                                            <option>Semester 6</option>
                                            <option>Semester 7</option>
                                            <option>Semester 8</option>
                                        </select>
                                    </div> -->

                                <!-- Status -->
                                <!-- <div class="col-md-6 mb-3">
                                        <label class="form-label">Status</label>

                                        <select class="form-select" name="status">
                                            <option>Active</option>
                                            <option>Inactive</option>
                                        </select>
                                    </div> -->

                                <!-- Photo -->
                                <!-- <div class="col-md-6 mb-3">
                                        <label class="form-label">Student Photo</label>

                                        <input type="file" class="form-control" name="photo" accept=".jpg,.jpeg,.png">
                                    </div> -->

                                <!-- Address -->
                                <div class="col-12 mb-3">
                                    <label class="form-label">Address</label>

                                    <textarea class="form-control" name="address" rows="4"
                                        placeholder="Enter Student Address"></textarea>
                                </div>

                            </div>

                            <div class="text-end">

                                <button type="reset" class="btn btn-secondary">
                                    Reset
                                </button>

                                <button name="save" type="submit" class="btn btn-primary">
                                    Save Student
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