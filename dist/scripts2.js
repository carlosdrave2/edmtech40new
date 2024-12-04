
import {renderMenu} from './menu.js'

function includeHTML() {

  document.querySelectorAll('[include-html]:not([data-included])').forEach(async (element) => {  // Select all elements with the 'include-html' attribute that haven't been processed yet
    const file = element.getAttribute('include-html');
    try {
      element.setAttribute('data-included', 'true');
      element.innerHTML = '<div style="opacity: 0.5;">Loading...</div>';      // Add a loading state
      const response = await fetch(file);
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }   
      const htmlContent = await response.text();
      element.innerHTML = htmlContent;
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
  renderMenu(currentLocation, activeLang) //importar vairáveis
});

// Optional: Re-run inclusion if dynamically added elements might need it
function reincludeHTML() {
  includeHTML();
}