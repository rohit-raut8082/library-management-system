<?php
// if (!isset($pageTitle)) {
//     $pageNames = [
//         'dashboard.php' => 'Dashboard',
//         'manage-book.php' => 'Manage Books',
//         'add-book.php' => 'Add Book',
//         'edit-book.php' => 'Edit Book',
//         'manage-student.php' => 'Manage Students',
//         'add-student.php' => 'Add Student',
//         'edit-student.php' => 'Edit Student',
//         'manage-loan.php' => 'Manage Loans',
//         'add-loan.php' => 'Issue Book',
//         'subscription-history.php' => 'Subscription History',
//         'add-plan.php' => 'Add Subscription Plan',
//         'edit-plan.php' => 'Edit Subscription Plan'
//     ];
//     $pageTitle = $pageNames[basename($_SERVER['PHP_SELF'])] ?? 'Library Management System';
// }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#0f172a">
    <link href="<?php echo BASE_URL ?>assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="<?php echo BASE_URL ?>assets/css/dataTables.bootstrap5.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo BASE_URL ?>assets/css/style.css" />
    <script src="<?php echo BASE_URL ?>assets/js/c0a05e51b0.js" crossorigin="anonymous"></script>
    <title><?php 
    // echo htmlspecialchars($pageTitle);
    ?>LMS Library</title>
</head>
<body>
