<?php $pos = [[8, 20, -8], [26, 140, 6], [44, 10, -4], [62, 170, 9], [80, 50, -10]]; ?>
<section id="portfolio" class="lt">
    <div class="huge"><?= t('portfolio.huge') ?></div>
    <div class="tabs" role="tablist">
        <button class="on" data-t="projects">‹›<span><?= t('portfolio.projects') ?></span></button>
        <button data-t="certs">◎<span><?= t('portfolio.certs') ?></span></button>
        <button data-t="awards">♛<span><?= t('portfolio.awards') ?></span></button>
    </div>

    <div class="car" id="car">
        <button class="arr l" aria-label="<?= e(t('portfolio.prev')) ?>">‹</button>
        <div class="rail" id="rail-projects">
        <?php foreach ($data['projects'] as $pr): ?>
            <article class="card">
                <div class="th"><img src="<?= e(asset($pr['image'])) ?>" alt="<?= e(tr($pr['title'])) ?>"></div>
                <h4><?= e(tr($pr['title'])) ?></h4>
                <p><?= e(tr($pr['desc'])) ?></p>
                <a class="btn" href="<?= e($pr['url']) ?>"><?= t('portfolio.details') ?></a>
            </article>
        <?php endforeach; ?>
        </div>
        <div class="rail" id="rail-certs" hidden>
        <?php foreach ($data['certificates'] as $c): ?>
            <article class="card">
                <div class="cert">
                    <img src="<?= e(asset($c['image'])) ?>" alt="<?= e(t('portfolio.cert_alt') . ' ' . tr($c['title'])) ?>">
                    <a class="vw" href="<?= e(asset($c['image'])) ?>" target="_blank" rel="noopener"><?= t('portfolio.view_cert') ?></a>
                </div>
                <h4><?= e(tr($c['title'])) ?></h4>
            </article>
        <?php endforeach; ?>
        </div>
        <button class="arr r" aria-label="<?= e(t('portfolio.next')) ?>">›</button>
    </div>

    <div class="awards" id="awards" hidden>
    <?php foreach ($data['awards'] as $i => $a): [$x, $y, $r] = $pos[$i % count($pos)]; ?>
        <div class="aw" style="left:<?= $x ?>%;top:<?= $y ?>px;transform:rotate(<?= $r ?>deg)">
            <img src="<?= e(asset($a['image'])) ?>" alt="<?= e(tr($a['title'])) ?>">
            <span><?= e(tr($a['title'])) ?></span>
        </div>
    <?php endforeach; ?>
    </div>
</section>
