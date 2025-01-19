/////////////////////////////////
///////////  MENU   /////////////
/////////////////////////////////


// Menu sublinhado


const currentLocation = location.href;
const fileFromPath = currentLocation.split("/").pop();
const menuLinks = document.getElementsByClassName("menu-link");



for (let i=0; i<menuLinks.length; i++){
  if(menuLinks[i].href === currentLocation){
  menuLinks[i].parentElement.className = "flex border-b-2 border-black"; 
  }
  console.log(menuLinks[i].href.split("/").pop())
  console.log(fileFromPath)
  if((menuLinks[i].href.split("/").pop() === "baterias" && fileFromPath === "baterias-ev-lev")||
      (menuLinks[i].href.split("/").pop() === "baterias" && fileFromPath === "baterias-residencial")||
      (menuLinks[i].href.split("/").pop() === "baterias" && fileFromPath === "baterias-industrial")||
      (menuLinks[i].href.split("/").pop() === "baterias" && fileFromPath === "baterias-ev-lev")||
      (menuLinks[i].href.split("/").pop() === "baterias-en" && fileFromPath === "baterias-residencial-en")||
      (menuLinks[i].href.split("/").pop() === "baterias-en" && fileFromPath === "baterias-ev-lev-en")||
      (menuLinks[i].href.split("/").pop() === "baterias-en" && fileFromPath === "baterias-residencial-en")||
      (menuLinks[i].href.split("/").pop() === "baterias-en" && fileFromPath === "baterias-industrial-en")){    
    menuLinks[i].parentElement.className = "flex border-b-2 border-black";
  }
}


//Mudar cor do logo on scroll

const logoIcon = document.getElementById('logo-icon');
const logoType = document.getElementById('logo-type');
const menulist = document.getElementById('menu-list');

// Get the protocol, host and pathname from the current URL
let currentUrl = window.location.href;
let parser = document.createElement('a');
parser.href = currentUrl;
let pathname = parser.pathname;


if (fileFromPath === "index.php" || pathname === "/" || fileFromPath === "index-en.php"){
  document.getElementById("logo-icon").classList.add("fill-gray-200")
  console.log("fill gray happened")
  console.log(fileFromPath+" , "+pathname)
}

//tornar links mais escuros por causa do fundo
if (fileFromPath === "baterias-ev-lev.php" || 
    fileFromPath === "baterias-industrial.php" || 
    fileFromPath === "carreiras.php"||
    fileFromPath === "baterias-industrial-en.php" || 
    fileFromPath === "baterias-ev-lev-en.php" || 
    fileFromPath === "carreiras-en.php" ){
  document.getElementById("logo-type").classList.add("fill-gray-400")
  document.getElementById("menu-list").classList.add("text-gray-400")
  if(fileFromPath === "baterias-industrial-en.php" || 
    fileFromPath === "baterias-ev-lev-en.php" || 
    fileFromPath === "carreiras-en.php"){
      document.getElementById("lang-eng").classList.add('text-gray-400');
    }else{
      document.getElementById("lang-pt").classList.add('text-gray-400');
    }
}

//mudar cor de logo onscroll
window.addEventListener('scroll', () => {
  if (fileFromPath === "index.php" || 
    pathname === "/" || 
    fileFromPath === "index-en.php"){
    if (window.scrollY < 1) {
      logoIcon.classList.remove('fill-edm-red');
      logoIcon.classList.add('fill-gray-200');        
    } else {
      logoIcon.classList.remove('fill-gray-200');
      logoIcon.classList.add('fill-edm-red');
    }
  }
});

//mudar cor de links onscroll 
window.addEventListener('scroll', () => {
  if (fileFromPath === "baterias-ev-lev" || 
    fileFromPath === "baterias-industrial" || 
    fileFromPath === "carreiras")
    if (window.scrollY < 1) {
      logoType.classList.remove('fill-gray-200');
      logoType.classList.add('fill-gray-400');
      menulist.classList.remove('text-gray-200');
      menulist.classList.add('text-gray-400');
      document.getElementById("lang-pt").classList.remove("text-gray-200");
      document.getElementById("lang-pt").classList.add("text-gray-400");     
    } else {
      logoType.classList.remove('fill-gray-400');
      logoType.classList.add('fill-gray-200');
      menulist.classList.remove('text-gray-400');
      menulist.classList.add('text-gray-200');
      document.getElementById("lang-pt").classList.remove('text-gray-400');
      document.getElementById("lang-pt").classList.add('text-gray-200');       
    }
})



