
let currentLocation = location.href;
let activeLang = "";
let fileFromPath = currentLocation.split("/").pop();

import {renderMenu} from './menu.js'

// HTML Include Utility
function includeHTML() {
  // Select all elements with the 'include-html' attribute that haven't been processed yet
  document.querySelectorAll('[include-html]:not([data-included])').forEach(async (element) => {
    const file = element.getAttribute('include-html');
    
    try {
      // Mark the element as being processed to prevent multiple attempts
      element.setAttribute('data-included', 'true');
      
      // Add a loading state
      element.innerHTML = '<div style="opacity: 0.5;">Loading...</div>';
      
      // Fetch the HTML file
      const response = await fetch(file);
      
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      
      // Get the HTML content
      const htmlContent = await response.text();
      
      // Replace the current element's content
      element.innerHTML = htmlContent;
      
      // Recursively call includeHTML to handle nested includes
      includeHTML();
      
    } catch (error) {
      console.error('Error including HTML:', error);
      element.innerHTML = `<div style="color: red;">Could not load ${file}</div>`;
      element.removeAttribute('data-included');
    }
  });
}

// Run the include function when the DOM is fully loaded
document.addEventListener('DOMContentLoaded', ()=> {
  includeHTML()
  renderMenu(currentLocation, activeLang)
});

// Optional: Re-run inclusion if dynamically added elements might need it
function reincludeHTML() {
  includeHTML();
}