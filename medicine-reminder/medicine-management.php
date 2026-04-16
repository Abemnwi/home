<?php
require_once 'includes/db.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $med_id = (int)$_GET['delete'];
    
    // Check ownership
    $stmt = $pdo->prepare("SELECT id FROM medicines WHERE id = ? AND user_id = ?");
    $stmt->execute([$med_id, $user_id]);
    if ($stmt->fetch()) {
        // Delete related schedules first
        $pdo->prepare("DELETE FROM schedules WHERE medicine_id = ?")->execute([$med_id]);
        // Delete medicine
        $pdo->prepare("DELETE FROM medicines WHERE id = ?")->execute([$med_id]);
        $success = "Medicine deleted successfully.";
    }
}

// Handle Add / Edit Form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'save') {
    $name = trim($_POST['med_name'] ?? '');
    $dosage = trim($_POST['dosage'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $med_id = isset($_POST['med_id']) ? (int)$_POST['med_id'] : 0;
    
    if (!empty($name) && !empty($dosage)) {
        if ($med_id > 0) {
            // Update
            $stmt = $pdo->prepare("UPDATE medicines SET name=?, dosage=?, type=?, notes=? WHERE id=? AND user_id=?");
            $stmt->execute([$name, $dosage, $type, $notes, $med_id, $user_id]);
            $success = "Medicine updated successfully.";
        } else {
            // Insert
            $stmt = $pdo->prepare("INSERT INTO medicines (user_id, name, dosage, type, notes) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $name, $dosage, $type, $notes]);
            $success = "New medicine added successfully.";
        }
    } else {
        $error = "Medicine Name and Dosage are required fields.";
    }
}

// Fetch all medicines
$stmt = $pdo->prepare("SELECT * FROM medicines WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$medicines = $stmt->fetchAll();
?>
<?php require_once 'includes/header.php'; ?>

<div class="animate-fade-in" style="display: grid; grid-template-columns: 1fr 350px; gap: 2.5rem; align-items: start;">
    <!-- Left: List -->
    <div>
        <h2 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;"><i class="fa-solid fa-pills" style="color: var(--primary);"></i> Medicine Inventory</h2>
        
        <?php if($success): ?>
            <div style="background: rgba(16, 185, 129, 0.1); color: var(--secondary); padding: 1rem 1.5rem; border-left: 4px solid var(--secondary); border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.75rem;"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div style="background: rgba(239, 68, 68, 0.1); color: var(--accent); padding: 1rem 1.5rem; border-left: 4px solid var(--accent); border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.75rem;"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="glass-card" style="padding: 0;">
            <?php if(empty($medicines)): ?>
                <div style="text-align: center; padding: 4rem 2rem;">
                    <i class="fa-solid fa-prescription-bottle-medical" style="font-size: 3.5rem; margin-bottom: 1.5rem; color: var(--text-muted); opacity: 0.3;"></i>
                    <h3 style="color: var(--text-muted); margin-bottom: 0.5rem;">Your Inventory is Empty</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">Add your first medicine using the form on the right.</p>
                </div>
            <?php else: ?>
                <div style="padding: 1.5rem;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Dosage</th>
                                <th>Type</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($medicines as $med): ?>
                            <tr>
                                <td><strong style="color: var(--text);"><?= htmlspecialchars($med['name']) ?></strong></td>
                                <td style="color: var(--text-muted); font-weight: 500;"><?= htmlspecialchars($med['dosage']) ?></td>
                                <td>
                                    <?php
                                    $badgeClass = 'badge-primary';
                                    if ($med['type'] == 'Liquid') $badgeClass = 'badge-secondary';
                                    if ($med['type'] == 'Injection') $badgeClass = 'badge-accent';
                                    if ($med['type'] == 'Inhaler') $badgeClass = 'badge-warning';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($med['type']) ?></span>
                                </td>
                                <td style="text-align: right; display: flex; gap: 0.5rem; justify-content: flex-end;">
                                    <a href="schedule.php?med_id=<?= $med['id'] ?>" class="btn btn-outline" style="padding: 0.35rem 0.75rem; font-size: 0.8rem; display: flex; align-items: center; gap: 0.35rem;" title="Manage Schedule"><i class="fa-regular fa-calendar-plus"></i> Schedule</a>
                                    <a href="?delete=<?= $med['id'] ?>" onclick="return confirm('Are you sure? This will delete associated schedules as well.');" class="btn btn-danger" style="padding: 0.35rem 0.75rem; font-size: 0.8rem;" title="Remove"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Medicine Management Tips Section -->
        <div class="glass-card" style="margin-top: 3rem; padding: 2.5rem 2rem;">
            <h3 style="color: var(--primary); margin-bottom: 1.5rem; text-align: center;"><i class="fa-solid fa-lightbulb"></i> Management Tips</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                <div>
                    <h4 style="margin-bottom: 0.5rem; color: var(--secondary);"><i class="fa-solid fa-keyboard"></i> Accurate details</h4>
                    <p style="color: var(--text-muted); font-size: 0.85rem;">Include exact names, dosages, and types for better tracking and clear alerts.</p>
                </div>
                <div>
                    <h4 style="margin-bottom: 0.5rem; color: var(--accent);"><i class="fa-solid fa-calendar-plus"></i> Schedule promptly</h4>
                    <p style="color: var(--text-muted); font-size: 0.85rem;">After adding a medicine, set up its schedule immediately so you don't miss doses.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Add Form -->
    <div>
        <div class="glass-card" style="position: sticky; top: 30px;">
            <h3 style="margin-bottom: 1.5rem; color: var(--primary); display: flex; align-items: center; gap: 0.5rem;"><i class="fa-solid fa-plus-circle"></i> Add New Medicine</h3>
            <form method="POST" action="medicine-management.php">
                <input type="hidden" name="action" value="save">
                
                <div class="form-group">
                    <label class="form-label">Medicine Name *</label>
                    <input type="text" name="med_name" class="form-control" placeholder="e.g. Lisinopril, Advil" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Dosage *</label>
                    <input type="text" name="dosage" class="form-control" placeholder="e.g. 10mg, 2 pills" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-control">
                        <option value="Pill">Pill</option>
                        <option value="Liquid">Liquid</option>
                        <option value="Injection">Injection</option>
                        <option value="Inhaler">Inhaler</option>
                        <option value="Drops">Drops</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Notes (Optional)</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Take with food, do not crush..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.8rem;"><i class="fa-solid fa-floppy-disk"></i> Save Medicine</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
