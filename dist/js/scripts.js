//////////////////////
////  MENU OPEN  /////
/////////////////////

const menuContainer = document.querySelector("#menu-container");
const menuBurgerBtn = document.querySelector("#menu-burger");
const menuCloseBtn = document.querySelector("#menu-close");
const menuBasic = document.querySelector("#menu-basic");
const menuLinks = document.querySelectorAll(".menu-link");
const subMenuBtn = document.querySelector("#sub-menu-btn");
const subMenu = document.querySelector("#sub-menu");

function showNavBgOnScroll() {
  let scrolledY = window.scrollY;
  if (scrolledY > 1) {
    menuBasic.classList.add("bg-black/20", "backdrop-blur-sm");
  } else {
    menuBasic.classList.remove("bg-black/20", "backdrop-blur-sm");
  }
}

function openDrop(menu) {
  if (menu.classList.contains("max-h-0")) {
    menu.classList.remove("max-h-0");
    menu.classList.add("max-h-screen");
  } else {
    menu.classList.remove("max-h-screen");
    menu.classList.add("max-h-0");
  }
}

menuBurgerBtn.addEventListener("click", () => {
  menuContainer.classList.remove("opacity-0");
  setTimeout(() => {
    menuContainer.classList.remove("pointer-events-none"), 50;
  });
});

menuCloseBtn.addEventListener("click", () => {
  menuContainer.classList.add("opacity-0", "pointer-events-none");
});

menuLinks.forEach((listItem) => {
  if (listItem.querySelector(".arrow")) {
    const arrow = listItem.querySelector(".arrow");
    listItem.addEventListener("mouseenter", () => {
      arrow.classList.remove("hidden");
    });
    listItem.addEventListener("mouseleave", () => {
      arrow.classList.add("hidden");
    });
  }
});

window.addEventListener("scroll", showNavBgOnScroll);

subMenuBtn.addEventListener("click", () => openDrop(subMenu));

const langToggle = document.getElementById("lang-toggle");
const enText = langToggle.nextElementSibling.firstElementChild;
const ptText = langToggle.nextElementSibling.lastElementChild;
let isEnglish = false;

langToggle.addEventListener("change", () => {
  isEnglish = !isEnglish;
  if (isEnglish) {
    console.log(isEnglish);

    enText.classList.remove("text-black");
    enText.classList.add("text-gray-400");
    ptText.classList.remove("text-gray-400");
    ptText.classList.add("text-black");
  } else {
    console.log(isEnglish);
    enText.classList.remove("text-gray-400");
    enText.classList.add("text-black");
    ptText.classList.remove("text-black");
    ptText.classList.add("text-gray-400");
  }
});

//////////////////
////  VIDEO  /////
//////////////////

const videoEl = document.querySelector("#video-player");
const playVideoBtn = document.querySelector("#play-video-btn");
const closeVideoBtn = document.querySelector("#close-video-btn");

playVideoBtn.addEventListener("click", () =>
  videoEl.classList.remove("hidden")
);
closeVideoBtn.addEventListener("click", () => videoEl.classList.add("hidden"));

/////////////////
////  TABS  /////
/////////////////

document.addEventListener("DOMContentLoaded", () => {
  const tabButtons = document.querySelectorAll(".tab-button");
  const initialTabs = document.querySelector(".initial-tabs");

  tabButtons.forEach((listItem) => {
    listItem.addEventListener("click", () => {
      const tabId = listItem.getAttribute("data-tab");
      initialTabs.querySelectorAll(".tab-content").forEach((content) => {
        content.classList.add("hidden");
      });
      document.getElementById(tabId).classList.remove("hidden");
      tabButtons.forEach((btn) => {
        btn.classList.remove("text-edm-red");
      });
      listItem.classList.add("text-edm-red");
    });
  });

  document.querySelector(".tab-button").click();
});

//////////////////////
////  SUPER TAB  /////
//////////////////////

const superTabs = document.querySelector(".super-tabs");
const tabTitles = document.querySelectorAll(".tab-title");
const tabsContent = superTabs.querySelectorAll(".tab-content");

function toggleTab(selectedTab) {
  const existingInterval = window.currentCarouselInterval;
  if (existingInterval) {
    clearInterval(existingInterval);
    window.currentCarouselInterval = null;
  }

  const content = selectedTab.nextElementSibling;
  const svg = selectedTab.querySelector("svg");
  const carouselDiv = document.querySelector(".carousel");
  const carouselImages = carouselDiv.querySelectorAll(".image-carousel");

  tabsContent.forEach((tabContent) => {
    // Close all tabs first
    if (tabContent !== content) {
      tabContent.style.maxHeight = "0";
    }
  });

  carouselImages.forEach((carouselImage) => {
    // Hide all carouselImgs divs first
    carouselImage.classList.add("hidden");
  });

  tabTitles.forEach((title) => {
    // Reset all SVG states
    if (title !== selectedTab) {
      const titleSvg = title.querySelector("svg");
      titleSvg.classList.add("max-h-0");
      titleSvg.classList.remove("max-h-screen");
    }
  });

  if (!content.style.maxHeight || content.style.maxHeight === "0px") {
    // Toggle selected tab
    content.style.maxHeight = content.scrollHeight + "px";
    svg.classList.remove("max-h-0");
    svg.classList.add("max-h-screen");
    carouselImages.forEach((carouselImage) => {
      //console.log(carouselImage)
      if (carouselImage.id.slice(-8) === content.id) {
        carouselImage.classList.remove("hidden");
        const carouselSlides =
          carouselImage.querySelectorAll(".carousel-slide");
        window.currentCarouselInterval = setInterval(() => {
          //console.log("toggle: ", carouselSlides[0]);
          carouselSlides[1].classList.toggle("opacity-0");
        }, 2000);
      }
    });
  } else {
    content.style.maxHeight = "0";
    svg.classList.add("max-h-0");
    svg.classList.remove("max-h-screen");
  }
}

tabTitles.forEach((tabTitle) => {
  // Add click event listeners
  tabTitle.addEventListener("click", () => toggleTab(tabTitle));
});

window.addEventListener("load", () => {
  // Auto-open first tab on load
  const firstTab = superTabs.querySelector(".tab-title");
  if (firstTab) {
    toggleTab(firstTab);
  }
});
