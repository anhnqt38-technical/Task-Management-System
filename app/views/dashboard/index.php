
<?php
$pageTitle = "Dashboard";

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">

        <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        Welcome to Task Management System!
                    </h5>

                    <p class="card-text">
                        Manage your tasks effectively and improve your productivity.
                    </p>

                    <a href="index.php?url=tasks" class="btn btn-primary">
                        View My Tasks
                    </a>
                </div>
            </div>

        </main>

    </div>
</div>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>
