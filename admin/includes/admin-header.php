<header class="admin-top-header">
    <div class="admin-header-content">
        <div class="admin-logo">
            <span class="logo-icon">🕉️</span>
            <span class="logo-text">Sanskrit Jagat Admin</span>
        </div>
        
        <div class="admin-header-right">
            <div class="admin-search">
                <input type="text" placeholder="खोजें..." id="adminSearch">
                <span class="search-icon">🔍</span>
            </div>
            
            <div class="admin-notifications">
                <button class="notification-btn" onclick="toggleNotifications()">
                    <span class="bell-icon">🔔</span>
                    <span class="notification-badge">3</span>
                </button>
                <div class="notifications-dropdown" id="notificationsDropdown">
                    <h4>सूचनाएं</h4>
                    <div class="notification-item">
                        <p><strong>नया छात्र</strong></p>
                        <small>5 मिनट पहले</small>
                    </div>
                    <div class="notification-item">
                        <p><strong>कोर्स पूर्ण</strong></p>
                        <small>1 घंटा पहले</small>
                    </div>
                    <div class="notification-item">
                        <p><strong>नया संदेश</strong></p>
                        <small>2 घंटे पहले</small>
                    </div>
                </div>
            </div>
            
            <div class="admin-user-menu">
                <button class="admin-user-btn" onclick="toggleAdminUserMenu()">
                    <span class="user-avatar">👤</span>
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <span class="dropdown-arrow">▼</span>
                </button>
                <div class="admin-user-dropdown" id="adminUserDropdown">
                    <a href="../index.php" target="_blank">
                        <span>🌐</span> View Site
                    </a>
                    <a href="../profile.php">
                        <span>👤</span> Profile
                    </a>
                    <a href="settings.php">
                        <span>⚙️</span> Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="../logout.php" onclick="return confirm('क्या आप लॉगआउट करना चाहते हैं?')">
                        <span>🚪</span> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
function toggleNotifications() {
    document.getElementById('notificationsDropdown').classList.toggle('show');
}

function toggleAdminUserMenu() {
    document.getElementById('adminUserDropdown').classList.toggle('show');
}

// Close dropdowns when clicking outside
window.addEventListener('click', function(e) {
    if (!e.target.matches('.notification-btn, .notification-btn *')) {
        var dropdown = document.getElementById('notificationsDropdown');
        if (dropdown && dropdown.classList.contains('show')) {
            dropdown.classList.remove('show');
        }
    }
    
    if (!e.target.matches('.admin-user-btn, .admin-user-btn *')) {
        var userDropdown = document.getElementById('adminUserDropdown');
        if (userDropdown && userDropdown.classList.contains('show')) {
            userDropdown.classList.remove('show');
        }
    }
});
</script>

<style>
.admin-top-header {
    background: var(--bg-white);
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 100;
    margin-left: 260px;
}

.admin-header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 2rem;
}

.admin-logo {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: bold;
    font-size: 1.2rem;
    color: var(--primary-color);
}

.logo-icon {
    font-size: 1.5rem;
}

.admin-header-right {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.admin-search {
    position: relative;
}

.admin-search input {
    padding: 0.5rem 2.5rem 0.5rem 1rem;
    border: 2px solid var(--border-color);
    border-radius: 20px;
    width: 250px;
    transition: all 0.3s ease;
}

.admin-search input:focus {
    outline: none;
    border-color: var(--primary-color);
    width: 300px;
}

.search-icon {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.5;
}

.admin-notifications {
    position: relative;
}

.notification-btn {
    background: none;
    border: none;
    cursor: pointer;
    position: relative;
    font-size: 1.5rem;
    padding: 0.5rem;
}

.notification-badge {
    position: absolute;
    top: 0;
    right: 0;
    background: var(--error-color);
    color: white;
    font-size: 0.7rem;
    padding: 0.2rem 0.4rem;
    border-radius: 10px;
    font-weight: bold;
}

.notifications-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    margin-top: 0.5rem;
    background: var(--bg-white);
    box-shadow: var(--shadow);
    border-radius: 8px;
    min-width: 300px;
    display: none;
    max-height: 400px;
    overflow-y: auto;
}

.notifications-dropdown.show {
    display: block;
}

.notifications-dropdown h4 {
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
    margin: 0;
}

.notification-item {
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
    cursor: pointer;
}

.notification-item:hover {
    background: var(--bg-light);
}

.notification-item p {
    margin: 0 0 0.3rem 0;
}

.notification-item small {
    color: var(--text-light);
    font-size: 0.85rem;
}

.admin-user-menu {
    position: relative;
}

.admin-user-btn {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: var(--bg-light);
    border: none;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.admin-user-btn:hover {
    background: var(--primary-color);
    color: white;
}

.user-avatar {
    font-size: 1.5rem;
}

.dropdown-arrow {
    font-size: 0.8rem;
}

.admin-user-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    margin-top: 0.5rem;
    background: var(--bg-white);
    box-shadow: var(--shadow);
    border-radius: 8px;
    min-width: 200px;
    display: none;
    overflow: hidden;
}

.admin-user-dropdown.show {
    display: block;
}

.admin-user-dropdown a {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    color: var(--text-dark);
    transition: all 0.3s ease;
}

.admin-user-dropdown a:hover {
    background: var(--bg-light);
    color: var(--primary-color);
}

.dropdown-divider {
    height: 1px;
    background: var(--border-color);
    margin: 0.5rem 0;
}

@media (max-width: 768px) {
    .admin-top-header {
        margin-left: 0;
    }
    
    .admin-search input {
        width: 150px;
    }
    
    .admin-search input:focus {
        width: 200px;
    }
    
    .user-name {
        display: none;
    }
}
</style>