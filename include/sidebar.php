    <!-- Offcanvas start -->
    <div class="offcanvas offcanvas-start bg-dark text-white sidebar-nav" tabindex="-1" id="offcanvasExample"
        aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-body">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <div class="text-secondary small text-uppercase fw-bold">Core</div>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo BASE_URL ?>dashboard.php"><i class="fa-solid fa-house me-1"></i> Dashboard</a>
                </li>
                <li class="nav-item my-0">
                    <hr />
                </li>

                <li class="nav-item">
                    <div class="text-secondary small text-uppercase fw-bold">
                        Inventory
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link sidebar-link" data-bs-toggle="collapse" href="#BookManagement" role="button"
                        aria-expanded="false" aria-controls="BookManagement">
                        <i class="fa-solid fa-book-open me-2"></i>Book Management
                        <span class="right-icon float-end">
                            <i class="fa-solid fa-angle-down"></i>
                        </span>
                    </a>
                    <div class="collapse" id="BookManagement">
                        <div>
                            <ul class="navbar-nav ps-3">
                                <li class="nav-item">
                                    <a class="nav-link text-white" href="<?php echo BASE_URL ?>books/add-book.php"><i class="fa-solid fa-plus me-2"></i> Add
                                        New</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white" href="<?php echo BASE_URL ?>books/manage-book.php"><i class="fa-solid fa-list me-2"></i> Manage
                                        All</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link sidebar-link" data-bs-toggle="collapse" href="#StudentManagement" role="button"
                        aria-expanded="false" aria-controls="StudentManagement">
                        <i class="fa-solid fa-users me-2"></i>Students
                        <span class="right-icon float-end">
                            <i class="fa-solid fa-angle-down"></i>
                        </span>
                    </a>
                    <div class="collapse" id="StudentManagement">
                        <div>
                            <ul class="navbar-nav ps-3">
                                <li class="nav-item">
                                    <a class="nav-link text-white" href="<?php echo BASE_URL ?>students/add-student.php"><i class="fa-solid fa-plus me-2"></i> Add
                                        New</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white" href="<?php echo BASE_URL ?>students/manage-student.php"><i class="fa-solid fa-list me-2"></i> Manage
                                        All</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>

                <li class="nav-item my-0">
                    <hr />
                </li>

                <li class="nav-item">
                    <div class="text-secondary small text-uppercase fw-bold">
                        Business
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link sidebar-link" data-bs-toggle="collapse" href="#BookLoan" role="button"
                        aria-expanded="false" aria-controls="BookLoan">
                        <i class="fa-solid fa-book me-2"></i>Book Loan
                        <span class="right-icon float-end">
                            <i class="fa-solid fa-angle-down"></i>
                        </span>
                    </a>
                    <div class="collapse" id="BookLoan">
                        <div>
                            <ul class="navbar-nav ps-3">
                                <li class="nav-item">
                                    <a class="nav-link text-white" href="<?php echo BASE_URL ?>loans/add-loan.php"><i class="fa-solid fa-plus me-2"></i> Add
                                        New</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white" href="<?php echo BASE_URL ?>loans/manage-loan.php"><i class="fa-solid fa-list me-2"></i> Manage
                                        All</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link sidebar-link" data-bs-toggle="collapse" href="#Subscriptions" role="button"
                        aria-expanded="false" aria-controls="Subscriptions">
                        <i class="fa-solid fa-coins me-2"></i>Subscriptions
                        <span class="right-icon float-end">
                            <i class="fa-solid fa-angle-down"></i>
                        </span>
                    </a>
                    <div class="collapse" id="Subscriptions">
                        <div>
                            <ul class="navbar-nav ps-3">
                                <li class="nav-item">
                                    <a class="nav-link text-white" href="<?php echo BASE_URL ?>subscriptions/add-plan.php"><i
                                            class="fa-solid fa-plus me-2"></i>Plans</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white" href="<?php echo BASE_URL ?>subscriptions/subscription-history.php"><i
                                            class="fa-solid fa-list me-2"></i>Purchase History</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </li>

                <li class="nav-item my-0">
                    <hr />
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo BASE_URL ?>auth/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>
                        LogOut</a>
                </li>



        </div>
    </div>
    <!-- Offcanvas end -->