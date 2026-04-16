<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$message = '';

// Handle delete
if ($action === 'delete' && $id) {
    $stmt = $pdo->prepare("DELETE FROM membership_plans WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: plans.php?msg=deleted');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        ':plan_name' => $_POST['plan_name'],
        ':description' => $_POST['description'],
        ':duration_months' => $_POST['duration_months'],
        ':price' => $_POST['price'],
        ':features' => $_POST['features']
    ];

    if ($action === 'edit' && $id) {
        $sql = "UPDATE membership_plans SET 
                plan_name = :plan_name, description = :description, duration_months = :duration_months,
                price = :price, features = :features WHERE id = :id";
        $data[':id'] = $id;
    } else {
        $sql = "INSERT INTO membership_plans (plan_name, description, duration_months, price, features)
                VALUES (:plan_name, :description, :duration_months, :price, :features)";
    }

    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($data)) {
        header('Location: plans.php?msg=success');
        exit;
    } else {
        $message = '<div class="alert alert-danger">Error saving plan. Please try again.</div>';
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

    .plan-card {
        background: white;
        border-radius: 2rem;
        padding: 2.5rem;
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.4s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .plan-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.04);
    }

    .price-tag {
        font-size: 2.5rem;
        font-family: 'DM Serif Display', serif;
        margin: 1.5rem 0;
    }

    .feature-list {
        list-style: none;
        padding: 0;
        margin: 1.5rem 0;
        flex-grow: 1;
    }

    .feature-list li {
        padding: 0.5rem 0;
        font-size: 0.85rem;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .feature-list li::before {
        content: '—';
        color: #cbd5e1;
    }

    .btn-action {
        padding: 0.8rem 1.5rem;
        border-radius: 50px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .input-field {
        width: 100%;
        padding: 1rem 1.5rem;
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
        background: #fff;
        font-family: 'Poppins', sans-serif;
        margin-top: 0.5rem;
    }

    .form-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        font-weight: 600;
        color: #94a3b8;
    }
</style>

<main class="max-w-7xl mx-auto px-8 py-16">

    <header class="flex flex-col md:flex-row justify-between items-end mb-16" data-aos="fade-down">
        <div>
            <nav class="flex items-center gap-4 mb-4 text-[10px] uppercase tracking-[0.3em] text-slate-400">
                <span>Management</span>
                <span class="w-8 h-[1px] bg-slate-200"></span>
                <span>Tier Structure</span>
            </nav>
            <h2 class="text-5xl font-serif">Membership <span class="italic text-slate-400">Plans</span></h2>
        </div>
        <?php if ($action === 'list'): ?>
            <a href="?action=add" class="btn-action bg-slate-900 text-white mt-6 md:mt-0">Create New Tier</a>
        <?php else: ?>
            <a href="plans.php" class="btn-action border border-slate-200 text-slate-500">Back to Index</a>
        <?php endif; ?>
    </header>

    <?php if (isset($_GET['msg'])): ?>
        <div class="mb-8 p-4 bg-emerald-50 text-emerald-700 rounded-xl text-sm" data-aos="fade-in">
            <?= $_GET['msg'] === 'deleted' ? 'Tier removed successfully.' : 'Tier updated successfully.' ?>
        </div>
    <?php endif; ?>

    <?php if ($action === 'list'):
        $plans = $pdo->query("SELECT * FROM membership_plans ORDER BY duration_months ASC")->fetchAll();
    ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($plans as $index => $row): ?>
                <div class="plan-card" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                    <span class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">
                        <?= $row['duration_months'] ?> Month Program
                    </span>
                    <h3 class="text-2xl font-serif mt-2"><?= htmlspecialchars($row['plan_name']) ?></h3>
                    <div class="price-tag text-slate-900">$<?= number_format($row['price'], 2) ?></div>

                    <p class="text-sm text-slate-500 font-light leading-relaxed mb-4">
                        <?= htmlspecialchars($row['description']) ?>
                    </p>

                    <ul class="feature-list">
                        <?php
                        $features = explode("\n", $row['features']);
                        foreach ($features as $f): if (trim($f)):
                        ?>
                                <li><?= htmlspecialchars(trim($f)) ?></li>
                        <?php endif;
                        endforeach; ?>
                    </ul>

                    <div class="flex gap-4 pt-6 border-t border-slate-50">
                        <a href="?action=edit&id=<?= $row['id'] ?>"
                            class="text-[10px] uppercase font-bold tracking-tighter text-slate-400 hover:text-slate-900">Edit
                            Details</a>
                        <a href="?action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Archive this tier?')"
                            class="text-[10px] uppercase font-bold tracking-tighter text-red-400 hover:text-red-600">Archive</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php else: // Add/Edit Form 
        $plan = null;
        if ($action === 'edit' && $id) {
            $stmt = $pdo->prepare("SELECT * FROM membership_plans WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $plan = $stmt->fetch();
        }
    ?>
        <div class="max-w-2xl bg-white p-12 rounded-[3rem] border border-slate-100 shadow-sm mx-auto" data-aos="zoom-in">
            <form method="POST" class="space-y-8">
                <div>
                    <label class="form-label">Tier Designation</label>
                    <input type="text" name="plan_name" class="input-field" placeholder="e.g. Platinum Performance"
                        value="<?= htmlspecialchars($plan['plan_name'] ?? '') ?>" required>
                </div>

                <div>
                    <label class="form-label">Brief Narrative</label>
                    <textarea name="description" class="input-field"
                        rows="2"><?= htmlspecialchars($plan['description'] ?? '') ?></textarea>
                </div>

                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <label class="form-label">Duration (Months)</label>
                        <input type="number" name="duration_months" class="input-field"
                            value="<?= htmlspecialchars($plan['duration_months'] ?? '') ?>" required>
                    </div>
                    <div>
                        <label class="form-label">Investment ($)</label>
                        <input type="number" name="price" step="0.01" class="input-field"
                            value="<?= htmlspecialchars($plan['price'] ?? '') ?>" required>
                    </div>
                </div>

                <div>
                    <label class="form-label">Inclusive Features (One per line)</label>
                    <textarea name="features" class="input-field" rows="5"
                        placeholder="Personal Training&#10;Sauna Access"><?= htmlspecialchars($plan['features'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn-action bg-slate-900 text-white w-full py-4 text-sm">
                    Commit Plan to System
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>