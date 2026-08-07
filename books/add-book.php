<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/book.php");


if (isset($_POST['save'])) {
    $errors = [];

    // Get values
    $title = trim($_POST['title']);
    $isbn = trim($_POST['isbn']);
    $author = trim($_POST['author']);
    $category_id = trim($_POST['category_id']);
    $publisher = trim($_POST['publisher']);
    $quantity = trim($_POST['quantity']);
    $shelf_location = trim($_POST['shelf_location']);
    $publication_year = trim($_POST['publication_year']);

    // Book Title
    if (empty($title)) {
        $errors[] = "Book title is required.";
    }

    // ISBN
    if (empty($isbn)) {
        $errors[] = "ISBN is required.";
    } elseif (isbnExists($conn, $isbn)) {
        $errors[] = "ISBN already exists.";
}

    // Author
    if (empty($author)) {
        $errors[] = "Author name is required.";
    }

    // Category
    if (empty($category_id)) {
        $errors[] = "Please select category.";
    }

    // Publisher
    if (empty($publisher)) {
        $errors[] = "Publisher name is required.";
    }

    // Quantity
    if (empty($quantity)) {
        $errors[] = "Quantity is required.";
    } elseif (!is_numeric($quantity)) {
        $errors[] = "Quantity must be numeric.";
    } elseif ($quantity < 1) {
        $errors[] = "Quantity must be greater than zero.";
    }

    // Publication Year
    $currentYear = date("Y");

    if (empty($publication_year)) {
        $errors[] = "Publication year is required.";
    } elseif ($publication_year < 1900 || $publication_year > $currentYear) {
        $errors[] = "Invalid publication year.";
    }



    // If validation fails
    if (empty($errors)) {

        $res = storeBook($conn, $_POST);

        if ($res) {
            $_SESSION['success'] = "Book added successfully.";
            header("Location: " . BASE_URL . "books/manage-book.php");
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

<main class="mt-5 pt-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <h3 class="fw-bold text-uppercase">Add New Books</h3>
            </div>
            
            <div class="col-md-12">
                <?php include_once(DIR_URL . "include/alerts.php"); ?>
                <div class="card">
                    <div class="card-header">
                        Fill the Form
                    </div>
                    <div class="card-body">
                        <form action="<?php echo BASE_URL ?>books/add-book.php" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <!-- Book Title -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Book Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="title"
                                        placeholder="Enter Book Title" required>
                                </div>

                                <!-- ISBN -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">ISBN Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="isbn"
                                        placeholder="Enter ISBN Number" required>
                                </div>

                                <!-- Author -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Author <span class="text-danger">*</span></label>

                                    <input type="text" class="form-control" name="author"
                                        placeholder="Enter Author Name" required>

                                </div>

                                <!-- Category -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Category <span class="text-danger">*</span></label>
                                    <?php
                                    $cats = getCategories($conn);
                                    ?>
                                    <select class="form-select" name="category_id" required>
                                        <option value="">Select Category</option>
                                        <?php while ($row = $cats->fetch_assoc()) { ?>
                                            <option value="<?php echo e($row['id']); ?>"><?php echo e($row['category_name']); ?></option>
                                        <?php } ?>
                                    </select>

                                </div>

                                <!-- Publisher -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Publisher <span class="text-danger">*</span></label>

                                    <input type="text" class="form-control" name="publisher"
                                        placeholder="Publisher Name" required>
                                </div>

                                <!-- Quantity -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Quantity <span class="text-danger">*</span></label>

                                    <input type="number" class="form-control" name="quantity" min="1"
                                        placeholder="Total Copies" required>
                                </div>

                                <!-- Shelf -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Shelf Location <span
                                            class="text-danger">*</span></label>

                                    <input type="text" class="form-control" name="shelf_location" placeholder="Example: A-12" required>
                                </div>

                                <!-- Publication Year -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Publication Year <span class="text-danger">*</span></label>

                                    <input type="text" class="form-control" name="publication_year"
                                        placeholder="Enter Year" required>
                                </div>

                                <!-- Cover -->
                                <!-- <div class="col-md-6 mb-3">
                                        <label class="form-label">Book Cover</label>

                                        <input type="file" class="form-control" name="cover_image"
                                            accept=".jpg,.jpeg,.png">
                                    </div> -->

                                <!-- Description -->
                                <!-- <div class="col-12 mb-3">

                                        <label class="form-label">Description</label>

                                        <textarea class="form-control" name="description" rows="4"
                                            placeholder="Write a short description about the book..."></textarea>
                                    </div>
                                </div> -->
                                <div class="text-end">
                                    <button type="reset" class="btn btn-secondary">
                                        Reset
                                    </button>
                                    <button name="save" type="submit" class="btn btn-primary">
                                        Save Book
                                    </button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php
include_once(DIR_URL . "include/footer.php")
?>