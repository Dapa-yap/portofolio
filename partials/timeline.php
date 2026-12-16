<ul class="tl">
<?php foreach ($items as $i => $it): ?>
    <li data-n="<?= $i + 1 ?>">
        <div class="r"><?= e(tr($it['title'])) ?><span><?= e(tr($it['period'])) ?></span></div>
        <div class="t"><?= e(tr($it['role'])) ?></div>
        <div class="s"><?= e(tr($it['meta'])) ?></div>
    </li>
<?php endforeach; ?>
</ul>
