<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';

// Fetch active members for dropdown
$members = $pdo->query("SELECT id, first_name, last_name FROM members WHERE status='active' ORDER BY first_name")->fetchAll();

// Handle delete
if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM attendance WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: attendance.php?msg=deleted');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $check_out = !empty($_POST['check_out_time']) ? $_POST['check_out_time'] : null;

    $data = [
        ':member_id' => $_POST['member_id'],
        ':check_in_time' => $_POST['check_in_time'],
        ':check_out_time' => $check_out
    ];

    if ($action === 'edit' && $id) {
        $sql = "UPDATE attendance SET 
                member_id = :member_id, check_in_time = :check_in_time, check_out_time = :check_out_time
                WHERE id = :id";
        $data[':id'] = $id;
    } else {
        $sql = "INSERT INTO attendance (member_id, check_in_time, check_out_time)
                VALUES (:member_id, :check_in_time, :check_out_time)";
    }

    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($data)) {
        header('Location: attendance.php?msg=success');
        exit;
    } else {
        $message = '<div class="bg-red-50 text-red-700 p-4 rounded-xl mb-6 border border-red-100">Error saving attendance record.</div>';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Poppins:wght@300;400;500;600&display=swap"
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

    <?php if (isset($_GET['msg'])): ?>
        <div class="mb-8 p-5 bg-white border-l-4 border-slate-900 rounded-r-2xl shadow-sm text-sm" data-aos="fade-right">
            System notification:
            <?= $_GET['msg'] === 'deleted' ? 'Attendance record removed.' : 'Ledger updated successfully.' ?>
        </div>
    <?php endif; ?>

    <?php if ($action === 'list'):
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $countStmt = $pdo->query("SELECT COUNT(*) FROM attendance");
        $total = $countStmt->fetchColumn();
        $totalPages = ceil($total / $perPage);

        $sql = "SELECT a.*, m.first_name, m.last_name 
                FROM attendance a
                JOIN members m ON a.member_id = m.id
                ORDER BY a.check_in_time DESC
                LIMIT $perPage OFFSET $offset";
        $attendances = $pdo->query($sql)->fetchAll();
    ?>

        <header class="flex flex-col md:flex-row justify-between items-end mb-12" data-aos="fade-down">
            <div>
                <nav class="flex items-center gap-4 mb-4 text-[10px] uppercase tracking-[0.3em] text-slate-400">
                    <span>Operations</span>
                    <span class="w-8 h-[1px] bg-slate-200"></span>
                    <span>Floor Monitoring</span>
                </nav>
                <h2 class="text-5xl font-serif">Attendance <span class="italic text-slate-400">Log</span></h2>
            </div>
            <a href="?action=add"
                class="px-8 py-4 bg-slate-900 text-white rounded-full text-[11px] uppercase tracking-widest hover:scale-105 transition-transform">
                New Check-In
            </a>
        </header>

        <div class="table-responsive" data-aos="fade-up">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Duration</th>
                        <th class="text-right">Manage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendances as $row):
                        $duration = '—';
                        if ($row['check_out_time']) {
                            $diff = strtotime($row['check_out_time']) - strtotime($row['check_in_time']);
                            $hours = floor($diff / 3600);
                            $minutes = floor(($diff % 3600) / 60);
                            $duration = $hours . 'h ' . $minutes . 'm';
                        }
                    ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-4">
                                    <div
                                        class="h-10 w-10 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold">
                                        <?= strtoupper(substr($row['first_name'], 0, 1) . substr($row['last_name'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">
                                            <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></div>
                                        <div class="text-[10px] text-slate-400">ID: #<?= $row['member_id'] ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="font-medium"><?= date('M d, Y', strtotime($row['check_in_time'])) ?></span><br>
                                <span
                                    class="text-[11px] text-slate-400"><?= date('H:i', strtotime($row['check_in_time'])) ?></span>
                            </td>
                            <td>
                                <?php if ($row['check_out_time']): ?>
                                    <span class="font-medium"><?= date('M d, Y', strtotime($row['check_out_time'])) ?></span><br>
                                    <span
                                        class="text-[11px] text-slate-400"><?= date('H:i', strtotime($row['check_out_time'])) ?></span>
                                <?php else: ?>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2 animate-pulse"></span> ONSITE
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="font-medium text-slate-500"><?= $duration ?></td>
                            <td class="text-right">
                                <div class="flex justify-end gap-4 text-[10px] uppercase font-bold tracking-tighter">
                                    <a href="?action=edit&id=<?= $row['id'] ?>"
                                        class="text-slate-400 hover:text-slate-900">Edit</a>
                                    <a href="?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Archive record?')"
                                        class="text-red-300 hover:text-red-500">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="mt-12 flex justify-center gap-2" data-aos="fade-up">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>"
                        class="w-10 h-10 flex items-center justify-center rounded-full text-xs <?= $i === $page ? 'bg-slate-900 text-white' : 'bg-white text-slate-400 border border-slate-100' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    <?php else: // Add/Edit Form
        $attendance = null;
        if ($action === 'edit' && $id) {
            $stmt = $pdo->prepare("SELECT * FROM attendance WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $attendance = $stmt->fetch();
        }
    ?>

        <div class="max-w-xl mx-auto bg-white p-12 rounded-[3rem] shadow-sm border border-slate-50" data-aos="zoom-in">
            <h3 class="text-2xl font-serif mb-8 text-center"><?= $action === 'add' ? 'Manual Check-In' : 'Correct Record' ?>
            </h3>
            <?= $message ?>
            <form method="POST" class="space-y-6">
                <div>
                    <label class="label-caps">Select Member</label>
                    <select name="member_id" class="input-field" required>
                        <option value="">Choose Member...</option>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= $m['id'] ?>"
                                <?= ($attendance['member_id'] ?? '') == $m['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['first_name'] . ' ' . $m['last_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="label-caps">Check-In Timestamp</label>
                    <input type="datetime-local" name="check_in_time" class="input-field"
                        value="<?= $attendance ? date('Y-m-d\TH:i', strtotime($attendance['check_in_time'])) : date('Y-m-d\TH:i') ?>"
                        required>
                </div>

                <div>
                    <label class="label-caps">Check-Out Timestamp <span class="text-slate-300 font-normal italic">(Leave
                            blank if still onsite)</span></label>
                    <input type="datetime-local" name="check_out_time" class="input-field"
                        value="<?= ($attendance['check_out_time'] ?? '') ? date('Y-m-d\TH:i', strtotime($attendance['check_out_time'])) : '' ?>">
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full py-5 bg-slate-900 text-white rounded-2xl text-[11px] uppercase tracking-[0.2em] font-bold hover:bg-slate-800 transition-all">
                        Commit to Ledger
                    </button>
                    <a href="attendance.php"
                        class="block text-center mt-6 text-[10px] uppercase tracking-widest text-slate-400 font-bold">Discard
                        Changes</a>
                </div>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>