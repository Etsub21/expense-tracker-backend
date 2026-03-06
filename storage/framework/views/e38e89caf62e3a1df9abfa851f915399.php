<?php $__env->startSection('content'); ?>
    <style>
        .page-header {
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 1rem;
        }

        /* Summary Cards */
        .summary-card {
            padding: 24px;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }

        .summary-card-total {
            background: linear-gradient(135deg, var(--primary) 0%, #059669 100%);
            color: white;
            border: none;
        }

        .summary-card-total::after {
            content: "";
            position: absolute;
            top: -20%;
            right: -10%;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .total-icon {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .income-icon {
            background: rgba(0, 210, 133, 0.1);
            color: var(--primary);
        }

        .expense-icon {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .summary-title {
            font-size: 0.95rem;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .summary-card-total .summary-title {
            color: rgba(255, 255, 255, 0.9);
        }

        .summary-card:not(.summary-card-total) .summary-title {
            color: var(--text-muted);
        }

        .summary-amount {
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -1px;
        }

        /* Section Headers */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-main);
        }

        .btn-action {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-action:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
        }

        /* Transaction List */
        .transaction-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .transaction-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            transition: all 0.2s;
        }

        .transaction-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .t-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .t-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .t-icon.food {
            background: rgba(245, 158, 11, 0.1);
            color: var(--accent-amber);
        }

        .t-icon.salary {
            background: rgba(0, 210, 133, 0.1);
            color: var(--primary);
        }

        .t-icon.bills {
            background: rgba(14, 165, 233, 0.1);
            color: var(--accent-cyan);
        }

        .t-icon.shopping {
            background: rgba(168, 85, 247, 0.1);
            color: #a855f7;
        }

        .t-details h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 4px;
        }

        .t-details p {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .t-amount {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .t-amount.positive {
            color: var(--primary);
        }

        .t-amount.negative {
            color: var(--text-main);
        }

        /* Chart Placeholder */
        .chart-placeholder {
            width: 100%;
            height: 250px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            padding: 20px 0 0 0;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
        }

        .bar {
            width: 8%;
            background: var(--primary);
            border-radius: 6px 6px 0 0;
            opacity: 0.8;
        }

        .bar.alt {
            background: var(--accent-cyan);
        }

        @media (max-width: 600px) {
            .page-title {
                font-size: 1.6rem;
            }

            .summary-card {
                padding: 16px;
            }

            .summary-amount {
                font-size: 1.8rem;
            }

            .summary-icon {
                width: 40px;
                height: 40px;
                margin-bottom: 12px;
            }

            .summary-card-total::after {
                width: 100px;
                height: 100px;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .transaction-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .t-amount {
                align-self: flex-end;
            }

            .chart-placeholder {
                height: 180px;
            }
        }
    </style>

    <div class="page-header">
        <h1 class="page-title">Overview</h1>
        <p class="page-subtitle">Welcome back, <?php echo e(auth()->user()->name); ?>! Here's your financial summary.</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid-3">
        <!-- Total Balance -->
        <div class="summary-card summary-card-total">
            <div class="summary-icon total-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                    <path d="M12 12h.01"></path>
                    <path d="M17 12h.01"></path>
                    <path d="M7 12h.01"></path>
                </svg>
            </div>
            <div class="summary-title">Total Balance</div>
            <div class="summary-amount">$<?php echo e(number_format($totalBalance, 2)); ?></div>
        </div>

        <!-- Total Income -->
        <div class="glass-card summary-card">
            <div class="summary-icon income-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                    <polyline points="16 7 22 7 22 13"></polyline>
                </svg>
            </div>
            <div class="summary-title">Monthly Income</div>
            <div class="summary-amount" style="color: var(--primary)">$<?php echo e(number_format($monthlyIncome, 2)); ?></div>
        </div>

        <!-- Total Expense -->
        <div class="glass-card summary-card">
            <div class="summary-icon expense-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline>
                    <polyline points="16 17 22 17 22 11"></polyline>
                </svg>
            </div>
            <div class="summary-title">Monthly Expense</div>
            <div class="summary-amount" style="color: var(--danger)">$<?php echo e(number_format($monthlyExpense, 2)); ?></div>
        </div>
    </div>

    <div class="grid-2-1">
        <!-- Main Chart Section -->
        <div class="glass-card">
            <div class="section-header">
                <h2 class="section-title">Income vs Expense</h2>
                <select
                    style="background: var(--input-bg); color: var(--text-main); border: 1px solid rgba(255,255,255,0.1); padding: 5px 10px; border-radius: 8px; outline: none;">
                    <option>This Month</option>
                    <option>Last Month</option>
                    <option>This Year</option>
                </select>
            </div>
            <!-- Mock Chart -->
            <div class="chart-placeholder">
                <div class="bar" style="height: 40%"></div>
                <div class="bar alt" style="height: 20%"></div>
                <div class="bar" style="height: 60%"></div>
                <div class="bar alt" style="height: 35%"></div>
                <div class="bar" style="height: 80%"></div>
                <div class="bar alt" style="height: 50%"></div>
                <div class="bar" style="height: 45%"></div>
                <div class="bar alt" style="height: 90%"></div>
                <div class="bar" style="height: 70%"></div>
            </div>
            <div
                style="display: flex; justify-content: space-between; margin-top: 10px; color: var(--text-muted); font-size: 0.8rem;">
                <span>1st</span>
                <span>5th</span>
                <span>10th</span>
                <span>15th</span>
                <span>20th</span>
                <span>25th</span>
                <span>30th</span>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="glass-card">
            <div class="section-header">
                <h2 class="section-title">Recent Transactions</h2>
                <a href="<?php echo e(route('transactions.create')); ?>" class="btn-action" style="text-decoration: none;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Add
                </a>
            </div>

            <div class="transaction-list">
                <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="transaction-item">
                        <div class="t-info">
                            <div class="t-icon" style="background: rgba(var(--primary-rgb), 0.1); color: var(--primary)">
                                <?php if($transaction->type == 'income'): ?>
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>
                                <?php else: ?>
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 17 13.5 8.5 8.5 13.5 2 7"></polyline><polyline points="16 17 22 17 22 11"></polyline></svg>
                                <?php endif; ?>
                            </div>
                            <div class="t-details">
                                <h4><?php echo e($transaction->note ?: ($transaction->category ? $transaction->category->name : 'No Category')); ?></h4>
                                <p><?php echo e($transaction->category ? $transaction->category->name : 'Uncategorized'); ?> • <?php echo e(\Carbon\Carbon::parse($transaction->date)->format('M d, Y')); ?></p>
                            </div>
                        </div>
                        <div class="t-amount <?php echo e($transaction->type == 'income' ? 'positive' : 'negative'); ?>">
                            <?php echo e($transaction->type == 'income' ? '+' : '-'); ?>$<?php echo e(number_format($transaction->amount, 2)); ?>

                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div style="text-align: center; padding: 40px 20px; color: var(--text-muted);">
                        <div style="margin-bottom: 16px; opacity: 0.5;">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <line x1="2" y1="10" x2="22" y2="10"></line>
                            </svg>
                        </div>
                        <p>No transactions yet. Start by adding your first one!</p>
                        <a href="<?php echo e(route('transactions.create')); ?>" class="btn-action" style="display: inline-flex; margin-top: 15px; text-decoration: none;">Add Transaction</a>
                    </div>
                <?php endif; ?>
            </div>
            <div style="text-align: center; margin-top: 16px;">
                <a href="<?php echo e(route('transactions.index')); ?>" style="color: var(--primary); text-decoration: none; font-size: 0.9rem; font-weight: 500;">View
                    All Transactions</a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\expense-tracker-backend\resources\views/dashboard.blade.php ENDPATH**/ ?>