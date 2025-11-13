<link rel="stylesheet" href="<?= base_url('assets/css/navigation_links.css') ?>">

<?php
$links = [
    ['label' => 'Main', 'url' => '/Main'],
    ['label' => 'Add', 'url' => '/Add'],
    ['label' => 'Reset', 'url' => 'Main/destroy_sess'],
];
?>

<div class="navigation_links">
    <?php foreach ($links as $link): ?>
        <a class="navigation_link" href="<?= base_url('/' . $link['url']) ?>"><?= htmlspecialchars($link['label']) ?></a>
    <?php endforeach; ?>
</div>