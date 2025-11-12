

<h1>Specials</h1>
<p>Check out our rotating coffee specials below.</p>

<?php if (!empty($coffees)) : ?>
    <ul>
    <?php foreach (array_slice($coffees, 0, 5) as $c) : ?>
        <li><?php echo htmlspecialchars($c['name'] ?? ''); ?> — $<?php echo isset($c['price']) ? number_format((float)$c['price'],2) : '0.00'; ?></li>
    <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>No specials available right now.</p>
<?php endif; ?>


