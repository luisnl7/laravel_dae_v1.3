document.addEventListener('DOMContentLoaded', function() {
    // Toggle sidebar en móvil
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    
    menuToggle.addEventListener('click', function() {
        sidebar.classList.toggle('show');
    });
    
    // Toggle submenus
    const menuItems = document.querySelectorAll('.menu-item');
    
    menuItems.forEach(item => {
        const link = item.querySelector('.menu-link');
        const submenu = item.querySelector('.submenu');
        
        if (submenu) {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                item.classList.toggle('active');
                
                // Close other open submenus
                menuItems.forEach(otherItem => {
                    if (otherItem !== item && otherItem.classList.contains('active')) {
                        otherItem.classList.remove('active');
                    }
                });
            });
        }
    });
    
    // Toggle notifications panel
    const notificationIcon = document.getElementById('notificationIcon');
    const notificationPanel = document.getElementById('notificationPanel');
    
    notificationIcon.addEventListener('click', function(e) {
        e.stopPropagation();
        notificationPanel.classList.toggle('show');
    });
    
    // Close notifications when clicking outside
    document.addEventListener('click', function() {
        notificationPanel.classList.remove('show');
    });
    
    // Prevent notifications panel from closing when clicking inside
    notificationPanel.addEventListener('click', function(e) {
        e.stopPropagation();
    });
    
    // Mark all as read
    const markAllRead = document.querySelector('.mark-all-read');
    if (markAllRead) {
        markAllRead.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.notification-item.unread').forEach(item => {
                item.classList.remove('unread');
            });
        });
    }
    
    // Responsive adjustments
    function handleResize() {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('show');
        }
    }
    
    window.addEventListener('resize', handleResize);
    handleResize();
});