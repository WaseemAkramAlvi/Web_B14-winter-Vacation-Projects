<?php
function render_header(string $title, array $u): void {
    $page = $_GET['page'] ?? 'dashboard';
    ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php?page=dashboard">Academy MS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link <?= $page==='dashboard'?'active':'' ?>" href="index.php?page=dashboard">Dashboard</a></li>
        <?php if (in_array($u['role'], ['admin','receptionist'], true)): ?>
        <li class="nav-item"><a class="nav-link <?= $page==='courses'?'active':'' ?>" href="index.php?page=courses">Courses</a></li>
        <li class="nav-item"><a class="nav-link <?= $page==='batches'?'active':'' ?>" href="index.php?page=batches">Batches</a></li>
        <li class="nav-item"><a class="nav-link <?= $page==='students'?'active':'' ?>" href="index.php?page=students">Students</a></li>
        <li class="nav-item"><a class="nav-link <?= $page==='admissions'?'active':'' ?>" href="index.php?page=admissions">Admissions</a></li>
        <li class="nav-item"><a class="nav-link <?= $page==='fees'?'active':'' ?>" href="index.php?page=fees">Fees</a></li>
        <?php endif; ?>
        <?php if (in_array($u['role'], ['admin','instructor'], true)): ?>
        <li class="nav-item"><a class="nav-link <?= $page==='attendance'?'active':'' ?>" href="index.php?page=attendance">Attendance</a></li>
        <li class="nav-item"><a class="nav-link <?= $page==='assessments'?'active':'' ?>" href="index.php?page=assessments">Assessments</a></li>
        <?php endif; ?>
        <?php if ($u['role'] === 'admin'): ?>
        <li class="nav-item"><a class="nav-link <?= $page==='reports'?'active':'' ?>" href="index.php?page=reports">Reports</a></li>
        <?php endif; ?>
      </ul>
      <span class="navbar-text text-white me-3"><?= e($u['name']) ?> · <?= e(ucfirst($u['role'])) ?></span>
      <a class="btn btn-outline-light btn-sm" href="index.php?page=logout">Logout</a>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php if ($message = flash('success')): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($message = flash('error')): ?><div class="alert alert-danger"><?= e($message) ?></div><?php endif; ?>
<?php
}

function render_footer(): void {
    ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
}
