<?php require_once 'lang.php'; ?>
<nav>
    <div class="logo">💻 Club Info_Tech</div>
    <div style="display: flex; align-items: center; gap: 1.5rem;">
        <div class="lang-switcher">
            <a href="?set_lang=fr" class="<?= $lang === 'fr' ? 'active' : '' ?>">FR</a> | 
            <a href="?set_lang=en" class="<?= $lang === 'en' ? 'active' : '' ?>">EN</a> | 
            <a href="?set_lang=ar" class="<?= $lang === 'ar' ? 'active' : '' ?>">العربية</a>
        </div>
        <div class="nav-links">
            <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>"><?= __('title_index') ?></a>
            <a href="inscription.php" class="<?= basename($_SERVER['PHP_SELF']) == 'inscription.php' ? 'active' : '' ?>"><?= __('title_ins') ?></a>
            <a href="resultats.php" class="<?= basename($_SERVER['PHP_SELF']) == 'resultats.php' ? 'active' : '' ?>"><?= __('title_res') ?></a>
            <a href="requetes.php" class="<?= basename($_SERVER['PHP_SELF']) == 'requetes.php' ? 'active' : '' ?>"><?= __('title_console') ?></a>
            <button class="theme-btn" id="themeSlider">🌙 Dark Mode</button>
        </div>
    </div>
</nav>

<script>
    const toggleBtn = document.getElementById('themeSlider');
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    if (currentTheme === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        toggleBtn.innerHTML = '☀️ Light Mode';
    } else {
        toggleBtn.innerHTML = '🌙 Dark Mode';
    }
    
    toggleBtn.addEventListener('click', () => {
        let theme = document.documentElement.getAttribute('data-theme');
        if (theme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'light');
            localStorage.setItem('theme', 'light');
            toggleBtn.innerHTML = '🌙 Dark Mode';
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
            toggleBtn.innerHTML = '☀️ Light Mode';
        }
    });
</script>