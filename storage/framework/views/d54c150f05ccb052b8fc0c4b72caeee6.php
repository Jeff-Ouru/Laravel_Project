<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory Alert</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #dc3545; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background-color: #f8f9fa; }
        .item { background-color: white; padding: 15px; margin: 10px 0; border-left: 4px solid #dc3545; }
        .item.expired { border-left-color: #fd7e14; }
        .section-title { font-size: 18px; font-weight: bold; margin-top: 20px; margin-bottom: 10px; padding-bottom: 10px; border-bottom: 2px solid #dc3545; }
        .section-title.expired { border-bottom-color: #fd7e14; color: #fd7e14; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚠️ Pharmacy Inventory Alert</h1>
            <p>Inventory Management System</p>
        </div>

        <div class="content">
            <p>Dear Pharmacy Administrator,</p>

            <!-- Low Stock Section -->
            <?php if($lowStockItems && count($lowStockItems) > 0): ?>
            <div class="section-title">🚨 Low Stock Items</div>
            <p>The following inventory items are currently running low on stock and require restocking:</p>

            <?php $__currentLoopData = $lowStockItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="item">
                <h3><?php echo e($item->item_name); ?> (<?php echo e($item->item_code); ?>)</h3>
                <p><strong>Current Stock:</strong> <?php echo e($item->quantity); ?> <?php echo e($item->unit); ?></p>
                <p><strong>Reorder Level:</strong> <?php echo e($item->reorder_level); ?> <?php echo e($item->unit); ?></p>
                <p><strong>Category:</strong> <?php echo e($item->category); ?></p>
                <p><strong>Supplier:</strong> <?php echo e($item->supplier ?: 'Not specified'); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <p>Please review these items and consider restocking to avoid stockouts.</p>
            <?php endif; ?>

            <!-- Expired Items Section -->
            <?php if($expiredItems && count($expiredItems) > 0): ?>
            <div class="section-title expired">⚠️ Expired Medications</div>
            <p>The following medications have <strong>expired</strong> and must be removed from inventory immediately:</p>

            <?php $__currentLoopData = $expiredItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="item expired">
                <h3><?php echo e($item->item_name); ?> (<?php echo e($item->item_code); ?>)</h3>
                <p><strong>Current Stock:</strong> <?php echo e($item->quantity); ?> <?php echo e($item->unit); ?></p>
                <p><strong>Expiry Date:</strong> <?php echo e($item->expiry_date->format('Y-m-d')); ?></p>
                <p><strong>Category:</strong> <?php echo e($item->category); ?></p>
                <p><strong>Supplier:</strong> <?php echo e($item->supplier ?: 'Not specified'); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <p><strong style="color: #fd7e14;">Action Required:</strong> Remove these expired items from shelves immediately to ensure patient safety and compliance.</p>
            <?php endif; ?>

            <p>You can view the full inventory at: <a href="<?php echo e(url('/inventory')); ?>"><?php echo e(url('/inventory')); ?></a></p>

            <p>Best regards,<br>
            Pharmacy Inventory Management System</p>
        </div>

        <div class="footer">
            <p>This is an automated notification from your Pharmacy Inventory System.</p>
            <p><?php echo e(now()->format('Y-m-d H:i:s')); ?></p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Users\USER\Desktop\IS-PROJECT\Pharmacy_APP\resources\views/emails/low_stock_notification.blade.php ENDPATH**/ ?>