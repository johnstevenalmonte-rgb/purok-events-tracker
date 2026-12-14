<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    $_SESSION['error'] = "Invalid event ID specified.";
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM purok_events WHERE event_id = :id");
$stmt->execute([':id' => $id]);
$event = $stmt->fetch();

if (!$event) {
    $_SESSION['error'] = "Purok event record not found.";
    header("Location: index.php");
    exit;
}

$alloc   = (float)$event['allocated_budget'];
$spent   = (float)$event['actual_expense'];
$balance = $alloc - $spent;
$pct     = $alloc > 0 ? round(($spent / $alloc) * 100, 1) : 0;

$pageTitle  = "Event Details — Purok Events & Budget Tracker";
$activePage = "view";
require_once 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Event &amp; Budget Details</h1>
        <p>Complete record breakdown for financial audit and community reporting.</p>
    </div>
    <a href="index.php" class="btn btn-light">&larr; Back to Event List</a>
</div>

<section class="card">
    <div class="detail-hero">
        <div>
            <span class="code-pill" style="margin-bottom:0.45rem;"><?= htmlspecialchars($event['event_code']) ?></span>
            <h2 style="font-size:1.45rem; font-weight:800;"><?= htmlspecialchars($event['event_title']) ?></h2>
        </div>
        <span class="badge badge-<?= htmlspecialchars($event['status']) ?>" style="font-size:0.88rem; padding:0.35rem 0.9rem;">
            <?= htmlspecialchars($event['status']) ?>
        </span>
    </div>

    <div class="detail-grid">
        <div class="detail-box">
            <div class="lbl">Event Category</div>
            <div class="val"><?= htmlspecialchars($event['category']) ?></div>
        </div>
        <div class="detail-box">
            <div class="lbl">Scheduled Date</div>
            <div class="val"><?= htmlspecialchars(date('F d, Y', strtotime($event['event_date']))) ?></div>
        </div>
        <div class="detail-box">
            <div class="lbl">Event Venue</div>
            <div class="val"><?= htmlspecialchars($event['venue']) ?></div>
        </div>
        <div class="detail-box">
            <div class="lbl">Coordinator &amp; Contact</div>
            <div class="val"><?= htmlspecialchars($event['coordinator']) ?> &bull; <?= htmlspecialchars($event['contact_no']) ?></div>
        </div>
        <div class="detail-box">
            <div class="lbl">Allocated Budget</div>
            <div class="val">₱<?= number_format($alloc, 2) ?></div>
        </div>
        <div class="detail-box">
            <div class="lbl">Actual Expense (<?= $pct ?>% Used)</div>
            <div class="val">₱<?= number_format($spent, 2) ?></div>
        </div>
        <div class="detail-box">
            <div class="lbl">Remaining Balance / Variance</div>
            <div class="val" style="color:<?= $balance < 0 ? '#dc2626' : '#059669' ?>;">
                ₱<?= number_format($balance, 2) ?> <?= $balance < 0 ? '(Over Budget)' : '' ?>
            </div>
        </div>
        <div class="detail-box">
            <div class="lbl">Date Encoded</div>
            <div class="val"><?= htmlspecialchars(date('M d, Y h:i A', strtotime($event['created_at']))) ?></div>
        </div>
        <div class="detail-box" style="grid-column: 1 / -1;">
            <div class="lbl">Budget Breakdown / Remarks</div>
            <div class="val" style="font-weight:500; line-height:1.6;">
                <?= ($event['remarks'] !== null && trim($event['remarks']) !== '')
                    ? nl2br(htmlspecialchars($event['remarks']))
                    : '<span style="color:#64748b;font-style:italic;">No additional remarks recorded.</span>' ?>
            </div>
        </div>
    </div>

    <div class="form-footer">
        <a href="edit.php?id=<?= (int)$event['event_id'] ?>" class="btn btn-primary">Edit Event Record</a>
        <form method="POST" action="delete.php" class="delete-form"
              data-title="<?= htmlspecialchars($event['event_title']) ?>">
            <input type="hidden" name="event_id" value="<?= (int)$event['event_id'] ?>">
            <button type="submit" class="btn btn-danger">Delete Event</button>
        </form>
        <a href="index.php" class="btn btn-light">Back to List</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
