<?php
require_once 'lang.php';
$xmlFile = '../club.xml';
if (!file_exists($xmlFile)) { die("Error: club.xml file not found."); }
$xml = simplexml_load_file($xmlFile);

$membresIndex = [];
foreach ($xml->membres->membre as $m) {
    $membresIndex[(string)$m['id']] = ['nom' => (string)$m->nom, 'prenom' => (string)$m->prenom];
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= getDir() ?>">
<head>
    <meta charset="UTF-8">
    <title>Club Info_Tech - <?= __('title_res') ?></title>
    <style>
    :root {
        --bg-color: #f5f2eb; --card-bg: #ffffff; --text-color: #2c3e50;
        --text-muted: #6c757d; --border-color: #e2e8f0; --accent-color: #3498db;
        --shadow: 0 4px 12px rgba(0,0,0,0.05); --transition: all 0.3s ease;
    }
    [data-theme="dark"] {
        --bg-color: #0f172a; --card-bg: #1e293b; --text-color: #f1f5f9;
        --text-muted: #94a3b8; --border-color: #334155; --shadow: 0 4px 12px rgba(0,0,0,0.2);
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
    body[dir="rtl"] .nav-links a { margin-left: 0; margin-right: 1.5rem; }

    .container { max-width: 1000px; margin: 3rem auto; padding: 0 1.5rem; }
    h2.section-title { font-size: 1.8rem; margin-bottom: 2rem; text-align: center; }
    .concours-block { background-color: var(--card-bg); padding: 2rem; border-radius: 12px; box-shadow: var(--shadow); border: 1px solid var(--border-color); margin-bottom: 2.5rem; }
    .podium-box { background-color: rgba(46, 204, 113, 0.15); border: 1px solid #2ecc71; color: #27ae60; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px; font-weight: bold; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 1rem; text-align: left; border-bottom: 1px solid var(--border-color); }
    body[dir="rtl"] th, body[dir="rtl"] td { text-align: right; }
    th { color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; }
    .winner-badge { background: #2ecc71; color: white; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: bold; margin-left: 5px; }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <h2 class="section-title"><?= __('h2_res') ?></h2>

    <?php 
    foreach ($xml->concours->concours as $c) {
        $coeff = (float)$c['coefficient'];
        $titreConcours = (string)$c->titre;
        $candidatsScores = [];
        $scoreMaximal = -1;

        if (isset($c->participants->participant)) {
            foreach ($c->participants->participant as $p) {
                $mRef = (string)$p['membreRef'];
                $scoreCalcule = round(((int)$p->complexite + (int)$p->tempsExecution) * $coeff, 2);
                if ($scoreCalcule > $scoreMaximal) { $scoreMaximal = $scoreCalcule; }

                $candidatsScores[] = [
                    'id' => $mRef,
                    'nom' => $membresIndex[$mRef]['nom'] ?? 'Inconnu',
                    'prenom' => $membresIndex[$mRef]['prenom'] ?? 'Inconnu',
                    'complexite' => (int)$p->complexite,
                    'temps' => (int)$p->tempsExecution,
                    'score' => $scoreCalcule
                ];
            }
        }

        usort($candidatsScores, function($a, $b) { return $b['score'] <=> $a['score']; });

        $vainqueurs = [];
        foreach ($candidatsScores as $cand) {
            if ($cand['score'] == $scoreMaximal) { 
                $vainqueurs[] = $cand['prenom'] . " " . $cand['nom']; 
            }
        }
        ?>

        <div class="concours-block">
            <h3 style="margin-bottom:1rem;">🏆 <?= htmlspecialchars($titreConcours) ?> <small style="color:var(--text-muted);">(<?= __('th_coef') ?>: <?= $coeff ?>)</small></h3>
            
            <?php if (!empty($vainqueurs) && $scoreMaximal > 0): ?>
                <div class="podium-box">
                    <span>🥇</span>
                    <div>
                        <?= __('winner_title') ?> <strong><?= implode(', ', $vainqueurs) ?></strong> — Score: <strong><?= $scoreMaximal ?> pts</strong>
                    </div>
                </div>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th><?= __('th_cand') ?></th>
                        <th><?= __('lbl_comp') ?></th>
                        <th><?= __('lbl_time') ?></th>
                        <th><?= __('th_score') ?></th>
                        <th><?= __('th_rank') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($candidatsScores)): ?>
                        <tr><td colspan="5" style="text-align:center; color:var(--text-muted);"><?= __('no_part') ?></td></tr>
                    <?php else: $rank = 1; foreach ($candidatsScores as $cand): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($cand['prenom'] . " " . $cand['nom']) ?>
                                <?php if ($cand['score'] == $scoreMaximal) echo "<span class='winner-badge'>".($translations[$lang]['winner_badge'])."</span>"; ?>
                            </td>
                            <td><?= $cand['complexite'] ?> / 100</td>
                            <td><?= $cand['temps'] ?> ms</td>
                            <td><strong><?= $cand['score'] ?> pts</strong></td>
                            <td>#<?= $rank++ ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</div>
</body>
</html>