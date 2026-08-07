<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/loan.php");

$loans = getAllLoans($conn);

include_once(DIR_URL . "include/header.php");
include_once(DIR_URL . "include/topbar.php");
include_once(DIR_URL . "include/sidebar.php");
?>

<main class="mt-5 pt-4">
    <div class="container-fluid px-3 px-lg-4">
        <?php include_once(DIR_URL . "include/alerts.php"); ?>

        <div class="page-header">
            <div>
                <h1 class="page-title">Manage Loans</h1>
                <p class="page-description">Track issued, returned and overdue books.</p>
            </div>
            <a href="<?php echo BASE_URL ?>loans/add-loan.php" class="btn btn-primary">
                <i class="fa-solid fa-book-medical me-2"></i>Issue Book
            </a>
        </div>

        <div class="content-card table-card">
            <div class="content-card-header">
                <h5>Loan Records</h5>
                <p>Search by student, book, student ID or ISBN.</p>
            </div>
            <div class="content-card-body">
                <div class="filter-bar mb-3">
                    <div class="row g-2">
                        <div class="col-12 col-lg-8">
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-secondary"></i></span>
                                <input id="loanSearch" type="search" class="form-control" data-table-search="loansTable" placeholder="Search student, book, ID or ISBN...">
                            </div>
                        </div>
                        <div class="col-12 col-sm-8 col-lg-3">
                            <select class="form-select" data-table-column="loansTable" data-column-index="7">
                                <option value="">All Status</option>
                                <option value="Issued">Issued</option>
                                <option value="Returned">Returned</option>
                                <option value="Overdue">Overdue</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-4 col-lg-1">
                            <button type="button" class="btn btn-light border w-100" onclick="document.getElementById('loanSearch').value=''; document.getElementById('loanSearch').dispatchEvent(new Event('input')); document.querySelectorAll('[data-table-column=&quot;loansTable&quot;]').forEach(function(s){s.value='';s.dispatchEvent(new Event('change'));});" title="Reset filters"><i class="fa-solid fa-rotate-left"></i></button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="loansTable" class="table table-hover align-middle data-table w-100">
                        <thead>
                            <tr>
                                <th>Sr.</th>
                                <th>Student</th>
                                <th>Student ID</th>
                                <th>Book</th>
                                <th>ISBN</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $sr = 1;
                        if ($loans && $loans->num_rows > 0) {
                            while ($row = $loans->fetch_assoc()) {
                                if ($row['loan_status'] == 2) {
                                    $status = 'Returned';
                                    $badge = 'success';
                                } elseif (strtotime($row['due_date']) < strtotime(date('Y-m-d'))) {
                                    $status = 'Overdue';
                                    $badge = 'danger';
                                } else {
                                    $status = 'Issued';
                                    $badge = 'warning';
                                }
                        ?>
                            <tr>
                                <td><?php echo $sr++; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                                <td><?php echo date('d-M-Y', strtotime($row['issue_date'])); ?></td>
                                <td><?php echo date('d-M-Y', strtotime($row['due_date'])); ?></td>
                                <td><span class="badge text-bg-<?php echo $badge; ?>"><?php echo $status; ?></span></td>
                                <td class="text-nowrap">
                                    <a href="<?php echo BASE_URL ?>loans/delete-loan.php?id=<?php echo (int)$row['id']; ?>" data-confirm="Are you sure you want to delete this loan record?" class="btn btn-outline-danger btn-sm" title="Delete"><i class="fa-solid fa-trash"></i></a>
                                    <?php if ($row['loan_status'] == 1) { ?>
                                        <a href="<?php echo BASE_URL ?>loans/return-book.php?id=<?php echo (int)$row['id']; ?>" data-confirm="Mark this book as returned?" class="btn btn-outline-success btn-sm" title="Return book"><i class="fa-solid fa-rotate-left"></i></a>
                                    <?php } else { ?>
                                        <span class="btn btn-outline-success btn-sm disabled" title="Already returned"><i class="fa-solid fa-check"></i></span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php
                            }
                        }
                        ?>
                        </tbody>
                    </table>
                    <?php if (!$loans || $loans->num_rows === 0) { ?>
                        <div class="empty-state"><i class="fa-solid fa-book-open"></i>No loan records found.</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once(DIR_URL . "include/footer.php"); ?>
