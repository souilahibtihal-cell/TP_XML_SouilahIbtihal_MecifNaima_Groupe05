<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'fr';
}

if (isset($_GET['set_lang'])) {
    $allowed_langs = ['fr', 'en', 'ar'];
    if (in_array($_GET['set_lang'], $allowed_langs)) {
        $_SESSION['lang'] = $_GET['set_lang'];
    }
    header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

$lang = $_SESSION['lang'];

$translations = [
    'fr' => [
        'dir' => 'ltr',
        'title_index' => 'Tableau de Bord',
        'title_ins' => 'Inscriptions',
        'title_res' => 'Résultats &amp; Classement',
        'title_console' => 'Console XQuery',
        'theme_btn' => 'Mode',
        'h1_index' => '🏆 Liste Globale des Concours',
        'th_id' => 'ID',
        'th_title' => 'Intitulé du Concours',
        'th_cat' => 'Catégorie',
        'th_date' => 'Date d\'organisation',
        'th_coef' => 'Coefficient',
        'h1_ins' => '📝 Formulaire de Participation',
        'lbl_member' => 'Sélectionner un Membre du Club :',
        'lbl_concours' => 'Sélectionner un Concours Ouvert :',
        'lbl_comp' => 'Complexité Algorithmique (0 à 100) :',
        'lbl_time' => 'Temps d\'exécution (en ms) :',
        'btn_submit' => 'Enregistrer l\'inscription',
        'h2_res' => '📊 Performances Relatives et Lauréats Directs',
        'th_cand' => 'Candidat',
        'th_score' => 'Score Pondéré Final',
        'th_rank' => 'Rang',
        'winner_title' => 'Vainqueur(s) détecté(s) :',
        'winner_badge' => 'Gagnant',
        'no_part' => 'Aucun participant n\'a concouru à ce jour.',
        'h1_console' => '🔍 Compilateur et Moteur d\'évaluation XQuery',
        'p_console' => 'Sélectionnez une requête prédéfinie (XQuery) :',
        'btn_console' => 'Exécuter l\'évaluation XQuery',
        'out_console' => 'Résultat de l\'exécution :',
        'q1' => 'Requête 1 : Liste de tous les membres',
        'q2' => 'Requête 2 : Concours avec un fort Coefficient (>=3)'
    ],
    'en' => [
        'dir' => 'ltr',
        'title_index' => 'Dashboard',
        'title_ins' => 'Registrations',
        'title_res' => 'Results &amp; Ranking',
        'title_console' => 'XQuery Console',
        'theme_btn' => 'Mode',
        'h1_index' => '🏆 Global List of Contests',
        'th_id' => 'ID',
        'th_title' => 'Contest Title',
        'th_cat' => 'Category',
        'th_date' => 'Organization Date',
        'th_coef' => 'Coefficient',
        'h1_ins' => '📝 Participation Form',
        'lbl_member' => 'Select a Club Member:',
        'lbl_concours' => 'Select an Open Contest:',
        'lbl_comp' => 'Algorithmic Complexity (0 to 100):',
        'lbl_time' => 'Execution Time (in ms):',
        'btn_submit' => 'Register Candidate',
        'h2_res' => '📊 Relative Performances and Winners',
        'th_cand' => 'Candidate',
        'th_score' => 'Final Weighted Score',
        'th_rank' => 'Rank',
        'winner_title' => 'Detected Winner(s):',
        'winner_badge' => 'Winner',
        'no_part' => 'No participants have competed yet.',
        'h1_console' => '🔍 XQuery Compiler &amp; Evaluation Engine',
        'p_console' => 'Select a predefined query (XQuery):',
        'btn_console' => 'Execute XQuery Evaluation',
        'out_console' => 'Execution Result:',
        'q1' => 'Query 1: List of all members',
        'q2' => 'Query 2: Contests with a high Coefficient (>=3)'
    ],
    'ar' => [
        'dir' => 'rtl',
        'title_index' => 'لوحة التحكم',
        'title_ins' => 'التسجيلات',
        'title_res' => 'النتائج والترتيب',
        'title_console' => 'منصة XQuery',
        'theme_btn' => 'المظهر',
        'h1_index' => '🏆 القائمة العامة للمسابقات',
        'th_id' => 'المعرف',
        'th_title' => 'عنوان المسابقة',
        'th_cat' => 'الفئة',
        'th_date' => 'تاريخ التنظيم',
        'th_coef' => 'المعامل',
        'h1_ins' => '📝 استمارة المشاركة في المسابقات',
        'lbl_member' => 'اختر عضواً من النادي:',
        'lbl_concours' => 'اختر مسابقة مفتوحة:',
        'lbl_comp' => 'التعقيد الخوارزمي (0 إلى 100):',
        'lbl_time' => 'وقت التنفيذ (بالـ ميلي ثانية):',
        'btn_submit' => 'تأكيد وتسجيل المترشح',
        'h2_res' => '📊 الأداء النسبي واستخراج الفائزين مباشرة',
        'th_cand' => 'المترشح',
        'th_score' => 'النقاط الإجمالية الموزونة',
        'th_rank' => 'الترتيب',
        'winner_title' => 'الفائز (الفائزون) المكتشفون:',
        'winner_badge' => 'فائز',
        'no_part' => 'لا يوجد أي مشاركين في هذه المسابقة حتى الآن.',
        'h1_console' => '🔍 محرك ومترجم تقييم استعلامات XQuery',
        'p_console' => 'اختر استعلاماً مسبقاً (XQuery) لتنفيذه:',
        'btn_console' => 'تشغيل تقييم XQuery',
        'out_console' => 'نتيجة التنفيذ المباشر:',
        'q1' => 'الاستعلام 1: القائمة الكاملة للأعضاء',
        'q2' => 'الاستعلام 2: المسابقات ذات المعامل العالي (>=3)'
    ]
];

function __($key) {
    global $translations, $lang;
    echo $translations[$lang][$key] ?? $key;
}

function getDir() {
    global $translations, $lang;
    return $translations[$lang]['dir'] ?? 'ltr';
}
?>