window.addEventListener('scroll', () => {
  if (fileFromPath === "baterias-ev-lev-en" || 
    fileFromPath === "baterias-industrial-en" || 
    fileFromPath === "carreiras-en")
    if (window.scrollY < 1) {
      logoType.classList.remove('fill-gray-200');
      logoType.classList.add('fill-gray-400');
      menulist.classList.remove('text-gray-200');
      menulist.classList.add('text-gray-400');
      document.getElementById("lang-eng").classList.remove("text-gray-200");
      document.getElementById("lang-eng").classList.add("text-gray-400");     
    } else {
      logoType.classList.remove('fill-gray-400');
      logoType.classList.add('fill-gray-200');
      menulist.classList.remove('text-gray-400');
      menulist.classList.add('text-gray-200');
      document.getElementById("lang-eng").classList.remove("text-gray-400");
      document.getElementById("lang-eng").classList.add("text-gray-200");       
    }
  })





//Mudar links do selector de línguas


switch (fileFromPath){
  case '':
    document.getElementById("lang-eng").href = 'index-en';
    break;
  case 'index':
    document.getElementById("lang-eng").href = 'index-en';
    break;
  case 'casos_estudo':
    document.getElementById("lang-eng").href = 'casos_estudo-en';
    break;
  case 'areas':
    document.getElementById("lang-eng").href = 'areas-en';
    break;
  case 'baterias-ev-lev':
    document.getElementById("lang-eng").href = 'baterias-ev-lev-en';
    break;
  case 'baterias-residencial':
    document.getElementById("lang-eng").href = 'baterias-residencial-en';
    break;
  case 'baterias-industrial':
    document.getElementById("lang-eng").href = 'baterias-industrial-en';
    break;
  case 'baterias':
    document.getElementById("lang-eng").href = 'baterias-en';
    break;
  case 'contactos':
    document.getElementById("lang-eng").href = 'contactos-en';
    break;
  case 'cofinan':
    document.getElementById("lang-eng").href = 'cofinan-en';
    break;
  case 'qualidade':
    document.getElementById("lang-eng").href = 'quality-en';
   break;
}

switch (fileFromPath){
  case 'index-en':
    document.getElementById("lang-pt").href = 'index';
    break;
  case 'casos_estudo-en':
    document.getElementById("lang-pt").href = 'casos_estudo';
    break;
  case 'areas-en':
    document.getElementById("lang-pt").href = 'areas';
    break;
  case 'baterias-en':
    document.getElementById("lang-pt").href = 'baterias';
    break;
  case 'baterias-residencial-en':
    document.getElementById("lang-pt").href = 'baterias-residencial';
    break;
  case 'baterias-industrial-en':
    document.getElementById("lang-pt").href = 'baterias-industrial';
    break;
  case 'baterias-ev-lev-en':
    document.getElementById("lang-pt").href = 'baterias-ev-lev';
    break;
  case 'contactos-en':
    document.getElementById("lang-pt").href = 'contactos';
    break;
  case 'cofinan-en':
    document.getElementById("lang-pt").href = 'cofinan';
    break;
  case 'quality-en':
    document.getElementById("lang-pt").href = 'qualidade';
  break;
}


let activeLang = "";

if(fileFromPath === 'contactos' || 
    fileFromPath === 'index' || 
    fileFromPath === 'baterias' ||  
    fileFromPath === 'baterias-industrial' ||
    fileFromPath === 'baterias-residencial' ||  
    fileFromPath === 'baterias-ev-lev' ||  
    fileFromPath === 'qualidade'  
    ){
  activeLang = "pt";

} else if (fileFromPath === 'contactos-en' || 
    fileFromPath === 'index-en' || 
    fileFromPath === 'baterias-en' ||
    fileFromPath === 'baterias-industrial-en' ||
    fileFromPath === 'baterias-residencial-en' ||  
    fileFromPath === 'baterias-ev-lev-en'||  
    fileFromPath === 'quality-en' ||
    fileFromPath === 'catalogue2024'
    ){ 
  activeLang = "eng";
}

console.log("activeLang: " + activeLang);



/////////////////////////////////
///////////  SLIDE   ////////////
/////////////////////////////////


const swiper = new Swiper('.swiper', {
  // Optional parameters
  direction: 'horizontal',
  loop: true,

  // If we need pagination
  pagination: {
      el: ".swiper-pagination",
      type: "progressbar",
  },

  // Navigation arrows
  navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
  },
  
});



/////////////////////////////////
//////////  CONTADOR   //////////
/////////////////////////////////


const counters = document.querySelectorAll('.value');
const speed = 200;

