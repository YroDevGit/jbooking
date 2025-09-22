<nav class="col-lg-2 d-none d-lg-block sidebar">
    <h4 class="text-white text-center mb-5">Admin Panel</h4>
    <ul class="nav flex-column">
        
        <li class="nav-item">
            <a class="nav-link" href="<?= page('admin/package') ?>">
                <i class="fa-solid fa-cart-shopping"></i> Package
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= page('admin/trans') ?>">
                <i class="fa-solid fa-gear"></i> Transactions
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= page('admin/order') ?>">
                <i class="fa-solid fa-user"></i> Oders
            </a>
        </li>
        <li class="nav-item" style="display: none;">
            <a class="nav-link" href="#">
                <i class="fa-solid fa-users"></i> Customers
            </a>
        </li>
        <li class="nav-item" style="display: none;">
            <a class="nav-link" href="#">
                <i class="fa-solid fa-gear"></i> Settings
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="/">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </li>
    </ul>
</nav>