<?php
$p     = $data['profile'];
$strap = mb_strtoupper($p['name']) . '  •  ' . mb_strtoupper(t('home.title')) . '  •  ';
?>
<section id="home">
    <h1 id="heroTitle"><?= e(t('home.title')) ?></h1>

    <div class="hero-meta">
        <span><?= e($p['name']) ?></span>
        <span class="hint"><?= e(t('home.hint')) ?></span>
        <span class="scroll"><?= e(t('home.scroll')) ?> ↓</span>
    </div>

    <!-- tali / lanyard (digambar ulang oleh script.js mengikuti fisika) -->
    <svg id="strap" aria-hidden="true">
        <path id="strapEdge" fill="none"/>
        <path id="strapPath" fill="none"/>
        <text id="strapText"><textPath href="#strapPath"><?= e($strap . $strap) ?></textPath></text>
    </svg>

    <!-- kartu: tarik untuk berayun, klik untuk membalik -->
    <div id="idcard" role="button" tabindex="0" aria-pressed="false" aria-label="<?= e(t('home.card_alt')) ?>">
        <i class="clip"></i>
        <div class="flipper">
            <div class="face front">
                <div class="cin">
                    <div class="nm"><span><?= e($p['name']) ?></span><u>✦</u></div>
                    <div class="stars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                    <div class="art"><img src="<?= e(asset('img/card-photo.png')) ?>" alt="<?= e(t('about.photo_alt') . ' ' . $p['name']) ?>" draggable="false"></div>
                    <div class="dsc">
                        <b>[ <?= e(t('home.role')) ?> ]</b>
                        <p><?= e(t('home.desc')) ?></p>
                        <em>ATK/ ∞ &nbsp; DEF/ ∞</em>
                    </div>
                </div>
            </div>
            <div class="face back"><div class="cin"><span class="eye"></span></div></div>
        </div>
    </div>
</section>