counters.forEach( counter => {
   const animate = () => {
      const value = +counter.getAttribute('akhi');
      const data = +counter.innerText;
     console.log(counter);
     
      const time = value / speed;
     if(data < value) {
          counter.innerText = Math.ceil(data + time);
          setTimeout(animate, 1);
        }else{
          counter.innerText = value;
        }
     
   }
   
   animate();
});



/////////////////////////////////
//////////  TEXTAREA   //////////
/////////////////////////////////


var autoExpand = function (field) {

	// Reset field height
	field.style.height = 'inherit';

	// Get the computed styles for the element
	var computed = window.getComputedStyle(field);

	// Calculate the height
	var height = parseInt(computed.getPropertyValue('border-top-width'), 10)
	             + parseInt(computed.getPropertyValue('padding-top'), 10)
	             + field.scrollHeight
	             + parseInt(computed.getPropertyValue('padding-bottom'), 10)
	             + parseInt(computed.getPropertyValue('border-bottom-width'), 10);

	field.style.height = height + 'px';

};

document.addEventListener('input', function (event) {
	if (event.target.tagName.toLowerCase() !== 'textarea') return;
	autoExpand(event.target);
}, false);




/////////////////////////////////
//////  FORM VALIDATION  ////////
/////////////////////////////////

// Define error and success messages
const messages = {
  pt: {
      requiredField: "Campo de preenchimento obrigatório",
      invalidEmailFormat: "Formato de email inválido",
      successSubmit: "Mensagem enviada com sucesso ✓",
      requestSubmit: "Pedido submetido com sucesso ✓"
  },
  eng: {
      requiredField: "Required Field",
      invalidEmailFormat: "Invalid email format",
      successSubmit: "Message sent ✓",
      requestSubmit: "Request sent successfully ✓"
  }
};

// Get active language messages
const activeMessages = messages[activeLang];

const form = document.getElementById("form");
const emailEl = document.getElementById("email");
const messageEl = document.getElementById("message");
const companyEl = document.getElementById("company");

function setError(element, message) {
  const inputControl = element.parentElement;
  const errorDisplay = inputControl.querySelector('small');
  errorDisplay.innerText = message;
  element.classList.add("border-red-700", "border-2");
  element.classList.remove("border-none");
}

function setSuccess(element) {
  const inputControl = element.parentElement;
  const successCleans = inputControl.querySelector('small');
  successCleans.innerText = '';
  element.classList.add("border-none");
  element.classList.remove("border-red-700", "border-2");
}

function isValidEmail(email) {
  const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
  return re.test(String(email).toLowerCase());
}

function validateInputs() {
  const emailValue = emailEl.value.trim();
  const companyValue = companyEl.value.trim();

  let emailIsValid = true;
  let companyIsValid = true;

  if (!emailValue) {
      setError(emailEl, activeMessages.requiredField);
      emailIsValid = false;
  } else if (!isValidEmail(emailValue)) {
      setError(emailEl, activeMessages.invalidEmailFormat);
      emailIsValid = false;
  } else {
      setSuccess(emailEl);
  }

  if (!companyValue) {
      setError(companyEl, activeMessages.requiredField);
      companyIsValid = false;
  } else {
      setSuccess(companyEl);
  }

  return emailIsValid && companyIsValid;
}

function clearValidation(element) {
  const inputControl = element.parentElement;
  const errorDisplay = inputControl.querySelector('small');
  errorDisplay.innerText = ''; // Clear error message
  element.classList.remove("border-red-700", "border-2"); // Remove error border
  element.classList.add("border-none"); // Add default border
}

// Clear the validation messages when the user starts typing or makes changes
emailEl.addEventListener('input', function() {
  clearValidation(emailEl);
});

companyEl.addEventListener('input', function() {
  clearValidation(companyEl);
});



form.addEventListener('submit', function(event) {
  event.preventDefault();
  onSubmit();
});

function onSubmit() {
  if (validateInputs()) {
      document.getElementById('request-submit').innerHTML = activeMessages.requestSubmit;

      // Get the current page's URL
      const currentPage = window.location.pathname;

      // Determine the endpoint based on the current page and active language
      let endpoint;
      
          if (currentPage.includes("catalogue2024")) {
              endpoint = 'catalogue2024.php';
            } 

      let formData = new FormData(form);
      fetch(endpoint, { method: 'POST', body: formData })
          .then(response => response.text())
          .then(data => console.log(data))
          .catch(error => console.error('Error:', error));

  }
}


/* function checkValidationOnInput() {
  if (validateInputs()) {
      // If you wish, you can enable the submit button here
      // document.querySelector("#submit-button").disabled = false;
  }
} */

