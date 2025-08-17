<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
  
  <style>
    /* TOPBAR STYLES */
    .top-bar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 80px;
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

    .logo-container {
      display: flex;
      align-items: center;
      gap: 20px;
      flex: 1;
    }

    .top-logo {
      height: 50px;
      width: auto;
      filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
    }

    .clinic-info {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .clinic-id {
      font-size: 20px;
      font-weight: 600;
      color: #1a202c;
      letter-spacing: -0.5px;
      font-family: 'Inter', sans-serif;
    }

    .clinic-address {
      font-size: 12px;
      font-weight: 400;
      color: #64748b;
      opacity: 0.8;
      font-family: 'Inter', sans-serif;
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .status-indicator {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 6px 12px;
      background: rgba(34, 197, 94, 0.1);
      border-radius: 20px;
      border: 1px solid rgba(34, 197, 94, 0.2);
    }

    .status-dot {
      width: 6px;
      height: 6px;
      background: #22c55e;
      border-radius: 50%;
      animation: pulse 2s infinite;
    }

    .status-text {
      font-size: 11px;
      font-weight: 500;
      color: #15803d;
      font-family: 'Inter', sans-serif;
    }

    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.5; }
    }

    /* SIDEBAR STYLES */
    .sidebar {
      position: fixed;
      left: 0;
      top: 80px;
      width: 280px;
      height: calc(100vh - 80px);
      background: linear-gradient(180deg, rgba(51, 51, 110, 0.95) 0%, rgba(51, 51, 110, 0.85) 100%);
      backdrop-filter: blur(10px);
      overflow-y: auto;
      padding: 30px 20px;
      color: white;
      z-index: 999;
      transition: width 0.3s ease;
      border-right: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar.collapsed {
      width: 80px;
    }

    .toggle-btn {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: white;
      font-size: 18px;
      border-radius: 8px;
      padding: 10px;
      cursor: pointer;
      position: absolute;
      top: 20px;
      right: 20px;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
    }

    .toggle-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: scale(1.05);
    }

    .divider {
      border: none;
      height: 1px;
      background: rgba(255, 255, 255, 0.2);
      margin: 25px 0;
      border-radius: 5px;
    }

    .menu {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .menu li {
      margin-bottom: 8px;
    }

    .menu a {
      text-decoration: none;
      color: #ffffff;
      font-weight: 500;
      display: flex;
      align-items: center;
      padding: 14px 16px;
      border-radius: 12px;
      transition: all 0.3s ease;
      font-size: 15px;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      font-family: 'Inter', sans-serif;
    }

    .menu a i {
      margin-right: 12px;
      min-width: 20px;
      text-align: center;
      font-size: 16px;
    }

    /* Style Logout Link Red */
    .menu a[href="index.php"] {
      color: #ff4444;
    }

    .menu a[href="index.php"] i {
      color: #ff4444;
    }

    .menu a:hover {
      background-color: rgba(255, 255, 0.25);
      transform: translateX(8px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .menu a[href="index.php"]:hover {
      color: #cc3333;
    }

    .menu a[href="index.php"]:hover i {
      color: #cc3333;
    }

    .sidebar.collapsed .menu-text {
      display: none;
    }

    .sidebar.collapsed .menu a {
      justify-content: center;
      padding: 14px 10px;
    }

    .sidebar.collapsed .menu a i {
      margin-right: 0;
    }

    /* MOBILE RESPONSIVE */
    .mobile-menu-btn {
      display: none;
      background: none;
      border: none;
      font-size: 20px;
      color: #4a5568;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .top-bar {
        padding: 0 20px;
        height: 70px;
      }

      .top-logo {
        height: 40px;
      }

      .clinic-id {
        font-size: 16px;
      }

      .clinic-address {
        font-size: 11px;
      }

      .nav-actions {
        display: none;
      }

      .mobile-menu-btn {
        display: block;
      }

      .sidebar {
        top: 70px;
        height: calc(100vh - 70px);
        transform: translateX(-100%);
        width: 280px;
      }

      .sidebar.mobile-open {
        transform: translateX(0);
      }

      .sidebar.collapsed {
        width: 280px;
      }
    }
  </style>
</head>
<body>
  <!-- TOP BAR -->
  <div class="top-bar">
    <div class="logo-container">
      <img src="img/logo.png" alt="MyPekaa Logo" class="top-logo" />
      <div class="clinic-info">
        <div class="clinic-id"><span class="id-clinic">Loading...</span></div>
        <div class="clinic-address"><span class="address-clinic">123 Healthcare Street, Medical District</span></div>
      </div>
    </div>
    
    <div class="nav-actions">
      <div class="status-indicator">
        <div class="status-dot"></div>
        <span class="status-text">Online</span>
      </div>
    </div>

    <button class="mobile-menu-btn" onclick="toggleMobileSidebar()">
      <i class="fas fa-bars"></i>
    </button>
  </div>

  <!-- SIDEBAR -->
  <nav class="sidebar collapsed" id="sidebar">
    <button class="toggle-btn" onclick="toggleSidebar()">
      <i class="fas fa-bars"></i>
    </button>
    
    <hr class="divider" />

    <ul class="menu">
      <li><a href="main.php"><i class="fas fa-home"></i><span class="menu-text">Halaman Utama</span></a></li>
      <li><a href="appt.php"><i class="fas fa-calendar-alt"></i><span class="menu-text">Temu Janji</span></a></li>
      <li><a href="check_child.php"><i class="fas fa-child"></i><span class="menu-text">Semakan Maklumat Anak</span></a></li>
      <li><a href="register_child.php"><i class="fas fa-file-alt"></i><span class="menu-text">Pendaftaran</span></a></li>
      <li><a href="index.php" onclick="return confirm('Adakah anda pasti mahu log keluar?')"><i class="fas fa-sign-out-alt"></i><span class="menu-text">Logout</span></a></li>
    </ul>
  </nav>

  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const mainContent = document.querySelector('.main-content');
      sidebar.classList.toggle('collapsed');
      if (mainContent) {
        mainContent.classList.toggle('collapsed');
      }
    }

    function toggleMobileSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('mobile-open');
    }
  </script>
</body>
</html>

  <script>
    // Sidebar Toggle Functions
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('collapsed');
      
      // Trigger custom event for main content to adjust
      window.dispatchEvent(new CustomEvent('sidebarToggle', {
        detail: { collapsed: sidebar.classList.contains('collapsed') }
      }));
    }

    function toggleMobileSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('mobile-open');
    }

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

    // Close mobile sidebar when clicking outside
    document.addEventListener('click', (e) => {
      const sidebar = document.getElementById('sidebar');
      const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
      
      if (window.innerWidth <= 768 && 
          !sidebar.contains(e.target) && 
          !mobileMenuBtn.contains(e.target)) {
        sidebar.classList.remove('mobile-open');
      }
    });

    // Firebase integration for clinic info
    window.addEventListener('DOMContentLoaded', () => {
      // Get the saved clinic ID
      const clinicId = localStorage.getItem("id");

      // Inject it into the element
      if (clinicId) {
        const idElement = document.querySelector('.id-clinic');
        if (idElement) {
          idElement.textContent = `${clinicId}`;
        }
      }
    });
  </script>
</body>
</html>