<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <div class="sidebar-header">
        <h2>Admin Panel</h2>
    </div>
    
    <nav class="sidebar-nav">
        <ul>
            <li>
                <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📊</span>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li class="nav-section">Courses & Lessons</li>
            
            <li>
                <a href="manage-courses.php" class="<?php echo $current_page == 'manage-courses.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📚</span>
                    <span>Manage Courses</span>
                </a>
            </li>
            
            <li>
                <a href="add-course.php" class="<?php echo $current_page == 'add-course.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">➕</span>
                    <span>Add Course</span>
                </a>
            </li>
            
            <li>
                <a href="manage-lessons.php" class="<?php echo $current_page == 'manage-lessons.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📖</span>
                    <span>Manage Lessons</span>
                </a>
            </li>
            
            <li>
                <a href="add-lesson.php" class="<?php echo $current_page == 'add-lesson.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📝</span>
                    <span>Add Lesson</span>
                </a>
            </li>
            
            <li class="nav-section">Categories & Quiz</li>
            
            <li>
                <a href="manage-categories.php" class="<?php echo $current_page == 'manage-categories.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📁</span>
                    <span>Manage Categories</span>
                </a>
            </li>
            
            <li>
                <a href="manage-quiz.php" class="<?php echo $current_page == 'manage-quiz.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">❓</span>
                    <span>Manage Quiz</span>
                </a>
            </li>
            
            <li>
                <a href="add-quiz.php" class="<?php echo $current_page == 'add-quiz.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">➕</span>
                    <span>Add Quiz Question</span>
                </a>
            </li>
            
            <li class="nav-section">Community & Content</li>
            
            <li>
                <a href="manage-comments.php" class="<?php echo $current_page == 'manage-comments.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">💬</span>
                    <span>Manage Comments</span>
                </a>
            </li>
            
            <li>
                <a href="manage-certificates.php" class="<?php echo $current_page == 'manage-certificates.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">🎓</span>
                    <span>Manage Certificates</span>
                </a>
            </li>
            
            <li>
                <a href="blog-dashboard.php" class="<?php echo $current_page == 'blog-dashboard.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📰</span>
                    <span>Blog Dashboard</span>
                </a>
            </li>
            
            <li>
                <a href="manage-blog-posts.php" class="<?php echo $current_page == 'manage-blog-posts.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📄</span>
                    <span>Manage Blog Posts</span>
                </a>
            </li>
            
            <li class="nav-section">Users & Settings</li>

			<li class="nav-section">Analytics & Reports</li>

			<li>
				<a href="analytics.php" class="<?php echo $current_page == 'analytics.php' ? 'active' : ''; ?>">
					<span class="nav-icon">📈</span>
					<span>Analytics Dashboard</span>
				</a>
			</li>
            <li>
                <a href="manage-users.php" class="<?php echo $current_page == 'manage-users.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">👥</span>
                    <span>Manage Users</span>
                </a>
            </li>
            
            <li>
                <a href="email-logs.php" class="<?php echo $current_page == 'email-logs.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">📧</span>
                    <span>Email Logs</span>
                </a>
            </li>
            
            <li>
                <a href="settings.php" class="<?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">⚙️</span>
                    <span>Settings</span>
                </a>
            </li>
            
            <li>
                <a href="database-backup.php" class="<?php echo $current_page == 'database-backup.php' ? 'active' : ''; ?>">
                    <span class="nav-icon">💾</span>
                    <span>Database Backup</span>
                </a>
            </li>
            
            <li class="nav-section">Quick Links</li>
            
            <li>
                <a href="../index.php" target="_blank">
                    <span class="nav-icon">🏠</span>
                    <span>View Website</span>
                </a>
            </li>
            
            <li>
                <a href="../logout.php">
                    <span class="nav-icon">🚪</span>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

<style>
.admin-sidebar {
    width: 260px;
    background: var(--bg-white);
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    overflow-y: auto;
    box-shadow: var(--shadow);
    z-index: 100;
}

.sidebar-header {
    padding: 1.5rem;
    background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
    color: white;
    text-align: center;
}

.sidebar-header h2 {
    margin: 0;
    font-size: 1.5rem;
}

.sidebar-nav {
    padding: 1rem 0;
}

.sidebar-nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-nav li {
    margin: 0;
}

.nav-section {
    padding: 0.8rem 1.5rem;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--text-light);
    letter-spacing: 0.5px;
    margin-top: 1rem;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 0.9rem 1.5rem;
    color: var(--text-dark);
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.sidebar-nav a:hover {
    background: var(--bg-light);
    border-left-color: var(--primary-color);
    color: var(--primary-color);
}

.sidebar-nav a.active {
    background: var(--bg-light);
    border-left-color: var(--primary-color);
    color: var(--primary-color);
    font-weight: 600;
}

.nav-icon {
    font-size: 1.2rem;
    width: 24px;
    text-align: center;
}

/* Scrollbar Styling */
.admin-sidebar::-webkit-scrollbar {
    width: 6px;
}

.admin-sidebar::-webkit-scrollbar-track {
    background: var(--bg-light);
}

.admin-sidebar::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 3px;
}

.admin-sidebar::-webkit-scrollbar-thumb:hover {
    background: var(--accent-color);
}

/* Mobile Responsive */
@media (max-width: 992px) {
    .admin-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .admin-sidebar.show {
        transform: translateX(0);
    }
}
</style>