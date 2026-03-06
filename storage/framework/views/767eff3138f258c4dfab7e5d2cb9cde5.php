<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ExpenseTrack - Authentication</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0d1117;
            --card-bg: rgba(22, 27, 34, 0.7);
            --input-bg: #1e242c;
            --text-main: #f0f6fc;
            --text-muted: #8b949e;
            --primary: #00d285;
            /* Emerald/Mint Green */
            --primary-hover: #00b975;
            --accent-cyan: #0ea5e9;
            --accent-amber: #f59e0b;
        }

        /* Light mode overrides */
        body.light-mode {
            --bg-color: #f8fafc;
            --card-bg: rgba(255, 255, 255, 0.8);
            --input-bg: #f1f5f9;
            --text-main: #0f172a;
            --text-muted: #64748b;
        }

        .theme-toggle {
            position: absolute;
            top: 24px;
            right: 24px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 100;
            color: var(--text-main);
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: scale(1.05);
        }

        body.light-mode .theme-toggle {
            background: rgba(0, 0, 0, 0.05);
            border-color: rgba(0, 0, 0, 0.1);
            color: var(--text-main);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 40px 20px;
        }

        /* Blurred Background Orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(120px);
            z-index: -1;
            opacity: 0.6;
        }

        .orb-1 {
            background: rgba(0, 210, 133, 0.4);
            width: 500px;
            height: 500px;
            top: -10%;
            right: -10%;
            animation: float 15s ease-in-out infinite alternate;
        }

        .orb-2 {
            background: rgba(14, 165, 233, 0.3);
            width: 400px;
            height: 400px;
            bottom: 10%;
            left: -5%;
            animation: float 12s ease-in-out infinite alternate-reverse;
        }

        .orb-3 {
            background: rgba(245, 158, 11, 0.2);
            width: 300px;
            height: 300px;
            top: 40%;
            left: 30%;
            animation: float 18s ease-in-out infinite alternate;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0) scale(1);
            }

            100% {
                transform: translate(50px, 50px) scale(1.1);
            }
        }

        /* Header Logo Section */
        .header {
            text-align: center;
            margin-bottom: 30px;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-icon {
            width: 64px;
            height: 64px;
            background: var(--primary);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            box-shadow: 0 10px 25px rgba(0, 210, 133, 0.3);
            position: relative;
        }

        .logo-icon .badge {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 14px;
            height: 14px;
            background: #ffffff;
            border-radius: 50%;
            border: 2px solid var(--primary);
        }

        .logo-icon svg {
            width: 32px;
            height: 32px;
            color: white;
        }

        .header h1 {
            font-size: 2.2rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .header h1 span {
            color: var(--text-main);
        }

        .header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* Auth Card */
        .auth-card {
            width: 100%;
            max-width: 480px;
            background: var(--card-bg);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            position: relative;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Dotted top border effect */
        .card-decorator {
            position: absolute;
            top: 0;
            left: 10%;
            right: 10%;
            height: 3px;
            background-image: linear-gradient(to right, var(--primary) 50%, transparent 50%);
            background-size: 15px 3px;
            background-repeat: repeat-x;
        }

        .card-decorator-bottom {
            position: absolute;
            bottom: 0;
            left: 10%;
            right: 10%;
            height: 3px;
            background-image: linear-gradient(to right, var(--text-muted) 50%, transparent 50%);
            background-size: 15px 3px;
            background-repeat: repeat-x;
            opacity: 0.2;
        }

        /* Features row */
        .features-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 24px;
            padding: 0 10px;
        }

        .feature-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .feature-item span {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .icon-analytics {
            color: var(--primary);
        }

        .icon-budgets {
            color: var(--accent-cyan);
        }

        .icon-savings {
            color: var(--accent-amber);
        }

        .divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
            margin: 24px 0;
        }

        /* Tabs */
        .tabs {
            display: flex;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 30px;
        }

        .tab {
            flex: 1;
            text-align: center;
            padding: 10px 0;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.3s;
        }

        .tab.active {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 210, 133, 0.3);
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            color: var(--text-muted);
            width: 18px;
            height: 18px;
        }

        .input-icon-right {
            position: absolute;
            right: 16px;
            color: var(--text-muted);
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .form-control {
            width: 100%;
            background: var(--input-bg);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 14px 16px 14px 44px;
            /* Space for left icon */
            color: var(--text-main);
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 210, 133, 0.15);
        }

        .form-control::placeholder {
            color: #525b6a;
        }

        /* Helpers row (Forgot pass / Remember me) */
        .helpers-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            margin-bottom: 24px;
        }

        .forgot-link {
            color: var(--primary);
            font-size: 0.9rem;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            font-size: 0.9rem;
            cursor: pointer;
        }

        .checkbox {
            appearance: none;
            width: 18px;
            height: 18px;
            border: 2px solid #525b6a;
            border-radius: 4px;
            background: transparent;
            cursor: pointer;
            position: relative;
            transition: all 0.2s;
        }

        .checkbox:checked {
            background: var(--primary);
            border-color: var(--primary);
        }

        .checkbox:checked::after {
            content: "";
            position: absolute;
            left: 4px;
            top: 1px;
            width: 4px;
            height: 8px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        .btn-submit {
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 14px rgba(0, 210, 133, 0.3);
        }

        .btn-submit:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 210, 133, 0.4);
        }

        .error-msg {
            color: #ef4444;
            font-size: 0.85rem;
            margin-top: 6px;
        }

        /* Footer Badges */
        .footer-badges {
            display: flex;
            gap: 24px;
            margin-top: 30px;
        }

        .badge-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .dot-green {
            background: var(--primary);
        }

        .dot-cyan {
            background: var(--accent-cyan);
        }

        .dot-purple {
            background: #a855f7;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>

    <!-- Theme Toggle -->
    <button class="theme-toggle" id="theme-toggle" aria-label="Toggle theme">
        <svg id="moon-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </svg>
        <svg id="sun-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            style="display: none;">
            <circle cx="12" cy="12" r="5"></circle>
            <line x1="12" y1="1" x2="12" y2="3"></line>
            <line x1="12" y1="21" x2="12" y2="23"></line>
            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
            <line x1="1" y1="12" x2="3" y2="12"></line>
            <line x1="21" y1="12" x2="23" y2="12"></line>
            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
        </svg>
    </button>

    <!-- Blurred Orbs Background -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="header">
        <div class="logo-icon">
            <div class="badge"></div>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"></path>
                <path d="M3 5v14a2 2 0 0 0 2 2h16v-5"></path>
                <path d="M18 12a2 2 0 0 0 0 4h4v-4Z"></path>
            </svg>
        </div>
        <h1><span>Expense</span>Track</h1>
        <p>Every penny counts, track them all</p>
    </div>

    <div class="auth-card">
        <div class="card-decorator"></div>
        <div class="card-decorator-bottom"></div>

        <div class="features-row">
            <div class="feature-item">
                <div class="feature-icon icon-analytics">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                        <polyline points="16 7 22 7 22 13"></polyline>
                    </svg>
                </div>
                <span>Analytics</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon icon-budgets">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>
                <span>Budgets</span>
            </div>
            <div class="feature-item">
                <div class="feature-icon icon-savings">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="1" x2="12" y2="23"></line>
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                </div>
                <span>Savings</span>
            </div>
        </div>

        <div class="divider"></div>

        <div class="tabs">
            <a href="<?php echo e(route('login')); ?>" class="tab <?php echo e(request()->routeIs('login') ? 'active' : ''); ?>">Sign In</a>
            <a href="<?php echo e(route('register')); ?>" class="tab <?php echo e(request()->routeIs('register') ? 'active' : ''); ?>">Sign
                Up</a>
        </div>

        <div class="auth-content">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <div class="footer-badges">
        <div class="badge-item">
            <span class="badge-dot dot-green"></span> Secure
        </div>
        <div class="badge-item">
            <span class="badge-dot dot-cyan"></span> Encrypted
        </div>
        <div class="badge-item">
            <span class="badge-dot dot-purple"></span> Private
        </div>
    </div>

    <script>
        const themeBtn = document.getElementById('theme-toggle');
        const moonIcon = document.getElementById('moon-icon');
        const sunIcon = document.getElementById('sun-icon');

        // Check for saved theme preference
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'light') {
            document.body.classList.add('light-mode');
            moonIcon.style.display = 'none';
            sunIcon.style.display = 'block';
        }

        themeBtn.addEventListener('click', () => {
            document.body.classList.toggle('light-mode');
            const isLight = document.body.classList.contains('light-mode');

            // Save preference
            localStorage.setItem('theme', isLight ? 'light' : 'dark');

            // Toggle icons
            if (isLight) {
                moonIcon.style.display = 'none';
                sunIcon.style.display = 'block';
            } else {
                moonIcon.style.display = 'block';
                sunIcon.style.display = 'none';
            }
        });
    </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\expense-tracker-backend\resources\views/layouts/guest.blade.php ENDPATH**/ ?>