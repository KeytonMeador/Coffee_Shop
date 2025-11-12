
<h1>Menu</h1>

<?php if (empty($coffees)) : ?>
    <p>No items found.</p>
<?php else : ?>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Size</th>
                <th>Price</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($coffees as $coffee) :
            // Determine status text
            $available = $coffee['available'] ?? $coffee['status'] ?? '';
            $isAvailable = false;
            if ($available === '1' || strtolower($available) === 'available' || strtolower($available) === 'yes') {
                $isAvailable = true;
            }
            $statusText = $isAvailable ? 'Available' : 'Sold Out';
            $statusClass = $isAvailable ? 'status-available' : 'status-soldout';
            $rowClass = $isAvailable ? '' : 'sold-out-row';
            $price = isset($coffee['price']) ? number_format((float)$coffee['price'], 2) : '0.00';
        ?>
            <tr class="<?php echo $rowClass; ?>">
                <td><?php echo htmlspecialchars($coffee['name'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($coffee['size'] ?? ''); ?></td>
                <td>$<?php echo htmlspecialchars($price); ?></td>
                <td class="<?php echo $statusClass; ?>"><?php echo htmlspecialchars($statusText); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

