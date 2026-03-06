

<?php $__env->startSection('content'); ?>
    <style>
        .page-header {
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .category-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            transition: all 0.2s;
        }

        .category-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
        }

        .cat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.05);
            color: var(--primary);
        }

        .cat-info h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .cat-type {
            font-size: 0.8rem;
            padding: 4px 8px;
            border-radius: 6px;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .type-income {
            background: rgba(0, 210, 133, 0.1);
            color: var(--primary);
        }

        .type-expense {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }
    </style>

    <div class="page-header">
        <div>
            <h1 class="page-title">Categories</h1>
            <p style="color: var(--text-muted)">Organize your transactions with categories.</p>
        </div>
    </div>

    <div class="category-grid">
        <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="glass-card category-card">
                <div class="cat-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                    </svg>
                </div>
                <div class="cat-info">
                    <h3><?php echo e($category->name); ?></h3>
                    <span class="cat-type <?php echo e($category->type == 'income' ? 'type-income' : 'type-expense'); ?>">
                        <?php echo e($category->type); ?>

                    </span>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="glass-card" style="grid-column: 1 / -1; text-align: center; padding: 60px;">
                <p style="color: var(--text-muted)">No categories found.</p>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\expense-tracker-backend\resources\views/categories/index.blade.php ENDPATH**/ ?>