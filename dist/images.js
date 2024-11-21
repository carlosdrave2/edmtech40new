export function homeCaroussel() {
    const carousels = document.querySelectorAll('.imageCarousel');
  
    carousels.forEach(carousel => {
        const images = carousel.querySelectorAll('img');
        let currentIndex = 0;
  
        function cycleImages() {
            const nextIndex = (currentIndex + 1) % images.length;
            
            // Fade out current image
            images[currentIndex].classList.add('opacity-0');
            
            // Fade in next image
            images[nextIndex].classList.remove('opacity-0');
            
            currentIndex = nextIndex;
        }
  
        setInterval(cycleImages, 4000);
    });
}

export function toggleSection(sectionId) {
    // Get all sections
    const sections = ['section1', 'section2', 'section3'];
    sections.forEach(id => {
        const section = document.getElementById(id);
        const header = section.previousElementSibling;
        const icon = document.getElementById('icon-' + id);
        const text = header.querySelector('p');
        const carousel = document.getElementById('carousel-' + id);
  
        if (id === sectionId) {
            section.classList.remove('hidden');
            text.classList.remove('closed');
            icon.classList.remove('hidden');
            carousel.classList.remove('hidden');
        } else {
            section.classList.add('hidden');
            text.classList.add('closed');
            icon.classList.add('hidden');
            carousel.classList.add('hidden');
        }
    });
  }