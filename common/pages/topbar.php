<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center">
        <button class="btn btn-link text-warning d-lg-none me-3" id="menuToggle">
            <i class="bi bi-list fs-3"></i>
        </button>
        <h5 class="mb-0"><?php echo $pageTitle ?? 'Dashboard'; ?></h5>
    </div>

    <div class="d-flex align-items-center gap-3">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none text-light" data-bs-toggle="dropdown">
                <div class="user-avatar me-2">JD</div>
                <span class="d-none d-md-block">John Doe</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#">Profile</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</div>