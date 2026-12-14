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

$errors = [];
$categories = ['Community Service', 'Sports & Youth', 'Outreach & Charity', 'Health & Wellness', 'Fiesta & Cultural', 'Disaster Preparedness'];
$statuses   = ['Planned', 'Ongoing', 'Completed', 'Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event['event_code']       = trim($_POST['event_code'] ?? '');
    $event['event_title']      = trim($_POST['event_title'] ?? '');
    $event['category']         = trim($_POST['category'] ?? '');
    $event['event_date']       = trim($_POST['event_date'] ?? '');
    $event['venue']            = trim($_POST['venue'] ?? '');
    $event['coordinator']      = trim($_POST['coordinator'] ?? '');
    $event['contact_no']       = trim($_POST['contact_no'] ?? '');
    $event['allocated_budget'] = trim($_POST['allocated_budget'] ?? '');
    $event['actual_expense']   = trim($_POST['actual_expense'] ?? '');
    $event['status']           = trim($_POST['status'] ?? '');
    $event['remarks']          = trim($_POST['remarks'] ?? '');

    if ($event['event_code'] === '' || strlen($event['event_code']) > 30) {
        $errors[] = "Event Code is required and must not exceed 30 characters.";
    }
    if ($event['event_title'] === '' || strlen($event['event_title']) > 150) {
        $errors[] = "Event Title is required and must not exceed 150 characters.";
    }
    if (!in_array($event['category'], $categories, true)) {
        $errors[] = "Please select a valid event category.";
    }
    $dateCheck = DateTime::createFromFormat('Y-m-d', $event['event_date']);
    if (!$dateCheck || $dateCheck->format('Y-m-d') !== $event['event_date']) {
        $errors[] = "A valid Event Date (YYYY-MM-DD) is required.";
    }
    if ($event['venue'] === '' || strlen($event['venue']) > 120) {
        $errors[] = "Venue is required and must not exceed 120 characters.";
    }
    if ($event['coordinator'] === '' || strlen($event['coordinator']) > 100) {
        $errors[] = "Coordinator name is required and must not exceed 100 characters.";
    }
    if ($event['contact_no'] === '' || !preg_match('/^[0-9+\-\s]{7,20}$/', $event['contact_no'])) {
        $errors[] = "A valid Coordinator Contact Number (7-20 digits) is required.";
    }
    if (!is_numeric($event['allocated_budget']) || (float)$event['allocated_budget'] < 0 || (float)$event['allocated_budget'] > 99999999.99) {
        $errors[] = "Allocated Budget must be a valid non-negative number.";
    }
    if (!is_numeric($event['actual_expense']) || (float)$event['actual_expense'] < 0 || (float)$event['actual_expense'] > 99999999.99) {
        $errors[] = "Actual Expense must be a valid non-negative number.";
    }
    if (!in_array($event['status'], $statuses, true)) {
        $errors[] = "Please select a valid event status.";
    }

    if (empty($errors)) {
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM purok_events WHERE event_code = :code AND event_id != :id");
        $checkStmt->execute([':code' => $event['event_code'], ':id' => $id]);
        if ((int)$checkStmt->fetchColumn() > 0) {
            $errors[] = "Event Code '" . $event['event_code'] . "' is already assigned to another event.";
        }
    }

    if (empty($errors)) {
        $sql = "UPDATE purok_events SET
            event_code = :code,
            event_title = :title,
            category = :cat,
            event_date = :edate,
            venue = :venue,
            coordinator = :coord,
            contact_no = :contact,
            allocated_budget = :budget,
            actual_expense = :expense,
            status = :status,
            remarks = :remarks
            WHERE event_id = :id";
        $updStmt = $pdo->prepare($sql);
        $updStmt->execute([
            ':code'    => $event['event_code'],
            ':title'   => $event['event_title'],
            ':cat'     => $event['category'],
            ':edate'   => $event['event_date'],
            ':venue'   => $event['venue'],
            ':coord'   => $event['coordinator'],
            ':contact' => $event['contact_no'],
            ':budget'  => number_format((float)$event['allocated_budget'], 2, '.', ''),
            ':expense' => number_format((float)$event['actual_expense'], 2, '.', ''),
            ':status'  => $event['status'],
            ':remarks' => $event['remarks'],
            ':id'      => $id
        ]);

        $_SESSION['success'] = "Purok event '{$event['event_title']}' was updated successfully!";
        header("Location: index.php");
        exit;
    }
}

