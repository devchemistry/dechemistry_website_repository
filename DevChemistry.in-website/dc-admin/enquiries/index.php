<?php
require_once __DIR__ . "/../../includes/config.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/db.php";
require_once __DIR__ . "/../../includes/helpers.php";

require_admin();
$pdo = db();

// ---------- ACTIONS (POST) ----------
if (is_post()) {
  $action = post("action");

  // Update Status
  if ($action === "update_status") {
    $id = (int) post("id");
    $status = post("status");

    $allowed = ["new", "contacted", "converted", "closed"];
    if ($id > 0 && in_array($status, $allowed, true)) {
      $stmt = $pdo->prepare("UPDATE enquiries SET status=? WHERE id=?");
      $stmt->execute([$status, $id]);
    }

    redirect(BASE_URL . "/dc-admin/enquiries/");
  }

}
// ---------- FILTERS ----------
$filter = get("status", "all");
$allowedFilters = ["all", "new", "contacted", "converted", "closed"];
if (!in_array($filter, $allowedFilters, true)) {
  $filter = "all";
}

$sql = "SELECT * FROM enquiries";
$params = [];

if ($filter !== "all") {
  $sql .= " WHERE status = ?";
  $params[] = $filter;
}

$sql .= " ORDER BY id DESC LIMIT 300";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$enquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);

function status_badge_class($status) {
  if ($status === "new") return "badge-new";
  if ($status === "contacted") return "badge-contacted";
  if ($status === "converted") return "badge-converted";
  if ($status === "closed") return "badge-closed";
  return "badge-default";
}

