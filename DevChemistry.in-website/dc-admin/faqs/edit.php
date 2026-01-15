<?php
require_once __DIR__ . "/../../includes/config.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/helpers.php";

require_admin();
$pdo = db();

$id = (int)get("id");
if ($id <= 0) {
  redirect(BASE_URL . "/dc-admin/faqs/");
}

$stmt = $pdo->prepare("SELECT * FROM faqs WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$faq = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$faq) {
  redirect(BASE_URL . "/dc-admin/faqs/");
}

$error = "";

if (is_post()) {
  $question = trim(post("question"));
  $answer = trim(post("answer"));
  $category = trim(post("category"));
  $sort_order = (int)post("sort_order", 0);
  $is_active = post("is_active") === "1" ? 1 : 0;

  if ($question === "" || strlen($question) < 5) {
    $error = "Question is required (min 5 characters).";
  } elseif ($answer === "" || strlen($answer) < 5) {
    $error = "Answer is required (min 5 characters).";
  }

  if (!$error) {
    $stmt = $pdo->prepare("
      UPDATE faqs
      SET question=?, answer=?, category=?, sort_order=?, is_active=?
      WHERE id=?
    ");
    $stmt->execute([$question, $answer, $category, $sort_order, $is_active, $id]);

    redirect(BASE_URL . "/dc-admin/faqs/?updated=1");
  }

  // Keep form values on error
  $faq["question"] = $question;
  $faq["answer"] = $answer;
  $faq["category"] = $category;
  $faq["sort_order"] = $sort_order;
  $faq["is_active"] = $is_active;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit FAQ | <?php echo e(SITE_NAME); ?></title>
  <style>
    body{ margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial; background:#f6f8fa; color:#1f2937; }
    .wrap{ max-width:980px; margin:0 auto; padding:26px 16px; }
    .top{ display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap; }
    h1{ margin:0; font-size:22px; }
    .muted{ margin-top:6px; color:#6b7280; font-size:14px; }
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
      margin-top:12px; padding:10px 12px; border-radius:12px;
      font-size:14px; font-weight:800;
    }
    .msg.err{ background:#fff5f5; border:1px solid #fecaca; color:#991b1b; }

    label{ display:block; font-weight:900; font-size:13px; margin:12px 0 6px; }
    input, textarea, select{
      width:100%;
      padding:10px 12px;
      border-radius:12px;
      border:1px solid #e5e7eb;
      font-size:14px;
      background:#fff;
      font-family:inherit;
    }
    textarea{ min-height:120px; resize:vertical; }

    .grid{ display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .actions{ display:flex; gap:10px; flex-wrap:wrap; margin-top:14px; }
    .btn{
      display:inline-flex; align-items:center; justify-content:center;
      padding:10px 12px; border-radius:12px;
      border:1px solid #e5e7eb; background:#fff;
      font-weight:900; cursor:pointer; text-decoration:none;
    }
    .btn-primary{ background:#2E5367; border-color:#2E5367; color:#fff; }
    .btn-primary:hover{ background:#0A7DB2; border-color:#0A7DB2; }

    @media(max-width:900px){ .grid{ grid-template-columns:1fr; } }
  </style>
</head>
<body>
  <main class="wrap">
    <div class="top">
      <div>
        <h1>Edit FAQ</h1>
        <div class="muted">Update this FAQ entry.</div>
      </div>
      <div>
        <a href="<?php echo BASE_URL; ?>/dc-admin/faqs/">← Back</a>
        &nbsp; | &nbsp;
        <a href="<?php echo BASE_URL; ?>/dc-admin/logout.php">Logout</a>
      </div>
    </div>

    <?php if ($error): ?>
      <div class="msg err"><?php echo e($error); ?></div>
    <?php endif; ?>

    <section class="card">
      <form method="POST">
        <label for="question">Question *</label>
        <input id="question" name="question" type="text" required value="<?php echo e($faq["question"]); ?>" />

        <label for="answer">Answer *</label>
        <textarea id="answer" name="answer" required><?php echo e($faq["answer"]); ?></textarea>

        <div class="grid">
          <div>
            <label for="category">Category</label>
            <input id="category" name="category" type="text" value="<?php echo e($faq["category"] ?? ""); ?>" />
          </div>

          <div>
            <label for="sort_order">Sort Order</label>
            <input id="sort_order" name="sort_order" type="number" value="<?php echo (int)($faq["sort_order"] ?? 0); ?>" />
          </div>
        </div>

        <label for="is_active">Active?</label>
        <select id="is_active" name="is_active">
          <option value="1" <?php echo ((int)$faq["is_active"] === 1) ? "selected" : ""; ?>>Yes</option>
          <option value="0" <?php echo ((int)$faq["is_active"] === 0) ? "selected" : ""; ?>>No</option>
        </select>

        <div class="actions">
          <button class="btn btn-primary" type="submit">Update FAQ</button>
          <a class="btn" href="<?php echo BASE_URL; ?>/dc-admin/faqs/">Cancel</a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>