emailEl.addEventListener('input', function() {
  clearValidation(emailEl);
  //checkValidationOnInput();
});

companyEl.addEventListener('input', function() {
  clearValidation(companyEl);
  //checkValidationOnInput();
});





/*


/////////////////////////////////
//////  FORM VALIDATION  ////////
/////////////////////////////////

// Define error and success messages
const messages = {
  pt: {
      requiredField: "Campo de preenchimento obrigatório",
      invalidEmailFormat: "Formato de email inválido",
      successSubmit: "Mensagem enviada com sucesso ✓"
  },
  eng: {
      requiredField: "Required Field",
      invalidEmailFormat: "Invalid email format",
      successSubmit: "Message sent ✓"
  }
};

// Get active language messages
const activeMessages = messages[activeLang];

const form = document.getElementById("form");
const emailEl = document.getElementById("email");
const messageEl = document.getElementById("message");

function setError(element, message) {
  const inputControl = element.parentElement;
  const errorDisplay = inputControl.querySelector('small');
  errorDisplay.innerText = message;
  element.classList.add("border-red-700", "border-2");
  element.classList.remove("border-none");
}

function setSuccess(element) {
  const inputControl = element.parentElement;
  const successCleans = inputControl.querySelector('small');
  successCleans.innerText = '';
  element.classList.add("border-none");
  element.classList.remove("border-red-700", "border-2");
}

function isValidEmail(email) {
  const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
  return re.test(String(email).toLowerCase());
}

function validateInputs() {
  const emailValue = emailEl.value.trim();
  const messageValue = messageEl.value.trim();

  let emailIsValid = true;
  let messageIsValid = true;

  if (!emailValue) {
      setError(emailEl, activeMessages.requiredField);
      emailIsValid = false;
  } else if (!isValidEmail(emailValue)) {
      setError(emailEl, activeMessages.invalidEmailFormat);
      emailIsValid = false;
  } else {
      setSuccess(emailEl);
  }

  if (!messageValue) {
      setError(messageEl, activeMessages.requiredField);
      messageIsValid = false;
  } else {
      setSuccess(messageEl);
  }

  return emailIsValid && messageIsValid;
}

function clearValidation(element) {
  const inputControl = element.parentElement;
  const errorDisplay = inputControl.querySelector('small');
  errorDisplay.innerText = ''; // Clear error message
  element.classList.remove("border-red-700", "border-2"); // Remove error border
  element.classList.add("border-none"); // Add default border
}

// Clear the validation messages when the user starts typing or makes changes
emailEl.addEventListener('input', function() {
  clearValidation(emailEl);
});

messageEl.addEventListener('input', function() {
  clearValidation(messageEl);
});



form.addEventListener('submit', function(event) {
  event.preventDefault();
  onSubmit();
});

function onSubmit() {
  if (validateInputs()) {
      document.getElementById('success-submit').innerHTML = activeMessages.successSubmit;

      // Get the current page's URL
      const currentPage = window.location.pathname;

      // Determine the endpoint based on the current page and active language
      let endpoint;
      if (activeLang === 'eng') {
          if (currentPage.includes("index-en")) {
              endpoint = 'index-en.php';
            } else if (currentPage.includes("ev-lev-en")) {
              endpoint = 'baterias-ev-lev-en.php';
          } else if (currentPage.includes("industrial-en")) {
              endpoint = 'baterias-industrial-en.php';
          } else if (currentPage.includes("residencial-en")) {
              endpoint = 'baterias-residencial-en.php';
          } else {
              endpoint = 'baterias-en.php';
          }
      } else {
          if (currentPage.includes("index")) {
              endpoint = 'index.php';
          } else if (currentPage.includes("ev-lev")) {
              endpoint = 'baterias-ev-lev.php';
          } else if (currentPage.includes("industrial")) {
              endpoint = 'baterias-industrial.php';
          } else if (currentPage.includes("residencial")) {
              endpoint = 'baterias-residencial.php';
          } else {
              endpoint = 'baterias.php';
          }
      }

      let formData = new FormData(form);
      fetch(endpoint, { method: 'POST', body: formData })
          .then(response => response.text())
          .then(data => console.log(data))
          .catch(error => console.error('Error:', error));

  }
}


function checkValidationOnInput() {
  if (validateInputs()) {
      // If you wish, you can enable the submit button here
      // document.querySelector("#submit-button").disabled = false;
  }
}

emailEl.addEventListener('input', function() {
  clearValidation(emailEl);
  checkValidationOnInput();
});

messageEl.addEventListener('input', function() {
  clearValidation(messageEl);
  checkValidationOnInput();
});



*/




