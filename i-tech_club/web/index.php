<?php
require_once 'lang.php';
$xmlFile = '../club.xml';
if (!file_exists($xmlFile)) { die("Error: club.xml file not found."); }
$xml = simplexml_load_file($xmlFile);

$categories = [];
$statsCategories = []; 
foreach ($xml->categories->categorie as $cat) {
    $catId = (string)$cat['id'];
    $catLibelle = (string)$cat['libelle'];
    $categories[$catId] = $catLibelle;
    $statsCategories[$catLibelle] = 0; 
}

foreach ($xml->membres->membre as $m) {
    $cRef = (string)$m['categorieRef'];
    if (isset($categories[$cRef])) {
        $statsCategories[$categories[$cRef]]++;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= getDir() ?>">
<head>
    <meta charset="UTF-8">
    <title>Club Info_Tech - <?= __('title_index') ?></title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg-color: #f5f2eb; --card-bg: #ffffff; --text-color: #2c3e50;
            --text-muted: #6c757d; --border-color: #e2e8f0; --table-header-bg: #f8fafc;
            --shadow: 0 4px 12px rgba(0,0,0,0.05); --transition: all 0.3s ease; --accent-color: #3498db;
        }
        [data-theme="dark"] {
            --bg-color: #0f172a; --card-bg: #1e293b; --text-color: #f1f5f9;
            --text-muted: #94a3b8; --border-color: #334155; --table-header-bg: #1e293b;
            --shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-color); transition: var(--transition); padding-bottom: 60px; }
        nav { background: var(--card-bg); border-bottom: 1px solid var(--border-color); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: var(--shadow); }
        .logo { font-size: 1.4rem; font-weight: bold; color: var(--accent-color); }
        .nav-links a { color: var(--text-color); text-decoration: none; margin-left: 1.5rem; font-weight: 500; transition: var(--transition); }
        .nav-links a:hover, .nav-links a.active { color: var(--accent-color); text-decoration: none; }
        .theme-btn { background: var(--bg-color); border: 1px solid var(--border-color); padding: 0.5rem 1rem; border-radius: 20px; cursor: pointer; color: var(--text-color); font-weight: bold; }
        .lang-switcher a { color: var(--text-muted); text-decoration: none; font-weight: bold; padding: 0 5px; }
        .lang-switcher a.active, .lang-switcher a:hover { color: var(--accent-color); text-decoration: none; }
        .container { max-width: 1100px; margin: 3rem auto; padding: 0 1.5rem; }
        
        .dashboard-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-top: 2rem; }
        @media (max-width: 900px) { .dashboard-grid { grid-template-columns: 1fr; } }
        
        .card { background-color: var(--card-bg); padding: 2rem; border-radius: 16px; box-shadow: var(--shadow); border: 1px solid var(--border-color); transition: var(--transition); }
        h1 { font-size: 1.8rem; margin-bottom: 1.5rem; font-weight: 700; color: var(--text-color); text-align: center; }
        h2 { font-size: 1.2rem; margin-bottom: 1rem; text-align: center; color: var(--accent-color); }
        table { width: 100%; border-collapse: collapse; border-radius: 8px; overflow: hidden; }
        th, td { padding: 1.2rem; text-align: left; border-bottom: 1px solid var(--border-color); }
        body[dir="rtl"] th, body[dir="rtl"] td { text-align: right; }
        th { background-color: var(--table-header-bg); color: var(--text-muted); font-weight: 600; text-transform: uppercase; font-size: 0.85rem; }
        td { font-size: 0.95rem; }
        tr:last-child td { border-bottom: none; }
        body[dir="rtl"] .nav-links a { margin-left: 0; margin-right: 1.5rem; }
        
        .chart-container { position: relative; width: 100%; max-width: 320px; margin: 0 auto; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <h1><?= __('h1_index') ?></h1>
    
    <div class="dashboard-grid">
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th><?= __('th_id') ?></th>
                        <th><?= __('th_title') ?></th>
                        <th><?= __('th_cat') ?></th>
                        <th><?= __('th_date') ?></th>
                        <th><?= __('th_coef') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($xml->concours->concours as $c): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($c['id']) ?></strong></td>
                        <td><?= htmlspecialchars($c->titre) ?></td>
                        <td><?= htmlspecialchars($categories[(string)$c['categorieRef']] ?? 'Inconnue') ?></td>
                        <td><?= htmlspecialchars($c['date']) ?></td>
                        <td><?= htmlspecialchars($c['coefficient']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="card" style="display: flex; flex-direction: column; justify-content: center;">
            <h2>📊 <?= $lang === 'ar' ? 'توزيع الأعضاء حسب الاختصاص' : ($lang === 'en' ? 'Members by Category' : 'Membres par Catégorie') ?></h2>
            <div class="chart-container">
                <canvas id="membersChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('membersChart').getContext('2d');
    
    const labelsData = <?php echo json_encode(array_keys($statsCategories)); ?>;
    const valuesData = <?php echo json_encode(array_values($statsCategories)); ?>;

    const membersChart = new Chart(ctx, {
        type: 'pie', 
        data: {
            labels: labelsData,
            datasets: [{
                data: valuesData,
                backgroundColor: [
                    '#3498db', 
                    '#2ecc71', 
                    '#e74c3c', 
                    '#f1c40f'  
                ],
                borderWidth: 1,
                borderColor: 'transparent'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#f1f5f9' : '#2c3e50',
                        font: { size: 11, family: 'Segoe UI' }
                    }
                }
            }
        }
    });

    document.getElementById('themeSlider').addEventListener('click', () => {
        setTimeout(() => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            membersChart.options.plugins.legend.labels.color = currentTheme === 'dark' ? '#f1f5f9' : '#2c3e50';
            membersChart.update();
        }, 50);
    });
</script>
</body>
</html>