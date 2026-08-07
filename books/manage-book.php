<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth_check.php");

requireLogin();
include_once(DIR_URL . "config/database.php");
include_once(DIR_URL . "models/book.php");

$books = getAllBooks($conn);
$categories = getCategories($conn);

include_once(DIR_URL . "include/header.php");
include_once(DIR_URL . "include/topbar.php");
include_once(DIR_URL . "include/sidebar.php");
?>

<main class="mt-5 pt-4">
    <div class="container-fluid px-3 px-lg-4">
        <?php include_once(DIR_URL . "include/alerts.php"); ?>

        <div class="page-header">
            <div>
                <h1 class="page-title">Manage Books</h1>
                <p class="page-description">View, search and manage all books in your library.</p>
            </div>
            <a href="<?php echo BASE_URL ?>books/add-book.php" class="btn btn-primary">
                <i class="fa-solid fa-plus me-2"></i>Add Book
            </a>
        </div>

        <div class="content-card table-card">
            <div class="content-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5>Book Inventory</h5>
                    <p>Search, filter and manage your book records.</p>
                </div>
            </div>

            <div class="content-card-body">
                <div class="filter-bar mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-lg-5">
                            <label class="visually-hidden" for="bookSearch">Search books</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-secondary"></i></span>
                                <input id="bookSearch" type="search" class="form-control" data-table-search="booksTable" placeholder="Search title, ISBN, author or publisher...">
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <select class="form-select" data-table-column="booksTable" data-column-index="4">
                                <option value="">All Categories</option>
                                <?php while ($category = $categories->fetch_assoc()) { ?>
                                    <option value="<?php echo htmlspecialchars($category['category_name']); ?>">
                                        <?php echo htmlspecialchars($category['category_name']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-2">
                            <select class="form-select" data-table-column="booksTable" data-column-index="10">
                                <option value="">All Status</option>
                                <option value="Available">Available</option>
                                <option value="Out of Stock">Out of Stock</option>
                            </select>
                        </div>
                        <div class="col-12 col-lg-2">
                            <button type="button" class="btn btn-light border w-100" onclick="document.getElementById('bookSearch').value=''; document.getElementById('bookSearch').dispatchEvent(new Event('input')); document.querySelectorAll('[data-table-column=&quot;booksTable&quot;]').forEach(function(s){s.value='';s.dispatchEvent(new Event('change'));});">
                                <i class="fa-solid fa-rotate-left me-1"></i>Reset
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="booksTable" class="table table-hover align-middle data-table w-100">
                        <thead>
                            <tr>
                                <th>Sr.</th>
                                <th>Book Title</th>
                                <th>ISBN</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Publisher</th>
                                <th>Quantity</th>
                                <th>Shelf</th>
                                <th>Year</th>
                                <th>Created</th>
                                <th>Status</th>
                                <th class="no-sort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $sr = 1;
                        if ($books && $books->num_rows > 0) {
                            while ($row = $books->fetch_assoc()) {
                                $statusText = $row['status'] == 1 ? 'Available' : 'Out of Stock';
                        ?>
                            <tr>
                                <td><?php echo $sr++; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                                <td><?php echo htmlspecialchars($row['author']); ?></td>
                                <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['publisher']); ?></td>
                                <td><?php echo (int)$row['quantity']; ?></td>
                                <td><?php echo htmlspecialchars($row['shelf_location']); ?></td>
                                <td><?php echo htmlspecialchars($row['publication_year']); ?></td>
                                <td><?php echo date("d-M-Y", strtotime($row['created_at'])); ?></td>
                                <td><span class="badge text-bg-<?php echo $row['status'] == 1 ? 'success' : 'danger'; ?>"><?php echo $statusText; ?></span></td>
                                <td class="text-nowrap">
                                    <a href="<?php echo BASE_URL ?>books/edit-book.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-outline-secondary btn-sm" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="<?php echo BASE_URL ?>books/delete-book.php?id=<?php echo (int)$row['id']; ?>" data-confirm="Are you sure you want to delete this book?" class="btn btn-outline-danger btn-sm" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                    <?php if ($row['status'] == 1) { ?>
                                        <a href="<?php echo BASE_URL ?>books/change-status.php?id=<?php echo (int)$row['id']; ?>&status=0" data-confirm="Make this book unavailable?" class="btn btn-outline-warning btn-sm" title="Mark unavailable">
                                            <i class="fa-solid fa-ban"></i>
                                        </a>
                                    <?php } else { ?>
                                        <a href="<?php echo BASE_URL ?>books/change-status.php?id=<?php echo (int)$row['id']; ?>&status=1" data-confirm="Make this book available?" class="btn btn-outline-success btn-sm" title="Mark available">
                                            <i class="fa-solid fa-check"></i>
                                        </a>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php
                            }
                        }
                        ?>
                        </tbody>
                    </table>
                    <?php if (!$books || $books->num_rows === 0) { ?>
                        <div class="empty-state"><i class="fa-solid fa-book"></i>No books found.</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once(DIR_URL . "include/footer.php"); ?>
