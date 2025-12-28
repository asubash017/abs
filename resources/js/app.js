// import './bootstrap';
import "flowbite";

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function () {
    // Mobile sidebar toggle
    const sidebar = document.getElementById('sidebar');
    const toggleSidebarMobile = document.getElementById('toggleSidebarMobile');
    const toggleSidebarMobileHamburger = document.getElementById('toggleSidebarMobileHamburger');
    const toggleSidebarMobileClose = document.getElementById('toggleSidebarMobileClose');

    toggleSidebarMobile?.addEventListener('click', function () {
        sidebar.classList.toggle('hidden');
        toggleSidebarMobileHamburger.classList.toggle('hidden');
        toggleSidebarMobileClose.classList.toggle('hidden');
    });

    // Desktop sidebar toggle
    const toggleSidebarDesktop = document.getElementById('toggleSidebarDesktop');
    const mainContent = document.getElementById('main-content');

    toggleSidebarDesktop?.addEventListener('click', function () {
        sidebar.classList.toggle('hidden');
        if (sidebar.classList.contains('hidden')) {
            mainContent.classList.remove('lg:ml-64');
        } else {
            mainContent.classList.add('lg:ml-64');
        }
    });
});
