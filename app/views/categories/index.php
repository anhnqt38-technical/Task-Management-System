
<?php
$pageTitle = "My Categories";

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">

        <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center pt-3 pb-3 mb-3 border-bottom">

                <h1 class="h2">My Categories</h1>

                <a href="index.php?url=categories/create"
                   class="btn btn-primary">
                    + Add Category
                </a>

            </div>

            <!-- Success Message -->
            <?php if (!empty($success)): ?>
                <div class="alert alert-success" role="alert">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <!-- Error Message -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Category List -->
            <div class="card shadow-sm">

                <div class="card-header">
                    <h5 class="mb-0">Category List</h5>
                </div>

                <div class="card-body">

                    <?php if (!empty($categories)): ?>

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Category Name</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($categories as $index => $category): ?>

                                        <tr>

                                            <td>
                                                <?= $index + 1 ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($category['name']) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($category['created_at'] ?? 'N/A') ?>
                                            </td>

                                            <td>

                                                <a href="index.php?url=categories/edit/<?= (int)$category['id'] ?>"
                                                   class="btn btn-sm btn-warning">
                                                    Edit
                                                </a>

                                                <form action="index.php?url=categories/delete/<?= (int)$category['id'] ?>"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this category?');">

                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        Delete
                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php else: ?>

                        <div class="alert alert-info">
                            You don't have any categories yet.
                        </div>

                    <?php endif; ?>

                </div>
            </div>

        </main>

    </div>
</div>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>