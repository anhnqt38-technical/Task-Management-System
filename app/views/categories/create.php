
<?php
$pageTitle = "Create Category";

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">

        <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center pt-3 pb-3 mb-3 border-bottom">

                <h1 class="h2">Create Category</h1>

                <a href="index.php?url=categories"
                   class="btn btn-secondary">
                    Back to Categories
                </a>

            </div>

            <!-- Create Category Form -->
            <div class="card shadow-sm">

                <div class="card-header">
                    <h5 class="mb-0">Category Information</h5>
                </div>

                <div class="card-body">

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form action="index.php?url=categories/store" method="POST">

                        <!-- Category Name -->
                        <div class="mb-3">

                            <label for="name" class="form-label">
                                Category Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                placeholder="Enter category name"
                                required
                            >

                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                Create Category
                            </button>

                            <a href="index.php?url=categories"
                               class="btn btn-secondary">
                                Cancel
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </main>

    </div>
</div>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>
