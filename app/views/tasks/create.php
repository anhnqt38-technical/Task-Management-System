
<?php
$pageTitle = "Create New Task";

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">

        <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center pt-3 pb-3 mb-3 border-bottom">

                <h1 class="h2">Create New Task</h1>

                <a href="index.php?url=tasks"
                   class="btn btn-secondary">
                    Back to Tasks
                </a>

            </div>

            <!-- Create Task Form -->
            <div class="card shadow-sm">

                <div class="card-header">
                    <h5 class="mb-0">Task Information</h5>
                </div>

                <div class="card-body">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                    <form action="index.php?url=tasks/store"
                          method="POST">

                        <!-- Task Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">
                                Task Title <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="title"
                                   id="title"
                                   class="form-control"
                                   placeholder="Enter task title"
                                   required>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">
                                Description
                            </label>

                            <textarea name="description"
                                      id="description"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Enter task description"></textarea>
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category_id" class="form-label">
                                Category
                            </label>

                            <select name="category_id"
                                    id="category_id"
                                    class="form-select">

                                <option value="">-- Select Category --</option>

                                <?php if (!empty($categories)): ?>

                                    <?php foreach ($categories as $category): ?>

                                        <option value="<?= (int)$category['id'] ?>">
                                            <?= htmlspecialchars($category['name']) ?>
                                        </option>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                            </select>
                        </div>

                        <div class="row">

                            <!-- Priority -->
                            <div class="col-md-6 mb-3">
                                <label for="priority" class="form-label">
                                    Priority
                                </label>

                                <select name="priority"
                                        id="priority"
                                        class="form-select"
                                        required>

                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>

                                </select>
                            </div>

                            <!-- Due Date -->
                            <div class="col-md-6 mb-3">
                                <label for="due_date" class="form-label">
                                    Due Date
                                </label>

                                <input type="date"
                                       name="due_date"
                                       id="due_date"
                                       class="form-control">
                            </div>

                        </div>

                        <!-- Buttons -->
                        <div class="mt-3">

                            <button type="submit"
                                    class="btn btn-primary">
                                Create Task
                            </button>

                            <a href="index.php?url=tasks"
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
