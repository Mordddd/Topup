// Theme Toggle Functionality
(function() {
    'use strict';
    
    const THEME_KEY = 'topup-theme';
    const themeToggle = document.getElementById('theme-toggle');
    
    // Get saved theme from localStorage or default to 'dark'
    function getSavedTheme() {
        return localStorage.getItem(THEME_KEY) || 'dark';
    }
    
    // Save theme to localStorage
    function saveTheme(theme) {
        localStorage.setItem(THEME_KEY, theme);
    }
    
    // Apply theme to document
    function applyTheme(theme) {
        if (theme === 'light') {
            document.documentElement.setAttribute('data-theme', 'light');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
    }
    
    // Toggle between themes
    function toggleTheme() {
        const currentTheme = getSavedTheme();
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        saveTheme(newTheme);
        applyTheme(newTheme);
        
        // Add smooth transition animation
        document.documentElement.style.transition = 'background-color 0.3s ease, color 0.3s ease';
        setTimeout(() => {
            document.documentElement.style.transition = '';
        }, 300);
    }
    
    // Initialize theme on page load
    function initTheme() {
        const savedTheme = getSavedTheme();
        applyTheme(savedTheme);
    }
    
    // Event listeners
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }
    
    // Initialize on page load
    initTheme();
    
    // Prevent flash of unstyled content
    document.documentElement.style.visibility = 'visible';
})();
