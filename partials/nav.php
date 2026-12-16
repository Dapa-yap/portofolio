<span id="mascot"><i></i></span>
<nav id="nav">
    <a href="#home" class="on"><?= t('nav.home') ?></a>
    <a href="#about"><?= t('nav.about') ?></a>
    <a href="#portfolio"><?= t('nav.portfolio') ?></a>
    <a href="#contact"><?= t('nav.contact') ?></a>
    <a href="?lang=<?= current_lang() === 'id' ? 'en' : 'id' ?>" class="lang" id="langBtn" aria-label="<?= e(t('nav.switch')) ?>"><?= current_lang() === 'id' ? 'EN' : 'ID' ?></a>
</nav>
