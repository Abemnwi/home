<?php
require_once 'includes/db.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

// Clear History action
if (isset($_GET['clear'])) {
    $pdo->prepare("DELETE FROM logs WHERE user_id = ?")->execute([$user_id]);
    header("Location: history.php");
    exit;
}

// Fetch logs
$stmt = $pdo->prepare("SELECT * FROM logs WHERE user_id = ? ORDER BY log_time DESC");
$stmt->execute([$user_id]);
$logs = $stmt->fetchAll();
?>
<?php require_once 'includes/header.php'; ?>

<div class="animate-fade-in" style="max-width: 1000px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2><i class="fa-solid fa-clock-rotate-left"></i> Medication History</h2>
            <p style="color: var(--text-muted); margin-top: 0.5rem;">Review your past medicated logs and missed doses.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <button onclick="exportCSV()" class="btn btn-secondary"><i class="fa-solid fa-file-csv"></i> Export CSV</button>
            <?php if(!empty($logs)): ?>
                <a href="?clear=1" onclick="return confirm('Clear all history forever?');" class="btn btn-outline" style="border-color: #EF4444; color: #EF4444;"><i class="fa-solid fa-trash-can"></i> Clear Log</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="glass-card">
        <?php if(empty($logs)): ?>
            <div style="text-align: center; padding: 4rem 2rem;">
                <i class="fa-solid fa-clipboard-list" style="font-size: 3rem; margin-bottom: 1rem; color: var(--text-muted); opacity: 0.5;"></i>
                <h3 style="color: var(--text-muted);">No History Yet</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 0.5rem;">Your medication actions will appear here once you take or miss doses.</p>
                <a href="dashboard.php" class="btn btn-primary" style="margin-top: 1.5rem; display: inline-block;">Go to Dashboard</a>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="data-table" id="historyTable">
                    <thead>
                        <tr>
                            <th><i class="fa-regular fa-calendar"></i> Date & Time</th>
                            <th>Medicine</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($logs as $log): ?>
                        <tr>
                            <td style="color: var(--text-muted); font-size: 0.95rem;">
                                <?= date('M j, Y \a\t g:i A', strtotime($log['log_time'])) ?>
                            </td>
                            <td><strong style="color: var(--text);"><?= htmlspecialchars($log['medicine_name']) ?></strong></td>
                            <td>
                                <?php if($log['status'] == 'Taken'): ?>
                                    <span class="badge badge-primary" style="background-color: var(--secondary);"><i class="fa-solid fa-check"></i> Taken</span>
                                <?php elseif($log['status'] == 'Missed'): ?>
                                    <span class="badge badge-accent" style="background-color: #EF4444; color: white;"><i class="fa-solid fa-xmark"></i> Missed</span>
                                <?php elseif($log['status'] == 'Snoozed'): ?>
                                    <span class="badge badge-warning" style="background-color: var(--warning); color: #854d0e;"><i class="fa-solid fa-z"></i> Snoozed</span>
                                <?php else: ?>
                                    <span class="badge badge-outline"><?= htmlspecialchars($log['status']) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Using History Tips Section -->
    <div class="glass-card" style="margin-top: 3rem; padding: 2.5rem 2rem;">
        <h3 style="color: var(--primary); margin-bottom: 1.5rem; text-align: center;"><i class="fa-solid fa-chart-pie"></i> How to Use Your History</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; text-align: center;">
            <div>
                <i class="fa-solid fa-check-double" style="font-size: 2rem; color: var(--secondary); margin-bottom: 1rem;"></i>
                <h4 style="margin-bottom: 0.5rem;">Track Adherence</h4>
                <p style="color: var(--text-muted); font-size: 0.85rem;">Review taken vs. missed doses to identify routines and patterns.</p>
            </div>
            <div>
                <i class="fa-solid fa-user-doctor" style="font-size: 2rem; color: var(--primary); margin-bottom: 1rem;"></i>
                <h4 style="margin-bottom: 0.5rem;">Export for Doctors</h4>
                <p style="color: var(--text-muted); font-size: 0.85rem;">Share your CSV with healthcare providers for better care.</p>
            </div>
            <div>
                <i class="fa-solid fa-broom" style="font-size: 2rem; color: var(--accent); margin-bottom: 1rem;"></i>
                <h4 style="margin-bottom: 0.5rem;">Clear Old Data</h4>
                <p style="color: var(--text-muted); font-size: 0.85rem;">Periodically clear history to keep your log fast and manageable.</p>
            </div>
        </div>
    </div>
</div>

<script>
function exportCSV() {
    let table = document.getElementById("historyTable");
    if(!table) { alert("No data to export!"); return; }
    
    let rows = table.querySelectorAll("tr");
    let csv = [];
    for (let i = 0; i < rows.length; i++) {
        let row = [], cols = rows[i].querySelectorAll("td, th");
        for (let j = 0; j < cols.length; j++) 
            // Avoid innerText pulling icon strings, focus on textContent of text nodes
            row.push('"' + cols[j].textContent.trim().replace(/"/g, '""') + '"');
        csv.push(row.join(","));
    }
    
    let csvFile = new Blob([csv.join("\n")], {type: "text/csv"});
    let downloadLink = document.createElement("a");
    downloadLink.download = "medical_history_<?= date('Y-m-d') ?>.csv";
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}
</script>

<?php require_once 'includes/footer.php'; ?>
