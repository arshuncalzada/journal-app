<?php
require_once "connection.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) {
  header("Location: index.php");
  exit;
}

// FETCH ENTRY
$stmt = $pdo->prepare("SELECT * FROM journal_entries WHERE id = ?");
$stmt->execute([$id]);
$entry = $stmt->fetch();
if (!$entry) {
  header("Location: index.php");
  exit;
}

$error = "";

// UPDATE ENTRY
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $title = trim($_POST["title"] ?? "");
  $content = trim($_POST["content"] ?? "");
  $entry_date = $_POST["entry_date"] ?? "";

  if ($title === "" || $content === "" || $entry_date === "") {
    $error = "Please fill in all fields.";
  } else {
    $stmt = $pdo->prepare("UPDATE journal_entries SET title = ?, content = ?, entry_date = ? WHERE id = ?");
    $stmt->execute([$title, $content, $entry_date, $id]);
    header("Location: index.php");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Edit Entry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4" style="max-width: 900px;">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h1 class="h4 mb-0">✏️ Edit Entry #<?= (int)$entry["id"] ?></h1>
      <a class="btn btn-outline-secondary" href="index.php">Back</a>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" maxlength="255"
              value="<?= htmlspecialchars($entry["title"]) ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Entry Date</label>
            <input type="date" name="entry_date" class="form-control"
              value="<?= htmlspecialchars($entry["entry_date"]) ?>" required>
          </div>

          <div class="col-12">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="6" required><?= htmlspecialchars($entry["content"]) ?></textarea>
          </div>

          <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary">Save Changes</button>
            <a class="btn btn-outline-secondary" href="index.php">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>