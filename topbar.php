 <style>
      .top-bar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 90px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 30px;
        z-index: 1000;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      }

        .top-bar:hover {
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 24px;
            flex: 1;
        }

        .logo-wrapper {
            position: relative;
            transition: transform 0.3s ease;
        }

        .logo-wrapper:hover {
            transform: scale(1.05);
        }

        .top-logo {
            height: 60px;
            width: auto;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
            transition: filter 0.3s ease;
        }

        .clinic-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .clinic-id {
            font-size: 24px;
            font-weight: 600;
            color: #1a202c;
            font-family: 'Inter', sans-serif;
            letter-spacing: -0.5px;
            transition: color 0.3s ease;
        }

        .clinic-address {
            font-size: 14px;
            font-weight: 400;
            color: #64748b;
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.1px;
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .nav-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .nav-btn.primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
        }

        .nav-btn.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
        }

        .nav-btn.secondary {
            background: rgba(100, 116, 139, 0.1);
            color: #475569;
            border: 1px solid rgba(100, 116, 139, 0.2);
        }

        .nav-btn.secondary:hover {
            background: rgba(100, 116, 139, 0.15);
            transform: translateY(-1px);
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 4px;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .menu-toggle:hover {
            background: rgba(100, 116, 139, 0.1);
        }

        .menu-toggle span {
            width: 24px;
            height: 2px;
            background: #475569;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .status-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(34, 197, 94, 0.1);
            border-radius: 20px;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        .status-text {
            font-size: 12px;
            font-weight: 500;
            color: #15803d;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .top-bar {
                padding: 0 20px;
                height: 80px;
            }

            .logo-container {
                gap: 16px;
            }

            .top-logo {
                height: 50px;
            }

            .clinic-id {
                font-size: 20px;
            }

            .clinic-address {
                font-size: 12px;
            }

            .nav-actions {
                display: none;
            }

            .menu-toggle {
                display: flex;
            }
        }

        @media (max-width: 480px) {
            .top-bar {
                padding: 0 16px;
            }

            .clinic-info {
                gap: 2px;
            }

            .clinic-id {
                font-size: 18px;
            }
        }

    </style>
</head>
<body>
    <div class="top-bar">
        <div class="logo-container">
            <div class="logo-wrapper">
                 <img src="img/logo.png" alt="MyPekaa Logo" class="top-logo" />
            </div>
            <div class="clinic-info">
                <div class="clinic-id"><span class="id-clinic"></span></div>
                <div class="clinic-address">123 Healthcare Street, Medical District</div>
            </div>
        </div>
        
        <div class="nav-actions">
            <div class="status-indicator">
                <div class="status-dot"></div>
                <span class="status-text">Online</span>
            </div>
            <button class="nav-btn secondary">Dashboard</button>
            <button class="nav-btn primary">Book Appointment</button>
        </div>

        <div class="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>


    <script>
        // Add scroll effect to topbar
        window.addEventListener('scroll', () => {
            const topbar = document.querySelector('.top-bar');
            if (window.scrollY > 20) {
                topbar.style.background = 'rgba(255, 255, 255, 0.98)';
                topbar.style.boxShadow = '0 12px 40px rgba(0, 0, 0, 0.12)';
            } else {
                topbar.style.background = 'rgba(255, 255, 255, 0.95)';
                topbar.style.boxShadow = '0 8px 32px rgba(0, 0, 0, 0.08)';
            }
        });

        // Mobile menu toggle functionality
        const menuToggle = document.querySelector('.menu-toggle');
        const navActions = document.querySelector('.nav-actions');
        
        menuToggle.addEventListener('click', () => {
            navActions.style.display = navActions.style.display === 'flex' ? 'none' : 'flex';
        });
    </script>
</body>
</html>