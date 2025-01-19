function includeHTML() {
    document.querySelectorAll('[include-html]:not([data-included])').forEach(async (element) => {
        const file = element.getAttribute('include-html');
        try {
            element.setAttribute('data-included', 'true');
            const response = await fetch(file);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }  
            const htmlContent = await response.text();
            
            // Create a temporary container
            const tempContainer = document.createElement('template');
            tempContainer.innerHTML = htmlContent.trim();
            
            // Replace the entire content with the parsed nodes
            element.replaceWith(...tempContainer.content.childNodes);
            
            includeHTML();
        } catch (error) {
            console.error('Error including HTML:', error);
            element.innerHTML = `<div style="color: red;">Could not load ${file}</div>`;
            element.removeAttribute('data-included');
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    includeHTML();
});