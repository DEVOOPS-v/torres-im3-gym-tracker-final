<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';

// Fetch members and plans for dropdowns
$members = $pdo->query("SELECT id, first_name, last_name FROM members WHERE status='active' ORDER BY first_name")->fetchAll();
$plans = $pdo->query("SELECT id, plan_name, duration_months FROM membership_plans ORDER BY plan_name")->fetchAll();

// Handle delete
if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM subscriptions WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: subscriptions.php?msg=deleted');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start_date = $_POST['start_date'];
    $plan_id = $_POST['plan_id'];

    $stmt = $pdo->prepare("SELECT duration_months FROM membership_plans WHERE id = :id");
    $stmt->execute([':id' => $plan_id]);
    $plan = $stmt->fetch();
    $duration = $plan['duration_months'];
    $end_date = date('Y-m-d', strtotime("+$duration months", strtotime($start_date)));

    $data = [
        ':member_id' => $_POST['member_id'],
        ':plan_id' => $plan_id,
        ':start_date' => $start_date,
        ':end_date' => $end_date,
        ':status' => $_POST['status'],
        ':payment_status' => $_POST['payment_status']
    ];

    if ($action === 'edit' && $id) {
        $sql = "UPDATE subscriptions SET 
                member_id = :member_id, plan_id = :plan_id, start_date = :start_date,
                end_date = :end_date, status = :status, payment_status = :payment_status
                WHERE id = :id";
        $data[':id'] = $id;
    } else {
        $sql = "INSERT INTO subscriptions (member_id, plan_id, start_date, end_date, status, payment_status)
                VALUES (:member_id, :plan_id, :start_date, :end_date, :status, :payment_status)";
    }

    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($data)) {
        header('Location: subscriptions.php?msg=success');
        exit;
    } else {
        $message = '<div class="alert alert-danger">Error saving subscription.</div>';
    }
}

require_once 'includes/header.php';
?>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link
    href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:italic,regular&family=Poppins:wght@200;300;400;500;600&display=swap"
    rel="stylesheet">

