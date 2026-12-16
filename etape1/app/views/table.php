<?php ob_start(); ?>
<?php if (isset($date)): ?>
<form>Date <input type="date" name="date" value="<?= htmlspecialchars($date) ?>"> <button>OK</button></form>
<?php endif; ?>
<?php foreach ($tables as $titre => $lignes): ?>
<h2><?= $titre ?></h2>
<table>
<?php if ($lignes): ?><tr><?php foreach ($lignes[0] as $col => $v): ?><th><?= $col ?></th><?php endforeach; ?></tr><?php endif; ?>
<?php foreach ($lignes as $l): ?><tr><?php foreach ($l as $v): ?><td><?= htmlspecialchars((string) $v) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
</table>
<?php endforeach; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
