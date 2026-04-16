<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';

// Handle delete
if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM members WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: members.php?msg=deleted');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        ':first_name'    => $_POST['first_name'],
        ':last_name'     => $_POST['last_name'],
        ':email'         => $_POST['email'],
        ':phone'         => $_POST['phone'],
        ':address'       => $_POST['address'],
        ':gender'        => $_POST['gender'],
        ':date_of_birth' => $_POST['date_of_birth'] ?: null,
        ':join_date'     => $_POST['join_date'],
        ':status'        => $_POST['status']
    ];

    if ($action === 'edit' && $id) {
        $sql = "UPDATE members SET 
                first_name = :first_name, last_name = :last_name, email = :email,
                phone = :phone, address = :address, gender = :gender,
                date_of_birth = :date_of_birth, join_date = :join_date, status = :status
                WHERE id = :id";
        $data[':id'] = $id;
    } else {
        $sql = "INSERT INTO members 
                (first_name, last_name, email, phone, address, gender, date_of_birth, join_date, status)
                VALUES (:first_name, :last_name, :email, :phone, :address, :gender, :date_of_birth, :join_date, :status)";
    }

    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($data)) {
        header('Location: members.php?msg=success');
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';

// Flash message
if (isset($_GET['msg'])) {
    $msgText = $_GET['msg'] === 'deleted' ? 'Member deleted.' : 'Member saved.';
    echo '<div class="bg-emerald-50 text-emerald-700 p-4 rounded-xl mb-8 border border-emerald-100" data-aos="fade-down">' . htmlspecialchars($msgText) . '</div>';
}
?>

<!-- Custom styles for this page only -->
<style>
    :root {
        --accent: #1a1a1a;
        --soft-bg: #f9f8f6;
    }

    .member-row {
        transition: all 0.4s ease;
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
        background: transparent;
    }

    .member-row:hover {
        background: white;
        transform: scale(1.005);
        border-radius: 12px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.02);
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
    }

    .status-active {
        background: #10b981;
        box-shadow: 0 0 10px rgba(16, 185, 129, 0.4);
    }

    .status-inactive {
        background: #94a3b8;
    }

    .minimal-input,
    .minimal-select {
        background: transparent;
        border: none;
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 0;
        width: 100%;
        transition: all 0.3s;
        font-weight: 300;
        border-radius: 0;
    }

    .minimal-input:focus,
    .minimal-select:focus {
        outline: none;
        border-color: var(--accent);
        padding-left: 8px;
    }

    label {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.2em;
        color: #94a3b8;
        display: block;
        margin-bottom: 8px;
    }

    .font-serif {
        font-family: 'DM Serif Display', serif;
    }
</style>

<!-- Additional font for serif headings -->
<link
    href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Inter:wght@200;300;400;500&display=swap"
    rel="stylesheet">