<style>
    body {
        background-color: #f9f8f6;
        font-family: 'Poppins', sans-serif;
        color: #1a1a1a;
    }

    .font-serif {
        font-family: 'DM Serif Display', serif;
    }

    /* Table Styling */
    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 12px;
    }

    .custom-table th {
        text-transform: uppercase;
        font-size: 10px;
        letter-spacing: 0.2em;
        color: #94a3b8;
        padding: 0 24px;
        font-weight: 600;
    }

    .custom-table tr td {
        background: white;
        padding: 20px 24px;
        border: 1px solid rgba(0, 0, 0, 0.02);
        font-size: 13px;
    }

    .custom-table tr td:first-child {
        border-radius: 1.5rem 0 0 1.5rem;
    }

    .custom-table tr td:last-child {
        border-radius: 0 1.5rem 1.5rem 0;
    }

    /* Badges */
    .badge {
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .badge-active {
        background: #ecfdf5;
        color: #10b981;
    }

    .badge-expired {
        background: #fef2f2;
        color: #ef4444;
    }

    .badge-pending {
        background: #fffbeb;
        color: #f59e0b;
    }

    /* Form UI */
    .input-field {
        width: 100%;
        padding: 14px 20px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #fff;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        margin-top: 6px;
        transition: border-color 0.3s ease;
    }

    .input-field:focus {
        border-color: #1a1a1a;
        outline: none;
    }

    .label-caps {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.15em;
        font-weight: 600;
        color: #64748b;
    }
</style>

<main class="max-w-7xl mx-auto px-8 py-12">

    <header class="flex flex-col md:flex-row justify-between items-end mb-12" data-aos="fade-down">
        <div>
            <nav class="flex items-center gap-4 mb-4 text-[10px] uppercase tracking-[0.3em] text-slate-400">
                <span>Revenue</span>
                <span class="w-8 h-[1px] bg-slate-200"></span>
                <span>Lifecycle Management</span>
            </nav>
            <h2 class="text-5xl font-serif">Subscriptions.</h2>
        </div>
        <?php if ($action === 'list'): ?>
            <a href="?action=add"
                class="px-8 py-4 bg-slate-900 text-white rounded-full text-[11px] uppercase tracking-widest hover:scale-105 transition-transform">
                Enroll Member
            </a>
        <?php else: ?>
            <a href="subscriptions.php"
                class="px-8 py-4 border border-slate-200 text-slate-500 rounded-full text-[11px] uppercase tracking-widest">
                Cancel / Return
            </a>
        <?php endif; ?>
    </header>

    <?php if (isset($_GET['msg'])): ?>
        <div class="mb-8 p-5 bg-white border-l-4 border-slate-900 rounded-r-2xl shadow-sm text-sm" data-aos="fade-right">
            System notification: Subscription ledger updated successfully.
        </div>
    <?php endif; ?>

    <?php if ($action === 'list'):
        $sql = "SELECT s.*, m.first_name, m.last_name, p.plan_name 
                FROM subscriptions s
                JOIN members m ON s.member_id = m.id
                JOIN membership_plans p ON s.plan_id = p.id
                ORDER BY s.id DESC";
        $subscriptions = $pdo->query($sql)->fetchAll();
    ?>
        <div class="table-responsive" data-aos="fade-up">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Ident</th>
                        <th>Member Name</th>
                        <th>Tier</th>
                        <th>Cycle Start</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subscriptions as $row): ?>
                        <tr>
                            <td class="font-medium">#<?= $row['id'] ?></td>
                            <td class="font-semibold text-slate-900">
                                <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?>
                            </td>
                            <td><?= htmlspecialchars($row['plan_name']) ?></td>
                            <td class="text-slate-500"><?= $row['start_date'] ?></td>
                            <td class="text-slate-500"><?= $row['end_date'] ?></td>
                            <td>
                                <span class="badge badge-<?= $row['status'] == 'active' ? 'active' : 'expired' ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td>
                                <span
                                    class="text-[10px] uppercase font-bold <?= $row['payment_status'] == 'paid' ? 'text-emerald-500' : 'text-amber-500' ?>">
                                    <?= $row['payment_status'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="flex gap-4">
                                    <a href="?action=edit&id=<?= $row['id'] ?>"
                                        class="hover:text-slate-900 text-slate-400 transition-colors">Edit</a>
                                    <a href="?action=delete&id=<?= $row['id'] ?>" class="text-red-300 hover:text-red-500"
                                        onclick="return confirm('Delete this subscription?')">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php else:
        $subscription = null;
        if ($action === 'edit' && $id) {
            $stmt = $pdo->prepare("SELECT * FROM subscriptions WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $subscription = $stmt->fetch();
        }
    ?>
        <div class="max-w-xl mx-auto bg-white p-12 rounded-[3rem] shadow-sm border border-slate-50" data-aos="zoom-in">
            <h3 class="text-2xl font-serif mb-8 text-center"><?= $action === 'add' ? 'New Enrollment' : 'Modify Access' ?>
            </h3>
            <?= $message ?>
            <form method="POST" class="space-y-6">
                <div>
                    <label class="label-caps">Select Active Member</label>
                    <select name="member_id" class="input-field" required>
                        <option value="">Choose...</option>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= $m['id'] ?>"
                                <?= ($subscription['member_id'] ?? '') == $m['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['first_name'] . ' ' . $m['last_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="label-caps">Assigned Tier Plan</label>
                    <select name="plan_id" class="input-field" required>
                        <option value="">Choose...</option>
                        <?php foreach ($plans as $p): ?>
                            <option value="<?= $p['id'] ?>"
                                <?= ($subscription['plan_id'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['plan_name']) ?> (<?= $p['duration_months'] ?> months)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="label-caps">Activation Date</label>
                    <input type="date" name="start_date" class="input-field"
                        value="<?= $subscription['start_date'] ?? date('Y-m-d') ?>" required>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="label-caps">Access Status</label>
                        <select name="status" class="input-field">
                            <option value="active" <?= ($subscription['status'] ?? '') == 'active' ? 'selected' : '' ?>>
                                Active</option>
                            <option value="expired" <?= ($subscription['status'] ?? '') == 'expired' ? 'selected' : '' ?>>
                                Expired</option>
                            <option value="cancelled"
                                <?= ($subscription['status'] ?? '') == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <label class="label-caps">Financial Status</label>
                        <select name="payment_status" class="input-field">
                            <option value="paid" <?= ($subscription['payment_status'] ?? '') == 'paid' ? 'selected' : '' ?>>
                                Paid</option>
                            <option value="pending"
                                <?= ($subscription['payment_status'] ?? '') == 'pending' ? 'selected' : '' ?>>Pending
                            </option>
                            <option value="failed"
                                <?= ($subscription['payment_status'] ?? '') == 'failed' ? 'selected' : '' ?>>Failed</option>
                        </select>
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-5 bg-slate-900 text-white rounded-2xl text-[11px] uppercase tracking-[0.2em] font-bold hover:bg-slate-800 transition-all mt-4">
                    Commit Changes
                </button>
            </form>
        </div>
    <?php endif; ?>
</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        easing: 'ease-out-expo'
    });
</script>

<?php require_once 'includes/footer.php'; ?>