<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';

$errors = [];
$old = [
    'event_code'       => '',
    'event_title'      => '',
    'category'         => 'Community Service',
    'event_date'       => date('Y-m-d'),
    'venue'            => '',
    'coordinator'      => '',
    'contact_no'       => '',
    'allocated_budget' => '0.00',
    'actual_expense'   => '0.00',
    'status'           => 'Planned',
    'remarks'          => ''
];

$categories = ['Community Service', 'Sports & Youth', 'Outreach & Charity', 'Health & Wellness', 'Fiesta & Cultural', 'Disaster Preparedness'];
$statuses   = ['Planned', 'Ongoing', 'Completed', 'Cancelled'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $val) {
        $old[$key] = trim($_POST[$key] ?? '');
    }

    if ($old['event_code'] === '' || strlen($old['event_code']) > 30) {
        $errors[] = "Event Code is required and must not exceed 30 characters.";
    }
    if ($old['event_title'] === '' || strlen($old['event_title']) > 150) {
        $errors[] = "Event Title is required and must not exceed 150 characters.";
    }
    if (!in_array($old['category'], $categories, true)) {
        $errors[] = "Please select a valid event category.";
    }
    $dateCheck = DateTime::createFromFormat('Y-m-d', $old['event_date']);
    if (!$dateCheck || $dateCheck->format('Y-m-d') !== $old['event_date']) {
        $errors[] = "A valid Event Date (YYYY-MM-DD) is required.";
    }
    if ($old['venue'] === '' || strlen($old['venue']) > 120) {
        $errors[] = "Venue is required and must not exceed 120 characters.";
    }
    if ($old['coordinator'] === '' || strlen($old['coordinator']) > 100) {
        $errors[] = "Coordinator name is required and must not exceed 100 characters.";
    }
    if ($old['contact_no'] === '' || !preg_match('/^[0-9+\-\s]{7,20}$/', $old['contact_no'])) {
        $errors[] = "A valid Coordinator Contact Number (7-20 digits) is required.";
    }
    if (!is_numeric($old['allocated_budget']) || (float)$old['allocated_budget'] < 0 || (float)$old['allocated_budget'] > 99999999.99) {
        $errors[] = "Allocated Budget must be a valid non-negative number.";
    }
    if (!is_numeric($old['actual_expense']) || (float)$old['actual_expense'] < 0 || (float)$old['actual_expense'] > 99999999.99) {
        $errors[] = "Actual Expense must be a valid non-negative number.";
    }
    if (!in_array($old['status'], $statuses, true)) {
        $errors[] = "Please select a valid event status.";
    }

    // Uniqueness validation on event_code
    if (empty($errors)) {
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM purok_events WHERE event_code = :code");
        $checkStmt->execute([':code' => $old['event_code']]);
        if ((int)$checkStmt->fetchColumn() > 0) {
            $errors[] = "Event Code '" . $old['event_code'] . "' already exists. Please use a unique code.";
        }
    }

    if (empty($errors)) {
        $sql = "INSERT INTO purok_events
            (event_code, event_title, category, event_date, venue, coordinator, contact_no, allocated_budget, actual_expense, status, remarks)
            VALUES (:code, :title, :cat, :edate, :venue, :coord, :contact, :budget, :expense, :status, :remarks)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':code'    => $old['event_code'],
            ':title'   => $old['event_title'],
            ':cat'     => $old['category'],
            ':edate'   => $old['event_date'],
            ':venue'   => $old['venue'],
            ':coord'   => $old['coordinator'],
            ':contact' => $old['contact_no'],
            ':budget'  => number_format((float)$old['allocated_budget'], 2, '.', ''),
            ':expense' => number_format((float)$old['actual_expense'], 2, '.', ''),
            ':status'  => $old['status'],
            ':remarks' => $old['remarks']
        ]);

        $_SESSION['success'] = "Purok event '{$old['event_title']}' was added successfully!";
        header("Location: index.php");
        exit;
    }
}

$pageTitle  = "Schedule New Event — Purok Events & Budget Tracker";
$activePage = "create";
require_once 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Schedule New Purok Event</h1>
        <p>Create an event record and assign its approved Purok budget allocation.</p>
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
    <h2 class="form-section-title">Event Information &amp; Budget Allocation</h2>

    <form method="POST" action="create.php" novalidate>
        <div class="form-grid">
            <div class="form-group">
                <label for="event_code">Event Code <span class="req">*</span></label>
                <input type="text" id="event_code" name="event_code" maxlength="30" required
                       placeholder="e.g., EVT-2026-005" value="<?= htmlspecialchars($old['event_code']) ?>">
            </div>

            <div class="form-group">
                <label for="category">Category <span class="req">*</span></label>
                <select id="category" name="category" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat ?>" <?= $old['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group full">
                <label for="event_title">Event Title <span class="req">*</span></label>
                <input type="text" id="event_title" name="event_title" maxlength="150" required
                       placeholder="e.g., Purok 2 Dengue Fogging &amp; Clean-Up" value="<?= htmlspecialchars($old['event_title']) ?>">
            </div>

            <div class="form-group">
                <label for="event_date">Event Date <span class="req">*</span></label>
                <input type="date" id="event_date" name="event_date" required value="<?= htmlspecialchars($old['event_date']) ?>">
            </div>

            <div class="form-group">
                <label for="venue">Venue <span class="req">*</span></label>
                <input type="text" id="venue" name="venue" maxlength="120" required
                       placeholder="e.g., Purok Covered Court" value="<?= htmlspecialchars($old['venue']) ?>">
            </div>

            <div class="form-group">
                <label for="coordinator">Coordinator Name <span class="req">*</span></label>
                <input type="text" id="coordinator" name="coordinator" maxlength="100" required
                       placeholder="e.g., Kagawad Maria Santos" value="<?= htmlspecialchars($old['coordinator']) ?>">
            </div>

            <div class="form-group">
                <label for="contact_no">Coordinator Contact No. <span class="req">*</span></label>
                <input type="text" id="contact_no" name="contact_no" maxlength="20" required
                       placeholder="e.g., 09171234567" value="<?= htmlspecialchars($old['contact_no']) ?>">
            </div>

            <div class="form-group">
                <label for="allocated_budget">Allocated Budget (₱) <span class="req">*</span></label>
                <input type="number" id="allocated_budget" name="allocated_budget" step="0.01" min="0" required
                       value="<?= htmlspecialchars($old['allocated_budget']) ?>">
            </div>

            <div class="form-group">
                <label for="actual_expense">Actual Expense (₱) <span class="req">*</span></label>
                <input type="number" id="actual_expense" name="actual_expense" step="0.01" min="0" required
                       value="<?= htmlspecialchars($old['actual_expense']) ?>">
            </div>

            <div class="form-group">
                <label for="status">Event Status <span class="req">*</span></label>
                <select id="status" name="status" required>
                    <?php foreach ($statuses as $st): ?>
                        <option value="<?= $st ?>" <?= $old['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group full">
                <label for="remarks">Budget Breakdown / Remarks</label>
                <textarea id="remarks" name="remarks" rows="3"
                          placeholder="List item breakdowns, official receipts, or sponsor notes..."><?= htmlspecialchars($old['remarks']) ?></textarea>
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
            <button type="submit" class="btn btn-primary">Save Purok Event</button>
            <a href="index.php" class="btn btn-light">Cancel</a>
        </div>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>
