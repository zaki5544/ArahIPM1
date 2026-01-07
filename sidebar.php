<style>
    /* Modern Sidebar Styling */
    .sb-sidenav {
        background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%) !important;
        box-shadow: 2px 0 15px rgba(0, 0, 0, 0.08);
        border-right: 1px solid #e9ecef;
    }

    /* Sidebar Header Styling */
    .sb-sidenav-menu-heading {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #667eea;
        padding: 1.5rem 1rem 0.5rem;
        margin: 0;
        background: linear-gradient(90deg, #667eea 0%, transparent 100%);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Navigation Links */
    .sb-sidenav .nav-link {
        padding: 0.9rem 1rem;
        margin: 0.3rem 0.8rem;
        border-radius: 12px;
        color: #495057;
        font-weight: 500;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
    }

    /* Nav Link Hover Effect */
    .sb-sidenav .nav-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
        background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        transform: scaleY(0);
        transition: transform 0.3s ease;
        border-radius: 0 4px 4px 0;
    }

    .sb-sidenav .nav-link:hover::before {
        transform: scaleY(1);
    }

    .sb-sidenav .nav-link:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.05) 100%);
        color: #667eea;
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
    }

    /* Active Link */
    .sb-sidenav .nav-link.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        transform: translateX(5px);
    }

    .sb-sidenav .nav-link.active::before {
        transform: scaleY(1);
        background: white;
    }

    .sb-sidenav .nav-link.active .sb-nav-link-icon {
        color: white;
    }

    /* Icon Styling */
    .sb-nav-link-icon {
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 0.75rem;
        font-size: 1.1rem;
        color: #667eea;
        background: rgba(102, 126, 234, 0.1);
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .sb-sidenav .nav-link:hover .sb-nav-link-icon {
        background: rgba(102, 126, 234, 0.2);
        transform: rotate(5deg) scale(1.1);
    }

    .sb-sidenav .nav-link.active .sb-nav-link-icon {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        transform: scale(1.05);
    }

    /* Divider Styling */
    .sb-sidenav hr {
        border: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent 0%, #e9ecef 50%, transparent 100%);
        margin: 0.8rem 1rem;
        opacity: 0.5;
    }

    /* Footer Styling */
    .sb-sidenav-footer {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.2rem 1rem;
        border-top: none !important;
        margin-top: auto;
        box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .sb-sidenav-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
        pointer-events: none;
    }

    .sb-sidenav-footer .small {
        font-size: 0.7rem;
        font-weight: 500;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.3rem;
        position: relative;
    }

    .sb-sidenav-footer > div:last-child {
        font-size: 0.95rem;
        font-weight: 600;
        position: relative;
        display: flex;
        align-items: center;
    }

    .sb-sidenav-footer > div:last-child::before {
        content: '👤';
        margin-right: 0.5rem;
        font-size: 1.2rem;
    }

    /* User Badge Animation */
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }

    .sb-sidenav-footer > div:last-child::after {
        content: '';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 8px;
        height: 8px;
        background: #4ade80;
        border-radius: 50%;
        animation: pulse 2s infinite;
        box-shadow: 0 0 8px #4ade80;
    }

    /* Navigation Section Animation */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-10px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .sb-sidenav .nav-link {
        animation: slideIn 0.4s ease-out;
        animation-fill-mode: both;
    }

    .sb-sidenav .nav-link:nth-child(1) { animation-delay: 0.05s; }
    .sb-sidenav .nav-link:nth-child(2) { animation-delay: 0.1s; }
    .sb-sidenav .nav-link:nth-child(3) { animation-delay: 0.15s; }
    .sb-sidenav .nav-link:nth-child(4) { animation-delay: 0.2s; }
    .sb-sidenav .nav-link:nth-child(5) { animation-delay: 0.25s; }
    .sb-sidenav .nav-link:nth-child(6) { animation-delay: 0.3s; }
    .sb-sidenav .nav-link:nth-child(7) { animation-delay: 0.35s; }
    .sb-sidenav .nav-link:nth-child(8) { animation-delay: 0.4s; }

    /* Scrollbar Styling */
    .sb-sidenav-menu::-webkit-scrollbar {
        width: 6px;
    }

    .sb-sidenav-menu::-webkit-scrollbar-track {
        background: #f1f3f5;
    }

    .sb-sidenav-menu::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
    }

    .sb-sidenav-menu::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(180deg, #764ba2 0%, #667eea 100%);
    }

    /* Badge for notifications (optional enhancement) */
    .nav-badge {
        position: absolute;
        top: 0.5rem;
        right: 1rem;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        font-size: 0.65rem;
        padding: 0.2rem 0.5rem;
        border-radius: 10px;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(245, 87, 108, 0.3);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .sb-sidenav .nav-link {
            margin: 0.2rem 0.5rem;
            padding: 0.8rem 0.8rem;
        }
        
        .sb-nav-link-icon {
            width: 30px;
            height: 30px;
            margin-right: 0.5rem;
        }
    }
