<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';

$successMsg = $_SESSION['success'] ?? '';
$errorMsg   = $_SESSION['error'] ?? '';
unset($_SESSION['success'], $_SESSION['error']);

$search       = trim($_GET['search'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

$whereClauses = [];
$params = [];

if ($search !== '') {
    $whereClauses[] = "(event_code LIKE :s1 OR event_title LIKE :s2 OR venue LIKE :s3 OR coordinator LIKE :s4)";
    $like = "%$search%";
    $params[':s1'] = $like;
    $params[':s2'] = $like;
    $params[':s3'] = $like;
    $params[':s4'] = $like;
}

$allowedStatuses = ['Planned', 'Ongoing', 'Completed', 'Cancelled'];
if ($statusFilter !== '' && in_array($statusFilter, $allowedStatuses, true)) {
    $whereClauses[] = "status = :status";
    $params[':status'] = $statusFilter;
}

$sql = "SELECT * FROM purok_events";
if (!empty($whereClauses)) {
    $sql .= " WHERE " . implode(" AND ", $whereClauses);
}
$sql .= " ORDER BY event_date DESC, event_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();

// Dashboard Summary Metrics (Active/Non-Cancelled Events)
$summaryStmt = $pdo->query("
    SELECT
        COUNT(*) AS total_events,
        COALESCE(SUM(allocated_budget), 0) AS total_budget,
        COALESCE(SUM(actual_expense), 0) AS total_expense
    FROM purok_events
    WHERE status != 'Cancelled'
");
$summary = $summaryStmt->fetch();
$totalBudget    = (float)$summary['total_budget'];
$totalExpense   = (float)$summary['total_expense'];
$remainingFunds = $totalBudget - $totalExpense;
$utilPercent    = $totalBudget > 0 ? round(($totalExpense / $totalBudget) * 100, 1) : 0;

$pageTitle  = "Dashboard — Purok Events & Budget Tracker";
$activePage = "dashboard";
require_once 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h1>Purok Events &amp; Budget Overview</h1>
        <p>Monitor community programs, track allocated funds, and audit actual event expenses.</p>
    </div>
    <a href="create.php" class="btn btn-primary">+ Schedule Purok Event</a>
</div>

<?php if ($successMsg): ?>
    <div class="alert alert-success">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <div><?= htmlspecialchars($successMsg) ?></div>
    </div>
<?php endif; ?>

<?php if ($errorMsg): ?>
    <div class="alert alert-error">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <div><?= htmlspecialchars($errorMsg) ?></div>
    </div>
<?php endif; ?>

<!-- KPI Summary Cards -->
<section class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon kpi-emerald">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
        </div>
        <div>
            <div class="kpi-label">Active Events</div>
            <div class="kpi-value"><?= (int)$summary['total_events'] ?></div>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon kpi-blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
        </div>
        <div>
            <div class="kpi-label">Allocated Budget</div>
            <div class="kpi-value">₱<?= number_format($totalBudget, 2) ?></div>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon kpi-amber">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
        </div>
        <div>
            <div class="kpi-label">Actual Expenses</div>
            <div class="kpi-value">₱<?= number_format($totalExpense, 2) ?></div>
        </div>
    </div>

    <div class="kpi-card">
        <div class="kpi-icon <?= $remainingFunds < 0 ? 'kpi-rose' : 'kpi-emerald' ?>">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"></path><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"></path><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"></path></svg>
        </div>
        <div>
            <div class="kpi-label">Remaining Purok Funds</div>
            <div class="kpi-value <?= $remainingFunds < 0 ? 'text-danger' : 'text-success' ?>">
                ₱<?= number_format($remainingFunds, 2) ?>
            </div>
        </div>
    </div>
</section>

<!-- Overall Budget Utilization Bar -->
<section class="utilization-card">
    <div class="util-header">
        <span>Overall Purok Budget Utilization (Active Events)</span>
        <span><?= $utilPercent ?>% Utilized (₱<?= number_format($totalExpense, 2) ?> / ₱<?= number_format($totalBudget, 2) ?>)</span>
    </div>
    <div class="progress-track">
        <?php
            $barWidth = min(100, max(0, $utilPercent));
            $barClass = $utilPercent > 100 ? 'over' : ($utilPercent >= 85 ? 'warn' : '');
        ?>
        <div class="progress-fill <?= $barClass ?>" style="width: <?= $barWidth ?>%;"></div>
    </div>
</section>

<!-- Records Table Card -->
<section class="card">
    <div class="toolbar">
        <form method="GET" action="index.php" class="filter-form">
            <div class="search-box">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" name="search" placeholder="Search event code, title, venue, or coordinator..."
                       value="<?= htmlspecialchars($search) ?>">
            </div>
            <select name="status" class="filter-select">
                <option value="">All Statuses</option>
                <?php foreach ($allowedStatuses as $st): ?>
                    <option value="<?= $st ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if ($search !== '' || $statusFilter !== ''): ?>
                <a href="index.php" class="btn btn-light">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <?php if (count($events) === 0): ?>
            <div class="empty-state">
                <p>No Purok event records match your search. Click <strong>"+ Schedule Purok Event"</strong> to add one.</p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Event Details</th>
                        <th>Schedule &amp; Venue</th>
                        <th>Coordinator</th>
                        <th class="num">Allocated (₱)</th>
                        <th class="num">Spent (₱)</th>
                        <th class="num">Balance (₱)</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $row): ?>
                        <?php
                            $alloc   = (float)$row['allocated_budget'];
                            $spent   = (float)$row['actual_expense'];
                            $balance = $alloc - $spent;
                            $rowPct  = $alloc > 0 ? min(100, ($spent / $alloc) * 100) : 0;
                        ?>
                        <tr>
                            <td><span class="code-pill"><?= htmlspecialchars($row['event_code']) ?></span></td>
                            <td>
                                <span class="event-name"><?= htmlspecialchars($row['event_title']) ?></span>
                                <span class="sub-meta"><?= htmlspecialchars($row['category']) ?></span>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars(date('M d, Y', strtotime($row['event_date']))) ?></strong>
                                <span class="sub-meta"><?= htmlspecialchars($row['venue']) ?></span>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['coordinator']) ?>
                                <span class="sub-meta"><?= htmlspecialchars($row['contact_no']) ?></span>
                            </td>
                            <td class="num"><?= number_format($alloc, 2) ?></td>
                            <td class="num">
                                <?= number_format($spent, 2) ?>
                                <div class="mini-bar">
                                    <div class="mini-bar-fill <?= $balance < 0 ? 'over' : '' ?>" style="width: <?= $rowPct ?>%;"></div>
                                </div>
                            </td>
                            <td class="num" style="font-weight:800; color:<?= $balance < 0 ? '#dc2626' : '#059669' ?>;">
                                <?= number_format($balance, 2) ?>
                            </td>
                            <td>
                                <span class="badge badge-<?= htmlspecialchars($row['status']) ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions-group">
                                    <a href="view.php?id=<?= (int)$row['event_id'] ?>" class="btn btn-icon btn-outline-view" title="View Details">View</a>
                                    <a href="edit.php?id=<?= (int)$row['event_id'] ?>" class="btn btn-icon btn-outline-edit" title="Edit Record">Edit</a>
                                    <form method="POST" action="delete.php" class="delete-form"
                                          data-title="<?= htmlspecialchars($row['event_title']) ?>">
                                        <input type="hidden" name="event_id" value="<?= (int)$row['event_id'] ?>">
                                        <button type="submit" class="btn btn-icon btn-outline-del" title="Delete Record">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
