<h2>Головна сторінка</h2>

<h3>Меню сайту</h3>

<nav>
    <?php foreach ($menu as $item): ?>
        <a href="<?= htmlspecialchars($item['link'] ?? '#', ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
        </a>
        &nbsp;&nbsp;
    <?php endforeach; ?>
</nav>

<hr>

<h3>Розділи сайту</h3>

<?php if (!empty($sections)): ?>
    <?php foreach ($sections as $section): ?>
        <p>
            <strong>
                <?= htmlspecialchars($section['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </strong>
        </p>
    <?php endforeach; ?>
<?php else: ?>
    <p>Розділів поки немає.</p>
<?php endif; ?>

<hr>

<h3>Статті</h3>

<?php if (!empty($articles)): ?>
    <?php foreach ($articles as $article): ?>
        <article>
            <h4><?= htmlspecialchars($article['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></h4>
            <p><?= htmlspecialchars($article['body'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
        </article>
    <?php endforeach; ?>
<?php else: ?>
    <p>Статей поки немає.</p>
<?php endif; ?>

<hr>

<h3>Банери</h3>

<?php if (!empty($banners)): ?>
    <?php foreach ($banners as $banner): ?>
        <div>
            <strong><?= htmlspecialchars($banner['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
            <p>Код банера: <?= htmlspecialchars($banner['code'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Банерів поки немає.</p>
<?php endif; ?>
