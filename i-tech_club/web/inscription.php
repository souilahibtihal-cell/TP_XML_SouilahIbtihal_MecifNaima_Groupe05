<?php
require_once 'lang.php';
$xmlFile = '../club.xml';
if (!file_exists($xmlFile)) { die("Error: club.xml file not found."); }
$xml = simplexml_load_file($xmlFile);

$message = ""; $msgClass = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $membre_id = $_POST['membre_id'];
    $concours_id = $_POST['concours_id'];
    $complexite = intval($_POST['complexite']);
    $temps = intval($_POST['temps']);

    $membreCat = "";
    foreach ($xml->membres->membre as $m) {
        if ((string)$m['id'] === $membre_id) {
            $membreCat = (string)$m['categorieRef'];
            break;
        }
    }

    $concoursCat = ""; $targetConcours = null;
    foreach ($xml->concours->concours as $c) {
        if ((string)$c['id'] === $concours_id) {
            $concoursCat = (string)$c['categorieRef'];
            $targetConcours = $c;
            break;
        }
    }

    if ($membreCat !== $concoursCat) {
        $message = $lang === 'ar' ? "🚫 خطأ : المترشح لا ينتمي إلى فئة هذه المسابقة !" : ($lang === 'en' ? "🚫 Error: The member does not belong to this contest's category!" : "Erreur : Le membre n'appartient pas à la catégorie de ce concours !");
        $msgClass = "alert-danger";
    } else {
        $dejaInscrit = false;
        if (isset($targetConcours->participants)) {
            foreach ($targetConcours->participants->participant as $p) {
                if ((string)$p['membreRef'] === $membre_id) {
                    $dejaInscrit = true;
                    break;
                }
            }
        }

        if ($dejaInscrit) {
            $message = $lang === 'ar' ? "⚠️ تعارض : هذا العضو لديه بالفعل مشاركة مسجلة في هذه المسابقة." : ($lang === 'en' ? "⚠️ Conflict: This member already has a registered entry for this contest." : "Conflit : Le membre possède déjà une feuille de route enregistrée pour ce concours.");
            $msgClass = "alert-warning";
        } else {
            if (!isset($targetConcours->participants)) {
                $targetConcours->addChild('participants');
            }
            $newPart = $targetConcours->participants->addChild('participant');
            $newPart->addAttribute('membreRef', $membre_id);
            $newPart->addChild('complexite', $complexite);
            $newPart->addChild('tempsExecution', $temps);

            $xml->asXML($xmlFile);
            $message = $lang === 'ar' ? "🎉 نجاح : تم تسجيل المترشح ومؤشراته بنجاح !" : ($lang === 'en' ? "🎉 Success: Candidate and performance metrics successfully registered!" : "Succès : L'inscription et les métriques de performance ont été enregistrées !");
            $msgClass = "alert-success";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= getDir() ?>">
<head>
    <meta charset="UTF-8">
    <title>Club Info_Tech - <?= __('title_ins') ?></title>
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

    .container { max-width: 650px; margin: 4rem auto; padding: 0 1.5rem; }
    .card { background-color: var(--card-bg); padding: 2.5rem; border-radius: 16px; box-shadow: var(--shadow); border: 1px solid var(--border-color); }
    h1 { font-size: 1.8rem; margin-bottom: 2rem; text-align: center; }
    .form-group { margin-bottom: 1.5rem; }
    label { display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.9rem; }
    select, input { width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-color); color: var(--text-color); font-size: 0.95rem; outline: none; }
    button[type="submit"] { width: 100%; padding: 0.85rem; background: var(--accent-color); color: white; border: none; border-radius: 8px; font-size: 1rem; font-weight: bold; cursor: pointer; margin-top: 1rem; }
    .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight: 500; font-size: 0.95rem; }
    .alert-danger { background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .alert-warning { background-color: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .alert-success { background-color: #dcfce7; color: #166534; border: 1px solid #86efac; }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <div class="card">
        <h1><?= __('h1_ins') ?></h1>

        <?php if ($message !== ""): ?>
            <div class="alert <?= $msgClass ?>"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST" action="inscription.php">
            <div class="form-group">
                <label for="membre_id"><?= __('lbl_member') ?></label>
                <select name="membre_id" id="membre_id">
                    <?php foreach ($xml->membres->membre as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m->prenom . " " . $m->nom . " (ID: " . $m['id'] . ")") ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="concours_id"><?= __('lbl_concours') ?></label>
                <select name="concours_id" id="concours_id">
                    <?php foreach ($xml->concours->concours as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c->titre) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="complexite"><?= __('lbl_comp') ?></label>
                <input type="number" name="complexite" id="complexite" min="0" max="100" required>
            </div>

            <div class="form-group">
                <label for="temps"><?= __('lbl_time') ?></label>
                <input type="number" name="temps" id="temps" min="1" required>
            </div>

            <button type="submit"><?= __('btn_submit') ?></button>
        </form>
    </div>
</div>
</body>
</html>