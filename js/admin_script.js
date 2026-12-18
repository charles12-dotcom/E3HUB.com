document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.querySelector('.toggle-btn');
    const sidebar = document.querySelector('.sidebar-container');
    const sidebarClose = document.getElementById('sidebar-close');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const userBtn = document.getElementById('user-btn');
    const profileDetail = document.querySelector('.profile-detail');
    const rightContainer = document.querySelector('.right');

    function openSidebar() {
        if (sidebar) sidebar.classList.add('active');
        if (sidebarOverlay) sidebarOverlay.classList.add('active');
        document.body.classList.add('sidebar-open');
    }

    function closeSidebar() {
        if (sidebar) sidebar.classList.remove('active');
        if (sidebarOverlay) sidebarOverlay.classList.remove('active');
        document.body.classList.remove('sidebar-open');
    }

    function toggleSidebar() {
        if (sidebar && sidebar.classList.contains('active')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleSidebar();
        });
    }

    if (sidebarClose) {
        sidebarClose.addEventListener('click', function(e) {
            e.stopPropagation();
            closeSidebar();
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            closeSidebar();
        });
    }

    // Toggle user profile dropdown on mobile/touch
    if (userBtn && profileDetail) {
        userBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDetail.classList.toggle('active');
        });
    }

    // Close dropdowns and drawers when clicking outside
    document.addEventListener('click', function(e) {
        if (profileDetail && profileDetail.classList.contains('active')) {
            if (!rightContainer || !rightContainer.contains(e.target)) {
                profileDetail.classList.remove('active');
            }
        }
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSidebar();
            if (profileDetail) profileDetail.classList.remove('active');
        }
    });
});