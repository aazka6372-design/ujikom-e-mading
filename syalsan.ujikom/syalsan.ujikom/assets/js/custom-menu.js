// Custom Menu JavaScript for Role-based Navigation
document.addEventListener('DOMContentLoaded', function() {
    // Handle dropdown menu interactions
    const dropdownMenus = document.querySelectorAll('.main-menu ul li');
    
    dropdownMenus.forEach(function(menu) {
        const submenu = menu.querySelector('.submenu');
        
        if (submenu) {
            // Add click event for mobile
            menu.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
                }
            });
            
            // Add hover effects for desktop
            menu.addEventListener('mouseenter', function() {
                if (window.innerWidth > 768) {
                    submenu.style.opacity = '1';
                    submenu.style.visibility = 'visible';
                    submenu.style.transform = 'translateY(0)';
                }
            });
            
            menu.addEventListener('mouseleave', function() {
                if (window.innerWidth > 768) {
                    submenu.style.opacity = '0';
                    submenu.style.visibility = 'hidden';
                    submenu.style.transform = 'translateY(10px)';
                }
            });
        }
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.main-menu')) {
            const submenus = document.querySelectorAll('.submenu');
            submenus.forEach(function(submenu) {
                if (window.innerWidth <= 768) {
                    submenu.style.display = 'none';
                }
            });
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        const submenus = document.querySelectorAll('.submenu');
        submenus.forEach(function(submenu) {
            if (window.innerWidth > 768) {
                submenu.style.display = '';
                submenu.style.opacity = '';
                submenu.style.visibility = '';
                submenu.style.transform = '';
            }
        });
    });
    
    // Add active state to current page
    const currentPath = window.location.pathname;
    const menuLinks = document.querySelectorAll('.main-menu a');
    
    menuLinks.forEach(function(link) {
        if (link.getAttribute('href') && currentPath.includes(link.getAttribute('href'))) {
            link.parentElement.classList.add('active');
            
            // If it's a submenu item, also highlight parent
            const parentSubmenu = link.closest('.submenu');
            if (parentSubmenu) {
                parentSubmenu.parentElement.classList.add('active');
            }
        }
    });
});

// Add smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});