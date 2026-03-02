/**
 * E-FARM Theme Toggle
 * Simple, working dark/light mode implementation
 */

(function() {
    'use strict';
    
    // Load saved theme immediately to prevent flash
    const savedTheme = localStorage.getItem('efarm-theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    
    // Wait for DOM to be ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
    function init() {
        console.log('Theme system initialized');
        
        // Inject modern SVG icons into all toggle buttons
        injectModernIcons();
        
        // Find all theme toggle buttons
        const buttons = document.querySelectorAll('.theme-toggle-btn');
        console.log('Found', buttons.length, 'theme toggle buttons');
        
        // Attach click handlers
        buttons.forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                toggleTheme();
            });
        });
        
        // Update icon visibility based on current theme
        updateIcons(savedTheme);
    }
    
    function injectModernIcons() {
        const buttons = document.querySelectorAll('.theme-toggle-btn');
        
        // Modern sun icon SVG
        const sunSVG = `
            <svg class="icon-sun" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="12" cy="12" r="4" fill="currentColor"/>
                <path d="M12 2V4M12 20V22M4 12H2M6.31412 6.31412L4.8999 4.8999M17.6859 6.31412L19.1001 4.8999M6.31412 17.69L4.8999 19.1042M17.6859 17.69L19.1001 19.1042M22 12H20" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
        `;
        
        // Modern moon icon SVG
        const moonSVG = `
            <svg class="icon-moon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" fill="currentColor"/>
            </svg>
        `;
        
        buttons.forEach(function(btn) {
            // Replace emoji with SVG icons
            btn.innerHTML = sunSVG + moonSVG;
        });
    }
    
    function toggleTheme() {
        const html = document.documentElement;
        const currentTheme = html.getAttribute('data-theme') || 'light';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        console.log('Toggling theme from', currentTheme, 'to', newTheme);
        
        html.setAttribute('data-theme', newTheme);
        localStorage.setItem('efarm-theme', newTheme);
        updateIcons(newTheme);
    }
    
    function updateIcons(theme) {
        const sunIcons = document.querySelectorAll('.icon-sun');
        const moonIcons = document.querySelectorAll('.icon-moon');
        
        if (theme === 'dark') {
            // Show sun (to switch back to light)
            sunIcons.forEach(function(el) { 
                el.style.display = 'block';
                el.style.opacity = '1';
            });
            moonIcons.forEach(function(el) { 
                el.style.display = 'none';
                el.style.opacity = '0';
            });
        } else {
            // Show moon (to switch to dark)
            sunIcons.forEach(function(el) { 
                el.style.display = 'none';
                el.style.opacity = '0';
            });
            moonIcons.forEach(function(el) { 
                el.style.display = 'block';
                el.style.opacity = '1';
            });
        }
    }
})();
