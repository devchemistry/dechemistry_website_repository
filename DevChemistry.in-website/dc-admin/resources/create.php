<?php
require_once __DIR__ . "/../../includes/config.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/helpers.php";

require_admin();
$pdo = db();

$error = "";
$success = "";

// ---------- Fetch Categories ----------
$stmt = $pdo->query("SELECT id, name FROM resource_categories WHERE is_active=1 ORDER BY sort_order ASC, id ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ---------- Handle POST ----------
if (is_post()) {
  $title = trim(post("title"));
  $description = trim(post("description"));
  $category_id = (int) post("category_id");
  $type = post("type"); // pdf | link
  $url = trim(post("url"));
  $class_level = trim(post("class_level"));
  $exam = trim(post("exam"));
  $status = trim(post("status", "published")); // published | draft
  $sort_order = (int) post("sort_order", 0);
  $is_active = post("is_active") === "1" ? 1 : 0;
  $force_download = post("force_download") === "1" ? 1 : 0;

  $file_path = null;

  // Basic validation
  if ($title === "") {
    $error = "Title is required.";
  } elseif ($category_id <= 0) {
    $error = "Please select a category.";
  } elseif (!in_array($type, ["pdf", "link"], true)) {
    $error = "Invalid resource type.";
  } elseif ($type === "link" && $url === "") {
    $error = "URL is required for external link type.";
  }

  // Handle PDF upload
  if (!$error && $type === "pdf") {
    if (!isset($_FILES["pdf_file"]) || $_FILES["pdf_file"]["error"] !== UPLOAD_ERR_OK) {
      $error = "Please upload a PDF file.";
    } else {
      $tmpName = $_FILES["pdf_file"]["tmp_name"];
      $origName = $_FILES["pdf_file"]["name"] ?? "file.pdf";
      $size = (int) ($_FILES["pdf_file"]["size"] ?? 0);

      // 50MB limit
      if ($size <= 0 || $size > 50 * 1024 * 1024) {
        $error = "PDF must be less than or equal to 50MB.";
      } else {
        // Check extension
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if ($ext !== "pdf") {
          $error = "Only PDF files are allowed.";
        } else {
          // Ensure upload folder exists
          $uploadDir = __DIR__ . "/../../uploads/resources";
          if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0775, true);
          }

          // Clean filename
          $safeBase = preg_replace("/[^a-zA-Z0-9\-_]+/", "-", pathinfo($origName, PATHINFO_FILENAME));
          $safeBase = trim($safeBase, "-");
          if ($safeBase === "") $safeBase = "resource";

          $newName = $safeBase . "-" . date("Ymd-His") . "-" . bin2hex(random_bytes(3)) . ".pdf";
          $destPath = $uploadDir . "/" . $newName;

          if (!move_uploaded_file($tmpName, $destPath)) {
            $error = "Failed to upload PDF. Please try again.";
          } else {
            // Store relative path for DB
            $file_path = "/uploads/resources/" . $newName;
          }
        }
      }
    }
  }

  // Insert into DB
  if (!$error) {
    $stmt = $pdo->prepare("
      INSERT INTO resources
      (title, description, category_id, type, url, file_path, class_level, exam, status, sort_order, is_active, force_download, created_at)
      VALUES
      (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
      $title,
      $description,
      $category_id,
      $type,
      ($type === "link" ? $url : ""),
      ($type === "pdf" ? $file_path : null),
      $class_level,
      $exam,
      $status,
      $sort_order,
      $is_active,
      $force_download
    ]);

    redirect(BASE_URL . "/dc-admin/resources/?created=1");
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Resource | <?php echo e(SITE_NAME); ?></title>

  <style>
    body{ margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial; background:#f6f8fa; color:#1f2937; }
    .wrap{ max-width:980px; margin:0 auto; padding:26px 16px; }
    .top{ display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
    h1{ margin:0; font-size:22px; }
    .muted{ color:#6b7280; font-size:14px; margin-top:6px; }
    a{ color:#0A7DB2; text-decoration:none; font-weight:800; }
    a:hover{ text-decoration:underline; }

    .card{
      margin-top:14px;
      background:#fff;
      border:1px solid #e5e7eb;
      border-radius:14px;
      padding:16px;
      box-shadow:0 10px 25px rgba(0,0,0,0.05);
    }

    .msg{
      margin-top:12px;
      padding:10px 12px;
      border-radius:12px;
      font-size:14px;
      font-weight:700;
    }
    .msg.err{ background:#fff5f5; border:1px solid #fecaca; color:#991b1b; }

    label{ display:block; font-weight:900; font-size:13px; margin:12px 0 6px; }
    input, select, textarea{
      width:100%;
      padding:10px 12px;
      border-radius:12px;
      border:1px solid #e5e7eb;
      font-size:14px;
      background:#fff;
    }
    textarea{ min-height:90px; resize:vertical; }

    .grid{ display:grid; grid-template-columns: 1fr 1fr; gap:12px; }
    .grid3{ display:grid; grid-template-columns: 1fr 1fr 1fr; gap:12px; }

    .btn{
      display:inline-flex;
      align-items:center;
      justify-content:center;
      padding:10px 12px;
      border-radius:12px;
      border:1px solid #e5e7eb;
      background:#fff;
      font-weight:900;
      cursor:pointer;
      text-decoration:none;
      font-size:14px;
    }
    .btn-primary{
      background:#2E5367;
      border-color:#2E5367;
      color:#fff;
    }
    .btn-primary:hover{ background:#0A7DB2; border-color:#0A7DB2; }
    .actions{ display:flex; gap:10px; flex-wrap:wrap; margin-top:14px; }

    .hint{ font-size:12px; color:#6b7280; margin-top:6px; }

    @media(max-width:900px){
      .grid, .grid3{ grid-template-columns:1fr; }
    }
  </style>

  <script>
    function toggleTypeFields() {
      const type = document.getElementById("type").value;
      const linkBox = document.getElementById("linkBox");
      const pdfBox = document.getElementById("pdfBox");

      if (type === "link") {
        linkBox.style.display = "block";
        pdfBox.style.display = "none";
      } else {
        linkBox.style.display = "none";
        pdfBox.style.display = "block";
      }
    }
    document.addEventListener("DOMContentLoaded", toggleTypeFields);
  </script>
</head>

<body>
  <main class="wrap">
    <div class="top">
      <div>
        <h1>Add Resource</h1>
        <div class="muted">Upload a PDF or add an external link.</div>
      </div>
      <div>
        <a href="<?php echo BASE_URL; ?>/dc-admin/resources/">← Back</a>
        &nbsp; | &nbsp;
        <a href="<?php echo BASE_URL; ?>/dc-admin/logout.php">Logout</a>
      </div>
    </div>

    <?php if ($error): ?>
      <div class="msg err"><?php echo e($error); ?></div>
    <?php endif; ?>

    <section class="card">
      <form method="POST" enctype="multipart/form-data">

        <label for="title">Title *</label>
        <input id="title" name="title" type="text" required placeholder="Example: Chemical Bonding – Revision Notes" />

        <label for="description">Short Description</label>
        <textarea id="description" name="description" placeholder="Optional: short note to help parents/students understand what this resource contains."></textarea>

        <div class="grid">
          <div>
            <label for="category_id">Category *</label>
            <select id="category_id" name="category_id" required>
              <option value="" selected disabled>Select Category</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?php echo (int)$cat["id"]; ?>"><?php echo e($cat["name"]); ?></option>
              <?php endforeach; ?>
            </select>
            <div class="hint">Categories are managed from “Resource Categories”.</div>
          </div>

          <div>
            <label for="type">Type *</label>
            <select id="type" name="type" onchange="toggleTypeFields()" required>
              <option value="pdf" selected>PDF (Upload)</option>
              <option value="link">External Link</option>
            </select>
          </div>
        </div>

        <!-- Link box -->
        <div id="linkBox" style="display:none;">
          <label for="url">External URL *</label>
          <input id="url" name="url" type="url" placeholder="https://..." />
          <div class="hint">Example: YouTube video / Google Drive / any useful link.</div>
        </div>

        <!-- PDF box -->
        <div id="pdfBox" style="display:none;">
          <label for="pdf_file">Upload PDF *</label>
          <input id="pdf_file" name="pdf_file" type="file" accept="application/pdf" />
          <div class="hint">Max 50MB. Only .pdf allowed.</div>

          <div style="margin-top:10px;">
            <label for="force_download">Force Download?</label>
            <select id="force_download" name="force_download">
              <option value="1" selected>Yes (Download)</option>
              <option value="0">No (Open in Browser)</option>
            </select>
          </div>
        </div>

        <div class="grid3">
          <div>
            <label for="class_level">Class Level</label>
            <select id="class_level" name="class_level">
              <option value="">(Optional)</option>
              <option value="9">Class 9</option>
              <option value="10">Class 10</option>
              <option value="11">Class 11</option>
              <option value="12">Class 12</option>
              <option value="Dropper">Dropper</option>
            </select>
          </div>

          <div>
            <label for="exam">Exam</label>
            <select id="exam" name="exam">
              <option value="">(Optional)</option>
              <option value="Boards">Boards</option>
              <option value="JEE">JEE</option>
              <option value="NEET">NEET</option>
            </select>
          </div>

          <div>
            <label for="status">Status</label>
            <select id="status" name="status">
              <option value="published" selected>Published</option>
              <option value="draft">Draft</option>
            </select>
          </div>
        </div>

        <div class="grid">
          <div>
            <label for="sort_order">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" value="0" />
          </div>

          <div>
            <label for="is_active">Active?</label>
            <select id="is_active" name="is_active">
              <option value="1" selected>Yes</option>
              <option value="0">No</option>
            </select>
          </div>
        </div>

        <div class="actions">
          <button class="btn btn-primary" type="submit">Save Resource</button>
          <a class="btn" href="<?php echo BASE_URL; ?>/dc-admin/resources/categories.php">Manage Categories</a>
        </div>

      </form>
    </section>
  </main>
</body>
</html>
