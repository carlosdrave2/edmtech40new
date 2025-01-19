//////////////////////
////  MENU OPEN  /////
/////////////////////

const menuContainer = document.querySelector('#menu-container')
const menuBurgerBtn = document.querySelector('#menu-burger')
const menuCloseBtn = document.querySelector('#menu-close')
const menuBasic = document.querySelector('#menu-basic')
const menuLinks = document.querySelectorAll('.menu-link')
const subMenuBtn = document.querySelector('#sub-menu-btn')
const subMenu = document.querySelector('#sub-menu')

function scrollNav(){
  const logoType = document.querySelector('#logo-type')
  let scrolledY = window.scrollY
  if (scrolledY > 1 ){
    menuBasic.classList.add('bg-black/25')
    //logoType.classList.add('!fill-edm-red')
    
  } else {
    menuBasic.classList.remove('bg-black/25')
    //logoType.classList.remove('!fill-edm-red')
  }
}

menuBurgerBtn.addEventListener('click', () => {
  menuContainer.classList.remove('opacity-0')
  setTimeout(()=>{
    menuContainer.classList.remove('pointer-events-none'),
  50}) 
})

menuCloseBtn.addEventListener('click', () => {
  menuContainer.classList.add('opacity-0', 'pointer-events-none')
})

menuLinks.forEach(listItem => {
  if(listItem.querySelector('.arrow')){
    
  const arrow = listItem.querySelector('.arrow')
  listItem.addEventListener('mouseenter', ()=>{
    arrow.classList.remove('hidden')
    console.log(arrow)
  })
  listItem.addEventListener('mouseleave', ()=>{
    arrow.classList.add('hidden')
    console.log(arrow)
  })
  }
  
})

window.addEventListener("scroll", scrollNav)


subMenuBtn.addEventListener("click",()=>{
  if (subMenu.classList.contains('max-h-0')) {
    subMenu.classList.remove('max-h-0');
    subMenu.classList.add('max-h-screen');
  } else {
      subMenu.classList.remove('max-h-screen');
      subMenu.classList.add('max-h-0');
  }
})

/////////////////
////  TABS  /////
/////////////////

document.addEventListener('DOMContentLoaded', () => {

  const tabButtons = document.querySelectorAll('.tab-button');
  
  tabButtons.forEach(listItem => {
    listItem.addEventListener('click', () => {

      const tabId = listItem.getAttribute('data-tab');
      
      document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
      });
      
      document.getElementById(tabId).classList.remove('hidden');
      
      tabButtons.forEach(btn => {
        btn.classList.remove('text-edm-red');
      });
      
      listItem.classList.add('text-edm-red');
    });
  });

  document.querySelector('.tab-button').click();
});






//////////////////////
////  SUPER TAB  /////
//////////////////////

//mudar cor de logo onscroll
/* window.addEventListener('scroll', () => {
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
}); */

//mudar cor de links onscroll 
/* window.addEventListener('scroll', () => {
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
}) */




//Mudar links do selector de línguas

/* console.log("activeLang: " + activeLang);
 */


/////////////////////////////////
///////////  SLIDE   ////////////
/////////////////////////////////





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




