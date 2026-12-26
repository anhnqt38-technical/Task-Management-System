
<?php
$pageTitle = "Task Details";

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">

        <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center pt-3 pb-3 mb-3 border-bottom">

                <h1 class="h2">Task Details</h1>

                <div>
                    <a href="index.php?url=tasks/edit/<?= (int)$task['id'] ?>"
                    class="btn btn-warning">
                        Edit Task
                    </a>

                    <a href="index.php?url=tasks"
                    class="btn btn-secondary">
                        Back to Tasks
                    </a>

                    <form action="index.php?url=tasks/delete/<?= (int)$task['id'] ?>"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Are you sure you want to delete this task?');">

                        <button type="submit" class="btn btn-danger">
                            Delete Task
                        </button>

                    </form>
                </div>

            </div>

            <!-- Task Information -->
            <div class="card shadow-sm">

                <div class="card-header">
                    <h5 class="mb-0">
                        <?= htmlspecialchars($task['title']) ?>
                    </h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <strong>Description:</strong>

                        <p class="mt-2">
                            <?= nl2br(htmlspecialchars($task['description'] ?? 'No description')) ?>
                        </p>
                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <strong>Category:</strong>

                            <p>
                                <?= htmlspecialchars($task['category_name'] ?? 'No category') ?>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Priority:</strong>

                            <p>
                                <?= htmlspecialchars(ucfirst($task['priority'])) ?>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Status:</strong>

                            <p>
                                <?= htmlspecialchars(ucwords(str_replace('_', ' ', $task['status']))) ?>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Due Date:</strong>

                            <p>
                                <?= htmlspecialchars($task['due_date'] ?? 'No deadline') ?>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Created At:</strong>

                            <p>
                                <?= htmlspecialchars($task['created_at'] ?? 'N/A') ?>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Updated At:</strong>

                            <p>
                                <?= htmlspecialchars($task['updated_at'] ?? 'N/A') ?>
                            </p>
                        </div>

                    </div>

                </div>

                <div class="card-footer">

                    <a href="index.php?url=tasks"
                       class="btn btn-secondary">
                        Back
                    </a>

                </div>

            </div>

        </main>

    </div>
</div>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>
