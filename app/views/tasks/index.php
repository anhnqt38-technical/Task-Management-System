
<?php
$pageTitle = "My Tasks";

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="row">

        <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center pt-3 pb-3 mb-3 border-bottom">
                <h1 class="h2">My Tasks</h1>

                <a href="index.php?url=tasks/create"
                   class="btn btn-primary">
                    + Add New Task
                </a>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success" role="alert">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Task List -->
            <div class="card shadow-sm">

                <div class="card-header">
                    <h5 class="mb-0">Task List</h5>
                </div>

                <!-- Task Search and Filter -->
                <form method="GET" action="index.php" class="row g-3 mb-3">

                    <input type="hidden" name="url" value="tasks">

                    <!-- Search -->
                    <div class="col-md-4">
                        <label class="form-label">Search Task</label>
                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Search task by title..."
                            value="<?= htmlspecialchars($keyword ?? '') ?>"
                        >
                    </div>

                    <!-- Filter Status -->
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending"
                                <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>
                                Pending
                            </option>
                            <option value="in_progress"
                                <?= ($filters['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>
                                In Progress
                            </option>
                            <option value="completed"
                                <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>
                                Completed
                            </option>
                        </select>
                    </div>

                    <!-- Filter Priority -->
                    <div class="col-md-2">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select">
                            <option value="">All Priority</option>
                            <option value="low"
                                <?= ($filters['priority'] ?? '') === 'low' ? 'selected' : '' ?>>
                                Low
                            </option>
                            <option value="medium"
                                <?= ($filters['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>
                                Medium
                            </option>
                            <option value="high"
                                <?= ($filters['priority'] ?? '') === 'high' ? 'selected' : '' ?>>
                                High
                            </option>
                        </select>
                    </div>

                    <!-- Filter Category -->
                    <div class="col-md-2">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">All Categories</option>

                            <?php foreach ($categories as $category): ?>
                                <option
                                    value="<?= (int) $category['id'] ?>"
                                    <?= (string) ($filters['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($category['name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            Apply Filters
                        </button>

                        <a href="index.php?url=tasks" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>

                </form>
                
                <div class="card-body">

                    <?php if (!empty($tasks)): ?>

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Due Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($tasks as $index => $task): ?>

                                        <tr>
                                            <td>
                                                <?= $index + 1 ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($task['title']) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($task['category_name'] ?? 'No category') ?>
                                            </td>

                                            <td>
                                                <?php
                                                $priority = $task['priority'];

                                                $priorityClass = [
                                                    'low' => 'success',
                                                    'medium' => 'warning',
                                                    'high' => 'danger'
                                                ];

                                                $class = $priorityClass[$priority] ?? 'secondary';
                                                ?>

                                                <span class="badge bg-<?= $class ?>">
                                                    <?= htmlspecialchars(ucfirst($priority)) ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?php
                                                $status = $task['status'];

                                                $statusClass = [
                                                    'pending' => 'secondary',
                                                    'in_progress' => 'primary',
                                                    'completed' => 'success'
                                                ];

                                                $class = $statusClass[$status] ?? 'secondary';
                                                ?>

                                                <span class="badge bg-<?= $class ?>">
                                                    <?= htmlspecialchars(ucwords(str_replace('_', ' ', $status))) ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($task['due_date'] ?? 'No deadline') ?>
                                            </td>

                                            <!-- Actions -->
                                            <td>
                                                <a href="index.php?url=tasks/show/<?= (int)$task['id'] ?>"
                                                   class="btn btn-sm btn-info">
                                                    View
                                                </a>

                                                <form action="index.php?url=tasks/delete/<?= (int)$task['id'] ?>"
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Are you sure you want to delete this task?');">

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
                            You don't have any tasks yet.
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
