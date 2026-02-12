<?php
require_once "connection.php";

// ADD ENTRY
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $title = trim($_POST["title"] ?? "");
  $content = trim($_POST["content"] ?? "");
  $entry_date = $_POST["entry_date"] ?? "";

  if ($title === "" || $content === "" || $entry_date === "") {
    $error = "Please fill in all fields.";
  } else {
    $stmt = $pdo->prepare("INSERT INTO journal_entries (title, content, entry_date) VALUES (?, ?, ?)");
    $stmt->execute([$title, $content, $entry_date]);
    header("Location: index.php");
    exit;
  }
}

// GET ENTRIES
$stmt = $pdo->query("SELECT * FROM journal_entries ORDER BY entry_date DESC, id DESC");
$entries = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Journal App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h1 class="h3 mb-0">📓 Journal</h1>
      <span class="badge text-bg-primary"><?= count($entries) ?> entries</span>
    </div>

    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h2 class="h5 mb-3">Add New Entry</h2>

        <?php if ($error): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" maxlength="255" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Entry Date</label>
            <input type="date" name="entry_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>

          <div class="col-12">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="4" required></textarea>
          </div>

          <div class="col-12">
            <button class="btn btn-success">Add Entry</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h5 mb-3">All Entries</h2>

        <?php if (empty($entries)): ?>
          <div class="alert alert-info mb-0">No entries yet. Add your first one above!</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead>
                <tr>
                  <th style="width: 70px;">ID</th>
                  <th>Title</th>
                  <th style="width: 140px;">Date</th>
                  <th style="width: 220px;">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($entries as $e): ?>
                  <tr>
                    <td><?= (int)$e["id"] ?></td>
                    <td>
                      <div class="fw-semibold"><?= htmlspecialchars($e["title"]) ?></div>
                      <div class="text-muted small text-truncate" style="max-width: 650px;">
                        <?= htmlspecialchars($e["content"]) ?>
                      </div>
                    </td>
                    <td><?= htmlspecialchars($e["entry_date"]) ?></td>
                    <td>
                      <a class="btn btn-sm btn-primary" href="edit.php?id=<?= (int)$e["id"] ?>">Edit</a>
                      <a class="btn btn-sm btn-outline-danger"
                         href="delete.php?id=<?= (int)$e["id"] ?>"
                         onclick="return confirm('Delete this entry?');">
                        Delete
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <p class="text-center text-muted small mt-4 mb-0">Made with PHP + MySQL</p>
  </div>
</body>
</html>