<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/student.php");

$students = getAllStudents($conn);

include_once(DIR_URL . "include/header.php");
include_once(DIR_URL . "include/topbar.php");
include_once(DIR_URL . "include/sidebar.php");
?>

<main class="mt-5 pt-4">
    <div class="container-fluid px-3 px-lg-4">
        <?php include_once(DIR_URL . "include/alerts.php"); ?>

        <div class="page-header">
            <div>
                <h1 class="page-title">Manage Students</h1>
                <p class="page-description">View and manage student records registered with the library.</p>
            </div>
            <a href="<?php echo BASE_URL ?>students/add-student.php" class="btn btn-primary">
                <i class="fa-solid fa-user-plus me-2"></i>Add Student
            </a>
        </div>

        <div class="content-card table-card">
            <div class="content-card-header">
                <h5>Student Directory</h5>
                <p>Search by name, student ID, email or phone number.</p>
            </div>
            <div class="content-card-body">
                <div class="filter-bar mb-3">
                    <div class="row g-2">
                        <div class="col-12 col-lg-8">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-secondary"></i></span>
                                <input id="studentSearch" type="search" class="form-control" data-table-search="studentsTable" placeholder="Search student name, ID, email or phone...">
                            </div>
                        </div>
                        <div class="col-12 col-sm-8 col-lg-3">
                            <select class="form-select" data-table-column="studentsTable" data-column-index="8">
                                <option value="">All Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-lg-1">
                            <button type="button" class="btn btn-light border w-100" onclick="document.getElementById('studentSearch').value=''; document.getElementById('studentSearch').dispatchEvent(new Event('input')); document.querySelectorAll('[data-table-column=&quot;studentsTable&quot;]').forEach(function(s){s.value='';s.dispatchEvent(new Event('change'));});" title="Reset filters">
                                <i class="fa-solid fa-rotate-left"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="studentsTable" class="table table-hover align-middle data-table w-100">
                        <thead>
                            <tr>
                                <th>Sr</th>
                                <th>Name</th>
                                <th>Student ID</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Gender</th>
                                <th>Address</th>
                                <th>Registered</th>
                                <th>Status</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $sr = 1;
                        if ($students && $students->num_rows > 0) {
                            while ($row = $students->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?php echo $sr++; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['gender']); ?></td>
                                <td><?php echo htmlspecialchars($row['address']); ?></td>
                                <td><?php echo date("d-M-Y", strtotime($row['created_at'])); ?></td>
                                <td><span class="badge text-bg-<?php echo $row['status'] == 1 ? 'success' : 'danger'; ?>"><?php echo $row['status'] == 1 ? 'Active' : 'Inactive'; ?></span></td>
                                <td class="text-nowrap">
                                    <a href="<?php echo BASE_URL ?>students/edit-student.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-outline-secondary btn-sm" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="<?php echo BASE_URL ?>students/delete-student.php?id=<?php echo (int)$row['id']; ?>" data-confirm="Are you sure you want to delete this student?" class="btn btn-outline-danger btn-sm" title="Delete"><i class="fa-solid fa-trash"></i></a>
                                    <?php if ($row['status'] == 1) { ?>
                                        <a href="<?php echo BASE_URL ?>students/change-status.php?id=<?php echo (int)$row['id']; ?>&status=0" data-confirm="Set this student as inactive?" class="btn btn-outline-warning btn-sm" title="Deactivate"><i class="fa-solid fa-user-slash"></i></a>
                                    <?php } else { ?>
                                        <a href="<?php echo BASE_URL ?>students/change-status.php?id=<?php echo (int)$row['id']; ?>&status=1" data-confirm="Set this student as active?" class="btn btn-outline-success btn-sm" title="Activate"><i class="fa-solid fa-user-check"></i></a>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php
                            }
                        }
                        ?>
                        </tbody>
                    </table>
                    <?php if (!$students || $students->num_rows === 0) { ?>
                        <div class="empty-state"><i class="fa-solid fa-users"></i>No students found.</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once(DIR_URL . "include/footer.php"); ?>