$pageTitle  = "Edit Event — Purok Events & Budget Tracker";
$activePage = "edit";
require_once 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Edit Purok Event (<?= htmlspecialchars($event['event_code']) ?>)</h1>
        <p>Update event schedule, status, or log actual expenses incurred.</p>
    </div>
    <a href="index.php" class="btn btn-light">&larr; Back to Event List</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <div>
            <strong>Please correct the following errors:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<section class="card">
    <h2 class="form-section-title">Update Event &amp; Financial Details</h2>

    <form method="POST" action="edit.php?id=<?= (int)$id ?>" novalidate>
        <div class="form-grid">
            <div class="form-group">
                <label for="event_code">Event Code <span class="req">*</span></label>
                <input type="text" id="event_code" name="event_code" maxlength="30" required
                       value="<?= htmlspecialchars($event['event_code']) ?>">
            </div>

            <div class="form-group">
                <label for="category">Category <span class="req">*</span></label>
                <select id="category" name="category" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat ?>" <?= $event['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group full">
                <label for="event_title">Event Title <span class="req">*</span></label>
                <input type="text" id="event_title" name="event_title" maxlength="150" required
                       value="<?= htmlspecialchars($event['event_title']) ?>">
            </div>

            <div class="form-group">
                <label for="event_date">Event Date <span class="req">*</span></label>
                <input type="date" id="event_date" name="event_date" required value="<?= htmlspecialchars($event['event_date']) ?>">
            </div>

            <div class="form-group">
                <label for="venue">Venue <span class="req">*</span></label>
                <input type="text" id="venue" name="venue" maxlength="120" required
                       value="<?= htmlspecialchars($event['venue']) ?>">
            </div>

            <div class="form-group">
                <label for="coordinator">Coordinator Name <span class="req">*</span></label>
                <input type="text" id="coordinator" name="coordinator" maxlength="100" required
                       value="<?= htmlspecialchars($event['coordinator']) ?>">
            </div>

            <div class="form-group">
                <label for="contact_no">Coordinator Contact No. <span class="req">*</span></label>
                <input type="text" id="contact_no" name="contact_no" maxlength="20" required
                       value="<?= htmlspecialchars($event['contact_no']) ?>">
            </div>

            <div class="form-group">
                <label for="allocated_budget">Allocated Budget (₱) <span class="req">*</span></label>
                <input type="number" id="allocated_budget" name="allocated_budget" step="0.01" min="0" required
                       value="<?= htmlspecialchars($event['allocated_budget']) ?>">
            </div>

            <div class="form-group">
                <label for="actual_expense">Actual Expense (₱) <span class="req">*</span></label>
                <input type="number" id="actual_expense" name="actual_expense" step="0.01" min="0" required
                       value="<?= htmlspecialchars($event['actual_expense']) ?>">
            </div>

            <div class="form-group">
                <label for="status">Event Status <span class="req">*</span></label>
                <select id="status" name="status" required>
                    <?php foreach ($statuses as $st): ?>
                        <option value="<?= $st ?>" <?= $event['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group full">
                <label for="remarks">Budget Breakdown / Remarks</label>
                <textarea id="remarks" name="remarks" rows="3"><?= htmlspecialchars($event['remarks'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="live-budget-box">
            <div>
                <div class="lbl">Live Estimated Remaining Budget</div>
                <small id="live_utilization" style="color:#475569;">(0.0% of budget spent)</small>
            </div>
            <div id="live_balance" class="val">₱0.00</div>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-primary">Update Purok Event</button>
            <a href="index.php" class="btn btn-light">Cancel</a>
        </div>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>
