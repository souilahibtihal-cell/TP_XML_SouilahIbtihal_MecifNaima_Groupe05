<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (file_exists('lang.php')) {
    include_once 'lang.php';
}

$queryResult = "";
$queryType = "";
$customQuery = "";
$htmlOutput = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $xmlPath = "C:/xampp/htdocs/i-tech_club/club.xml"; 
    
    if (file_exists($xmlPath)) {
        $xml = new DOMDocument();
        $xml->load($xmlPath);
        $xpath = new DOMXPath($xml);
        
        if (isset($_POST['custom_query']) && !empty(trim($_POST['custom_query']))) {
            $queryType = 'custom';
            $customQuery = $_POST['custom_query'];
            
            try {
                $elements = @$xpath->query($customQuery);
                
                if ($elements === false) {
                    $evaluated = @$xpath->evaluate($customQuery);
                    if ($evaluated !== false) {
                        $htmlOutput = "<div class='alert-info'><strong>Résultat de l'évaluation :</strong> " . htmlspecialchars($evaluated) . "</div>";
                        $queryResult = "<resultat>" . $evaluated . "</resultat>";
                    } else {
                        $htmlOutput = "<div class='alert-danger'>❌ Erreur de syntaxe dans votre requête XPath/XQuery.</div>";
                    }
                } elseif ($elements->length === 0) {
                    $htmlOutput = "<div class='alert-warning'>Aucun élément ne correspond à cette requête.</div>";
                    $queryResult = "";
                } else {
                    

                    $isConcours = ($elements->item(0)->nodeName === 'concours');
                    
                    if ($isConcours) {
                        $htmlOutput = "<table class='custom-table'>
                                        <thead>
                                            <tr>
                                                <th>ID de Compétition</th>
                                                <th>Titre de la Compétition</th>
                                                <th>Date de Concours</th>
                                                <th>Coefficient</th>
                                            </tr>
                                        </thead>
                                        <tbody>";
                        
                        foreach ($elements as $node) {
                            if ($node->nodeName === 'concours') {
                                $id = $node->getAttribute('id');
                                $date = $node->getAttribute('date');
                                $coeff = $node->getAttribute('coefficient');
                                
                                $titreNode = $xpath->query('titre', $node)->item(0);
                                $titre = $titreNode ? $titreNode->nodeValue : 'Sans Titre';
                                
                                $htmlOutput .= "<tr>
                                                    <td><strong style='color:var(--accent-color);'>$id</strong></td>
                                                    <td><span class='node-text'>$titre</span></td>
                                                    <td>$date</td>
                                                    <td><strong>$coeff</strong></td>
                                                </tr>";
                            }
                        }
                    } else {
                        $htmlOutput = "<table class='custom-table'><thead><tr><th>Élément</th><th>Attributs & Contenu</th></tr></thead><tbody>";
                        foreach ($elements as $node) {
                            $nodeName = $node->nodeName;
                            $nodeValue = trim($node->nodeValue);
                            
                            $attrs = [];
                            if ($node->hasAttributes()) {
                                foreach ($node->attributes as $attr) {
                                    $attrs[] = "<span class='badge-attr'>" . $attr->name . '="' . $attr->value . '"</span>';
                                }
                            }
                            $attrsStr = implode(' ', $attrs);
                            $displayContent = !empty($nodeValue) && $node->childNodes->length === 1 ? ": <span class='node-text'>$nodeValue</span>" : "";
                            
                            $htmlOutput .= "<tr><td><strong>&lt;$nodeName&gt;</strong></td><td>$attrsStr $displayContent</td></tr>";
                        }
                    }
                    
                    $htmlOutput .= "</tbody></table>";
                    
                    $domEcho = new DOMDocument('1.0', 'UTF-8');
                    $rootNode = $domEcho->createElement('results');
                    foreach ($elements as $node) {
                        $importedNode = $domEcho->importNode($node, true);
                        $rootNode->appendChild($importedNode);
                    }
                    $domEcho->appendChild($rootNode);
                    $domEcho->formatOutput = true;
                    $queryResult = $domEcho->saveXML();
                }
            } catch (Exception $e) {
                $htmlOutput = "<div class='alert-danger'>❌ Erreur : " . htmlspecialchars($e->getMessage()) . "</div>";
            }
        }
    } else {
        $queryResult = "❌ خطأ: لم يتم العثور على ملف club.xml في المسار المحدد.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title>Club Info_Tech - Console Evaluator</title>
    <style>
        :root {
            --bg-color: #f5f2eb; 
            --card-bg: #ffffff; 
            --text-color: #2c3e50;
            --text-muted: #6c757d; 
            --border-color: #e2e8f0; 
            --accent-color: #3498db;
            --pre-bg: #0f172a;
            --pre-text: #38bdf8;
            --shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        [data-theme="dark"], body.dark, html.dark {
            --bg-color: #0f172a; 
            --card-bg: #1e293b; 
            --text-color: #f1f5f9;
            --text-muted: #94a3b8; 
            --border-color: #334155; 
            --accent-color: #3498db;
            --pre-bg: #020617;
            --pre-text: #34d399;
            --shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-color); transition: background-color 0.3s ease, color 0.3s ease; padding-bottom: 60px; }
        nav { background: var(--card-bg); border-bottom: 1px solid var(--border-color); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: var(--shadow); }
        .logo { font-size: 1.4rem; font-weight: bold; color: var(--accent-color); }
        .nav-links a { color: var(--text-color); text-decoration: none; margin-left: 1.5rem; font-weight: 500; transition: all 0.3s ease; }
        .nav-links a:hover, .nav-links a.active { color: var(--accent-color); text-decoration: none; }
        .theme-btn { background: var(--bg-color); border: 1px solid var(--border-color); padding: 0.5rem 1rem; border-radius: 20px; cursor: pointer; color: var(--text-color); font-weight: bold; }
        .lang-switcher a { color: var(--text-muted); text-decoration: none; font-weight: bold; padding: 0 5px; }
        .lang-switcher a.active, .lang-switcher a:hover { color: var(--accent-color); text-decoration: none; }
        
        .container { max-width: 1000px; margin: 3rem auto; padding: 0 1.5rem; }
        .card { background-color: var(--card-bg); padding: 2.5rem; border-radius: 16px; box-shadow: var(--shadow); border: 1px solid var(--border-color); margin-bottom: 2rem; }
        h1 { font-size: 1.8rem; margin-bottom: 1.5rem; text-align: center; color: var(--accent-color); }
        h2 { font-size: 1.3rem; margin-bottom: 1rem; color: var(--text-color); }
        
        textarea { width: 100%; padding: 0.75rem 1rem; border: 1px solid var(--border-color); border-radius: 8px; background: var(--bg-color); color: var(--text-color); margin-bottom: 1.2rem; font-size: 0.95rem; outline: none; font-family: 'Courier New', monospace; resize: vertical; height: 110px; }
        
        button[type="submit"] { padding: 0.75rem 1.5rem; background: #2ecc71; color: white; border: none; border-radius: 8px; font-size: 0.95rem; font-weight: bold; cursor: pointer; width: 100%; transition: all 0.3s ease; }
        button[type="submit"]:hover { opacity: 0.9; }
        
        pre { background: var(--pre-bg); color: var(--pre-text); padding: 1.5rem; border-radius: 8px; margin-top: 1rem; overflow-x: auto; font-family: 'Courier New', Courier, monospace; text-align: left; direction: ltr; border: 1px solid var(--border-color); font-size: 0.9rem; }

        .custom-table { width: 100%; border-collapse: collapse; margin-top: 1rem; font-size: 0.95rem; }
        .custom-table th, .custom-table td { padding: 0.75rem; text-align: left; border-bottom: 1px solid var(--border-color); color: var(--text-color); }
        .custom-table th { background: var(--bg-color); font-weight: 600; }
        
        .badge-attr { background: #e0f2fe; color: #0369a1; padding: 2px 6px; border-radius: 4px; font-size: 0.8rem; margin-right: 4px; font-family: monospace; }
        [data-theme="dark"] .badge-attr, body.dark .badge-attr { background: #0369a1; color: #e0f2fe; }
        
        .node-text { color: #059669; font-weight: 500; }
        [data-theme="dark"] .node-text, body.dark .node-text { color: #34d399; }
        
        .alert-info { background: #e0f2fe; color: #0369a1; padding: 1rem; border-radius: 8px; }
        .alert-warning { background: #fef3c7; color: #d97706; padding: 1rem; border-radius: 8px; }
        .alert-danger { background: #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; }
    </style>
</head>
<body>

<?php 
if (file_exists('navbar.php')) {
    include 'navbar.php'; 
}
?>

<div class="container">
    
    <div class="card">
        <h1>🔍 Zone de Saisie Libre (Moteur d'évaluation XPath / XQuery)</h1>
        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; text-align:center;">
            Saisissez votre propre chemin XPath libre pour interroger la base de données BaseX. <br>
            (Exemples: <code style="background:var(--bg-color); padding:2px 5px; border-radius:4px;">//concours</code>)
        </p>
        <form method="POST" action="requetes.php">
            <textarea name="custom_query" placeholder="Saisissez votre requête XPath/XQuery ici..." required><?= htmlspecialchars($customQuery) ?></textarea>
            <button type="submit">Envoyer la requête libre à BaseX</button>
        </form>
    </div>

    <?php if ($queryResult !== ""): ?>
        <div class="card">
            <h2>📊 Résultats de l'exécution</h2>
            
            <h3 style="margin-top:1rem; font-size:1rem; color:var(--accent-color);">Résultat Formaté en HTML :</h3>
            <div style="margin-top: 0.5rem;"><?= $htmlOutput ?></div>
            
            <h3 style="margin-top:2rem; font-size:1rem; color:var(--text-muted);">Flux XML Brut :</h3>
            <pre><?= htmlspecialchars($queryResult) ?></pre>
        </div>
    <?php endif; ?>

</div>

</body>
</html>