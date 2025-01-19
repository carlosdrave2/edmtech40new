
import {toggleSection} from './images.js'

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

document.addEventListener('DOMContentLoaded', ()=> {
  includeHTML()
  toggleSection('section1')
  //renderMenu(currentLocation, activeLang) //importar vairáveis
});

const sections = Array.from(document.querySelectorAll("#section1-title, #section2-title, #section3-title"))

sections.forEach(section => {
  section.addEventListener('click',  () => { 
    toggleSection(section) 
  })
})

function reincludeHTML() {// Optional: Re-run inclusion if dynamically added elements might need it
  includeHTML();
}