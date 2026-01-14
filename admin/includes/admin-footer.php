<footer class="admin-footer">
    <div class="admin-footer-content">
        <div class="footer-left">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?> Admin Panel. All rights reserved.</p>
            <p class="footer-version">Version 1.0.0</p>
        </div>
        
        <div class="footer-center">
            <div class="footer-links">
                <a href="../index.php" target="_blank">View Site</a>
                <span class="separator">|</span>
                <a href="help.php">Help</a>
                <span class="separator">|</span>
                <a href="../contact.php" target="_blank">Support</a>
                <span class="separator">|</span>
                <a href="settings.php">Settings</a>
            </div>
        </div>
        
        <div class="footer-right">
            <div class="footer-stats">
                <span class="stat-item">
                    <?php
                    $online_admins = 1; // In real app, track active sessions
                    echo $online_admins;
                    ?> Admin Online
                </span>
                <span class="separator">•</span>
                <span class="stat-item">
                    Server: 
                    <?php
                    $load = sys_getloadavg();
                    echo round($load[0], 2);
                    ?>
                </span>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p class="made-with">Made with ❤️ for Education</p>
    </div>
</footer>

<!-- Back to Top Button -->
<button onclick="scrollToTop()" id="backToTopBtn" class="back-to-top" title="Top पर जाएं">
    ⬆️
</button>

<script>
// Back to top button
window.onscroll = function() {
    const btn = document.getElementById("backToTopBtn");
    if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
        btn.style.display = "block";
    } else {
        btn.style.display = "none";
    }
};

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Auto-hide success/error messages after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 5000);
    });
});

// Confirm before leaving page with unsaved changes
let formChanged = false;
document.querySelectorAll('form input, form textarea, form select').forEach(function(element) {
    element.addEventListener('change', function() {
        formChanged = true;
    });
});

document.querySelectorAll('form').forEach(function(form) {
    form.addEventListener('submit', function() {
        formChanged = false;
    });
});

window.addEventListener('beforeunload', function(e) {
    if (formChanged) {
        e.preventDefault();
        e.returnValue = '';
        return '';
    }
});
</script>

<style>
.admin-footer {
    background: var(--bg-white);
    border-top: 1px solid var(--border-color);
    margin-top: 3rem;
    padding: 1.5rem 2rem;
    margin-left: 260px;
}

.admin-footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.footer-left p {
    margin: 0;
    color: var(--text-light);
    font-size: 0.9rem;
}

.footer-version {
    font-size: 0.8rem !important;
    color: var(--text-light);
    margin-top: 0.3rem !important;
}

.footer-links {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.footer-links a {
    color: var(--text-dark);
    font-size: 0.9rem;
    transition: color 0.3s ease;
}

.footer-links a:hover {
    color: var(--primary-color);
}

.separator {
    color: var(--text-light);
}

.footer-stats {
    display: flex;
    gap: 0.5rem;
    align-items: center;
    font-size: 0.85rem;
    color: var(--text-light);
}

.stat-item {
    padding: 0.3rem 0.8rem;
    background: var(--bg-light);
    border-radius: 12px;
}

.footer-bottom {
    text-align: center;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid var(--border-color);
}

.made-with {
    margin: 0;
    color: var(--text-light);
    font-size: 0.9rem;
}

.back-to-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: var(--primary-color);
    color: white;
    border: none;
    border-radius: 50%;
    font-size: 1.5rem;
    cursor: pointer;
    display: none;
    z-index: 1000;
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
}

.back-to-top:hover {
    background: var(--accent-color);
    transform: translateY(-5px);
}

@media (max-width: 768px) {
    .admin-footer {
        margin-left: 0;
        padding: 1rem;
    }
    
    .admin-footer-content {
        flex-direction: column;
        text-align: center;
    }
    
    .footer-links {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .footer-stats {
        flex-direction: column;
    }
    
    .back-to-top {
        bottom: 20px;
        right: 20px;
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
    }
}
</style>