</style>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion bg-light" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <!-- Home Section -->
                    <div class="sb-sidenav-menu-heading">🏠 Home</div>
                    <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>" 
                       href="<?= $main_url ?>index.php">
                        <div class="sb-nav-link-icon">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        Dashboard
                    </a>
                    
                    <hr class="mb-0">
                    
                    <!-- Admin Section -->
                    <div class="sb-sidenav-menu-heading">⚙️ Admin</div>
                    <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'add-user.php') ? 'active' : '' ?>" 
                       href="<?= $main_url ?>user/add-user.php">
                        <div class="sb-nav-link-icon">
                            <i class="fa-regular fa-user"></i>
                        </div>
                        User Management
                    </a>
                    <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'password.php') ? 'active' : '' ?>" 
                       href="<?= $main_url ?>user/password.php">
                        <div class="sb-nav-link-icon">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        Ganti Password
                    </a>
                    
                    <hr class="mb-0">
                    
                    <!-- Data Section -->
                    <div class="sb-sidenav-menu-heading">📊 Data</div>
                    <a class="nav-link <?= (strpos($_SERVER['PHP_SELF'], 'anggota') !== false) ? 'active' : '' ?>" 
                       href="<?= $main_url ?>anggota/anggota.php">
                        <div class="sb-nav-link-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        Anggota
                    </a>
                    <a class="nav-link <?= (strpos($_SERVER['PHP_SELF'], 'pembina') !== false) ? 'active' : '' ?>" 
                       href="<?= $main_url ?>pembina/pembina.php">
                        <div class="sb-nav-link-icon">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        Penanggung Jawab
                    </a>
                    <a class="nav-link <?= (strpos($_SERVER['PHP_SELF'], 'bidang') !== false) ? 'active' : '' ?>" 
                       href="<?= $main_url ?>bidang/bidang.php">
                        <div class="sb-nav-link-icon">
                            <i class="fa-solid fa-bars-progress"></i>
                        </div>
                        Bidang
                    </a>
                    <a class="nav-link <?= (strpos($_SERVER['PHP_SELF'], 'proker') !== false) ? 'active' : '' ?>" 
                       href="<?= $main_url ?>proker/proker.php">
                        <div class="sb-nav-link-icon">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        Program Kerja
                    </a>
                    
                    <hr class="mb-0">
                </div>
            </div>
            
            <!-- Enhanced Footer -->
            <div class="sb-sidenav-footer">
                <div class="small">Logged in as</div>
                <div><?= $_SESSION["ssUser"] ?></div>
            </div>
        </nav>
    </div>

    <script>
        // Add smooth scrolling for sidebar
        document.addEventListener('DOMContentLoaded', function() {
            const sidenavMenu = document.querySelector('.sb-sidenav-menu');
            if (sidenavMenu) {
                sidenavMenu.style.scrollBehavior = 'smooth';
            }

            // Add ripple effect on nav links
            const navLinks = document.querySelectorAll('.sb-sidenav .nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Create ripple element
                    const ripple = document.createElement('span');
                    ripple.style.position = 'absolute';
                    ripple.style.borderRadius = '50%';
                    ripple.style.background = 'rgba(255, 255, 255, 0.6)';
                    ripple.style.width = ripple.style.height = '100px';
                    ripple.style.marginLeft = '-50px';
                    ripple.style.marginTop = '-50px';
                    ripple.style.animation = 'ripple 0.6s';
                    ripple.style.pointerEvents = 'none';
                    
                    const rect = this.getBoundingClientRect();
                    ripple.style.left = e.clientX - rect.left + 'px';
                    ripple.style.top = e.clientY - rect.top + 'px';
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
        });
    </script>

    <style>
        @keyframes ripple {
            from {
                opacity: 1;
                transform: scale(0);
            }
            to {
                opacity: 0;
                transform: scale(2);
            }
        }
    </style>