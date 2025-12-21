document.addEventListener('DOMContentLoaded', () => {
    const navLinks = document.querySelectorAll('.nav-link');
    const hoverTracker = document.getElementById('nav-hover-tracker');
    const navContainer = document.getElementById('nav-container');

    if (!navLinks || navLinks.length === 0) return; // nothing to do

    function updateHoverTracker(link) {
        if (!link || !hoverTracker) return;

        const linkRect = link.getBoundingClientRect();
        const navRect = navContainer ? navContainer.getBoundingClientRect() : { left: 0 };

        hoverTracker.style.width = `${linkRect.width}px`;
        hoverTracker.style.transform = `translateX(${linkRect.left - navRect.left}px)`;
        hoverTracker.style.opacity = '1';
    }

    function setActiveLink() {
        const currentPage =
            window.location.pathname.split('/').pop() || 'dashboard.php';

        let active = null;

        navLinks.forEach(link => {
            link.classList.remove('active', 'bg-white', 'shadow-sm', 'text-blue-600');

            if (link.getAttribute('href')?.includes(currentPage)) {
                active = link;
            }
        });

        if (!active) active = navLinks[0];

        if (active) {
            active.classList.add('active', 'bg-white', 'shadow-sm', 'text-blue-600');
            updateHoverTracker(active);
        }
    }

    navLinks.forEach(link => {
        if (!link) return;

        link.addEventListener('mouseenter', () => {
            updateHoverTracker(link);
        });

        link.addEventListener('click', () => {
            navLinks.forEach(l => l && l.classList.remove('active', 'bg-white', 'shadow-sm', 'text-blue-600'));

            link.classList.add('active', 'bg-white', 'shadow-sm', 'text-blue-600');
            updateHoverTracker(link);
        });
    });

    window.addEventListener('resize', () => {
        const active = document.querySelector('.nav-link.active') || navLinks[0];
        if (active) updateHoverTracker(active);
    });

    setActiveLink();
});