function wa_link($phone, $name) {
  $phone = preg_replace('/\D+/', '', $phone);
  if (strlen($phone) === 10) $phone = "91" . $phone;

  $msg = "Hi " . $name . ",\n\nThank you for your enquiry at DEV CHEMISTRY.\nWe received your request and will guide you with the right batch/course.\n\n- DEV CHEMISTRY";
  $msg = rawurlencode($msg);

  return "https://wa.me/" . $phone . "?text=" . $msg;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Enquiries | <?php echo e(SITE_NAME); ?></title>

  <style>
    body{ margin:0; font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial; background:#f6f8fa; color:#1f2937; }
    .wrap{ max-width:1200px; margin:0 auto; padding:26px 16px; }
    .top{ display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
    h1{ margin:0; font-size:22px; }
    .muted{ color:#6b7280; font-size:14px; margin-top:6px; }
    a{ color:#0A7DB2; text-decoration:none; font-weight:700; }
    a:hover{ text-decoration:underline; }

    .bar{ margin-top:14px; display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
    .chip{
      display:inline-flex; align-items:center; gap:8px;
      padding:8px 12px; border-radius:999px;
      background:#fff; border:1px solid #e5e7eb;
      font-weight:800; font-size:13px; color:#2E5367;
    }
    .chip.active{ border-color:#0A7DB2; color:#0A7DB2; }

    .table-wrap{
      margin-top:14px;
      background:#fff;
      border:1px solid #e5e7eb;
      border-radius:14px;
      overflow:hidden;
      box-shadow:0 10px 25px rgba(0,0,0,0.05);
    }

    table{ width:100%; border-collapse:collapse; }
    th, td{ padding:12px 12px; border-bottom:1px solid #f1f5f9; text-align:left; vertical-align:top; }
    th{ font-size:12px; text-transform:uppercase; letter-spacing:.5px; color:#6b7280; background:#fbfdff; }
    td{ font-size:14px; }
    .small{ font-size:12px; color:#6b7280; }

    .badge{
      display:inline-block;
      padding:6px 10px;
      border-radius:999px;
      font-weight:900;
      font-size:12px;
      border:1px solid #e5e7eb;
      background:#fff;
    }
    .badge-new{ color:#b45309; border-color:#fed7aa; background:#fff7ed; }
    .badge-contacted{ color:#1d4ed8; border-color:#bfdbfe; background:#eff6ff; }
    .badge-converted{ color:#047857; border-color:#a7f3d0; background:#ecfdf5; }
    .badge-closed{ color:#6b7280; border-color:#e5e7eb; background:#f9fafb; }

    .actions{ display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
    .btn{
      display:inline-flex; align-items:center; justify-content:center;
      padding:8px 10px;
      border-radius:10px;
      border:1px solid #e5e7eb;
      background:#fff;
      font-weight:800;
      font-size:13px;
      cursor:pointer;
      text-decoration:none;
    }
    .btn:hover{ border-color:#0A7DB2; color:#0A7DB2; }
    .btn-primary{ background:#2E5367; color:#fff; border-color:#2E5367; }
    .btn-primary:hover{ background:#0A7DB2; border-color:#0A7DB2; color:#fff; }
    .btn-danger{ border-color:#fecaca; background:#fff5f5; color:#991b1b; }
    .btn-danger:hover{ border-color:#ef4444; color:#ef4444; }

    select{
      padding:8px 10px;
      border-radius:10px;
      border:1px solid #e5e7eb;
      font-weight:700;
      font-size:13px;
      background:#fff;
      cursor:pointer;
    }

    .msg{
      max-width:420px;
      white-space:pre-wrap;
      word-break:break-word;
    }

    @media(max-width:900px){
      th:nth-child(4), td:nth-child(4){ display:none; } /* hide message column on mobile */
      .msg{ max-width:100%; }
    }
  </style>
</head>

<body>
  <main class="wrap">
    <div class="top">
      <div>
        <h1>Manage Enquiries</h1>
        <div class="muted">Latest enquiries from your Contact form.</div>
      </div>
      <div>
        <a href="<?php echo BASE_URL; ?>/dc-admin/">← Dashboard</a>
        &nbsp; | &nbsp;
        <a href="<?php echo BASE_URL; ?>/dc-admin/logout.php">Logout</a>
      </div>
    </div>

    <!-- FILTER BAR -->
    <div class="bar" aria-label="Filters">
      <?php
        $filters = [
          "all" => "All",
          "new" => "New",
          "contacted" => "Contacted",
          "converted" => "Converted",
          "closed" => "Closed"
        ];
      ?>
      <?php foreach ($filters as $key => $label): ?>
        <a class="chip <?php echo ($filter === $key) ? "active" : ""; ?>"
           href="<?php echo BASE_URL; ?>/dc-admin/enquiries/?status=<?php echo e($key); ?>">
          <?php echo e($label); ?>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Parent / Student</th>
            <th>Course</th>
            <th>Message</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
          <?php if (!$enquiries): ?>
            <tr>
              <td colspan="6" class="small">No enquiries found.</td>
            </tr>
          <?php endif; ?>

          <?php foreach ($enquiries as $enq): ?>
            <tr>
              <td><strong>#<?php echo (int)$enq["id"]; ?></strong></td>

              <td>
                <div><strong><?php echo e($enq["name"]); ?></strong></div>
                <div class="small">
                  📞 <?php echo e($enq["phone"]); ?>
                </div>
                <div class="small">
                  🕒 <?php echo e($enq["created_at"] ?? ""); ?>
                </div>
              </td>

              <td><?php echo e($enq["course"]); ?></td>

              <td class="msg"><?php echo e($enq["message"]); ?></td>

              <td>
                <span class="badge <?php echo status_badge_class($enq["status"]); ?>">
                  <?php echo strtoupper(e($enq["status"])); ?>
                </span>

                <form method="POST" style="margin-top:8px;">
                  <input type="hidden" name="action" value="update_status" />
                  <input type="hidden" name="id" value="<?php echo (int)$enq["id"]; ?>" />

                  <select name="status" onchange="this.form.submit()">
                    <?php
                      $st = $enq["status"];
                      $options = ["new"=>"New","contacted"=>"Contacted","converted"=>"Converted","closed"=>"Closed"];
                      foreach ($options as $val=>$lab){
                        $sel = ($st === $val) ? "selected" : "";
                        echo "<option value='".e($val)."' $sel>".e($lab)."</option>";
                      }
                    ?>
                  </select>
                </form>
              </td>

              <td>
                <div class="actions">
                  <a class="btn"
                     href="tel:<?php echo e($enq["phone"]); ?>">
                    Call
                  </a>

                  <a class="btn btn-primary"
                     target="_blank"
                     href="<?php echo e(wa_link($enq["phone"], $enq["name"])); ?>">
                    WhatsApp
                  </a>

                </div>
              </td>

            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </main>
</body>
</html>