<main class="max-w-7xl mx-auto px-5 md:px-8 py-12 md:py-20">
    <?php if ($action === 'list'):
        $members = $pdo->query("SELECT * FROM members ORDER BY id DESC")->fetchAll();
    ?>
        <header class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8" data-aos="fade-up">
            <div>
                <span class="text-[10px] uppercase tracking-[0.3em] text-slate-400 block mb-4">Registry Control</span>
                <h2 class="text-5xl md:text-7xl font-serif tracking-tight">Members<span
                        class="text-slate-300 italic">.</span></h2>
            </div>
            <a href="?action=add"
                class="px-8 md:px-10 py-4 md:py-5 bg-black text-white rounded-full text-[11px] uppercase tracking-[0.2em] hover:bg-slate-800 transition-all shadow-xl shadow-black/10">
                + Create Profile
            </a>
        </header>

        <div class="space-y-1">
            <div class="hidden md:grid grid-cols-12 px-6 py-4 text-[10px] uppercase tracking-widest text-slate-400 font-medium"
                data-aos="fade-up" data-aos-delay="100">
                <div class="col-span-4">Profile Information</div>
                <div class="col-span-3">Contact</div>
                <div class="col-span-2">Joined</div>
                <div class="col-span-2">Status</div>
                <div class="col-span-1 text-right">Actions</div>
            </div>

            <?php $delay = 0;
            foreach ($members as $row): $rowDelay = ($delay % 10) * 50; ?>
                <div class="member-row grid grid-cols-1 md:grid-cols-12 gap-2 md:gap-0 px-4 md:px-6 py-6 md:py-8 items-center group bg-white/50 md:bg-transparent rounded-2xl md:rounded-none"
                    data-aos="fade-up" data-aos-delay="<?= $rowDelay ?>">
                    <div class="col-span-4 flex items-center gap-4">
                        <div
                            class="h-10 w-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-medium text-sm md:hidden">
                            <?= strtoupper(substr($row['first_name'], 0, 1) . substr($row['last_name'], 0, 1)) ?>
                        </div>
                        <div>
                            <p class="text-xl font-normal text-slate-800 tracking-tight">
                                <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?>
                            </p>
                            <p class="text-[10px] uppercase tracking-tighter text-slate-300 mt-1">Ref: #<?= $row['id'] ?></p>
                        </div>
                    </div>
                    <div class="col-span-3">
                        <p class="text-sm text-slate-600 font-light"><?= htmlspecialchars($row['email']) ?></p>
                        <p class="text-[11px] text-slate-400 font-extralight"><?= htmlspecialchars($row['phone']) ?></p>
                    </div>
                    <div class="col-span-2 text-sm text-slate-500 font-light font-serif italic">
                        <?= date('d.m.y', strtotime($row['join_date'])) ?>
                    </div>
                    <div class="col-span-2">
                        <div
                            class="flex items-center text-[10px] uppercase tracking-[0.15em] font-medium <?= $row['status'] == 'active' ? 'text-emerald-600' : 'text-slate-400' ?>">
                            <span
                                class="status-dot <?= $row['status'] == 'active' ? 'status-active' : 'status-inactive' ?>"></span>
                            <?= $row['status'] ?>
                        </div>
                    </div>
                    <div
                        class="col-span-1 text-right flex justify-end gap-4 md:gap-5 opacity-100 md:opacity-0 group-hover:opacity-100 transition-all duration-500 md:translate-x-4 group-hover:translate-x-0">
                        <a href="?action=edit&id=<?= $row['id'] ?>" class="text-slate-400 hover:text-black transition-colors"><i
                                class="fas fa-pen text-sm"></i></a>
                        <a href="?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Delete this member?')"
                            class="text-slate-300 hover:text-red-400 transition-colors"><i class="fas fa-trash text-sm"></i></a>
                    </div>
                </div>
            <?php $delay++;
            endforeach; ?>
        </div>

    <?php else:
        $member = null;
        if ($action === 'edit' && $id) {
            $stmt = $pdo->prepare("SELECT * FROM members WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $member = $stmt->fetch();
        }
    ?>
        <div class="max-w-3xl mx-auto">
            <header class="mb-16" data-aos="fade-right">
                <a href="members.php"
                    class="text-[10px] uppercase tracking-widest text-slate-400 hover:text-black transition-colors mb-8 inline-flex items-center gap-2">
                    <span class="w-4 h-[1px] bg-slate-300"></span> Back to Directory
                </a>
                <h2 class="text-5xl md:text-6xl font-serif leading-tight">
                    <?= $action === 'add' ? 'Initiate <br><span class="text-slate-300">New Profile</span>' : 'Refine <br><span class="text-slate-300">Member Data</span>' ?>
                </h2>
            </header>

            <form method="POST" class="space-y-16" data-aos="fade-up" data-aos-delay="200">
                <!-- Name row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16">
                    <div>
                        <label>Given Name</label>
                        <input type="text" name="first_name" class="minimal-input"
                            value="<?= htmlspecialchars($member['first_name'] ?? '') ?>" required>
                    </div>
                    <div>
                        <label>Surname</label>
                        <input type="text" name="last_name" class="minimal-input"
                            value="<?= htmlspecialchars($member['last_name'] ?? '') ?>" required>
                    </div>
                </div>

                <!-- Email & Phone -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-12">
                    <div class="md:col-span-2">
                        <label>Email Address</label>
                        <input type="email" name="email" class="minimal-input"
                            value="<?= htmlspecialchars($member['email'] ?? '') ?>" required>
                    </div>
                    <div>
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="minimal-input"
                            value="<?= htmlspecialchars($member['phone'] ?? '') ?>">
                    </div>
                </div>

                <!-- Address (full width) -->
                <div>
                    <label>Address</label>
                    <input type="text" name="address" class="minimal-input"
                        value="<?= htmlspecialchars($member['address'] ?? '') ?>">
                </div>

                <!-- Gender & Date of Birth -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16">
                    <div>
                        <label>Gender</label>
                        <select name="gender" class="minimal-select">
                            <option value="">—</option>
                            <option value="Male" <?= ($member['gender'] ?? '') == 'Male' ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= ($member['gender'] ?? '') == 'Female' ? 'selected' : '' ?>>Female
                            </option>
                            <option value="Other" <?= ($member['gender'] ?? '') == 'Other' ? 'selected' : '' ?>>Other
                            </option>
                        </select>
                    </div>
                    <div>
                        <label>Date of Birth</label>
                        <input type="date" name="date_of_birth" class="minimal-input"
                            value="<?= $member['date_of_birth'] ?? '' ?>">
                    </div>
                </div>

                <!-- Join Date (required) -->
                <div>
                    <label>Membership Start Date</label>
                    <input type="date" name="join_date" class="minimal-input"
                        value="<?= $member['join_date'] ?? date('Y-m-d') ?>" required>
                </div>

                <!-- Status and Submit -->
                <div
                    class="pt-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-8 border-t border-slate-100">
                    <div class="flex items-center gap-6">
                        <label class="!mb-0">Status</label>
                        <select name="status"
                            class="appearance-none bg-white px-6 py-2 rounded-full text-[10px] uppercase tracking-widest border border-slate-100 focus:ring-0 cursor-pointer">
                            <option value="active" <?= ($member['status'] ?? 'active') == 'active' ? 'selected' : '' ?>>
                                Active</option>
                            <option value="inactive" <?= ($member['status'] ?? '') == 'inactive' ? 'selected' : '' ?>>
                                Inactive</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full md:w-auto px-12 py-5 bg-black text-white rounded-full text-[10px] uppercase tracking-[0.2em] hover:scale-105 transition-all active:scale-95 shadow-xl shadow-black/20">
                        <?= $action === 'add' ? 'Create Member' : 'Update Member' ?>
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?>
</main>

<!-- AOS Library -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        easing: 'ease-out-quart',
        once: true
    });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>