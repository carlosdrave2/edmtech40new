/////////////////////////////////
///////////  MENU   /////////////
/////////////////////////////////


// Menu sublinhado


const currentLocation = location.href;
const fileFromPath = currentLocation.split("/").pop();
const menuLinks = document.getElementsByClassName("menu-link");


for (let i=0; i<menuLinks.length; i++){
   if(menuLinks[i].href === currentLocation){
    menuLinks[i].parentElement.className = "border-b-2 border-black"; 
   } 
}


//Mudar links do selector de línguas


switch (fileFromPath){
  case '':
    document.getElementById("lang-eng").href = 'index-en.php';
    break;
  case 'index.php':
    document.getElementById("lang-eng").href = 'index-en.php';
    break;
  case 'casos_estudo.php':
    document.getElementById("lang-eng").href = 'casos_estudo-en.php';
    break;
  case 'areas.php':
    document.getElementById("lang-eng").href = 'areas-en.php';
    break;
  case 'baterias.php':
    document.getElementById("lang-eng").href = 'baterias-en.php';
    break;
  case 'contactos.php':
    document.getElementById("lang-eng").href = 'contactos-en.php';
    break;
}

switch (fileFromPath){
  case 'index-en.php':
    document.getElementById("lang-pt").href = 'index.php';
    break;
  case 'casos_estudo-en.php':
    document.getElementById("lang-pt").href = 'casos_estudo.php';
    break;
  case 'areas-en.php':
    document.getElementById("lang-pt").href = 'areas.php';
    break;
  case 'baterias-en.php':
    document.getElementById("lang-pt").href = 'baterias.php';
    break;
  case 'contactos-en.php':
    document.getElementById("lang-pt").href = 'contactos.php';
    break;
}


let activeLang = "";

if(fileFromPath === 'contactos.php' || fileFromPath === 'index.php' || fileFromPath === 'baterias.php'){
  activeLang = "pt";
} else if (fileFromPath === 'contactos-en.php' || fileFromPath === 'index-en.php' || fileFromPath === 'baterias-en.php'){ 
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


const form = document.getElementById("form");
const email = document.getElementById("email");
const fname = document.getElementById("fname");
const lname = document.getElementById("lname");
const message = document.getElementById("message");

let emailValidation = "invalid";
let messageValidation = "invalid";

let messCampObr = "";
let messFormInv = "";
let successSubmit = "";


switch(activeLang){
  case "pt":
    messCampObr = "Campo de preenchimento obrigatório";
    messFormInv = "Formato de email inválido";
    successSubmit = "Mensagem enviada com sucesso ✓";
  break;
  case "eng":
    messCampObr = "Required Field";
    messFormInv = "Invalid email format";
    successSubmit = "Message sent ✓";
  break;
}

  
form.addEventListener('submit' , (e) => {
  e.preventDefault(); //tirar quando live?

  validateInputs();

   if(emailValidation === "valid" && messageValidation === "valid"){
    document.getElementById('success-submit').innerHTML = successSubmit;
    document.getElementById('form').reset();
    
  } 

});


const validateInputs = () => {
  const  emailValue = email.value.trim();
  const messageValue = message.value.trim();

  if(emailValue === ''){
    setError(email, messCampObr);
    emailValidation = "invalid";

  } else if (!isValidEmail(emailValue)){
    setError(email, messFormInv );
    emailValidation = "invalid";

  } else {
    setSuccess(email);
    emailValidation = "valid";
  }

  if(messageValue === ''){
    setError(message, messCampObr)
    messageValidation = "invalid";

  } else {
    setSuccess(message);
    messageValidation = "valid";
  }

}


const setError = (element, message) => {

  const inputControl = element.parentElement;
  const errorDisplay = inputControl.querySelector('small');
  //show error
  errorDisplay.innerText = message;
  element.classList.add("border-red-700", "border-2");
  element.classList.remove("border-none");

}


const setSuccess = (element) => {

  const inputControl = element.parentElement;
  const successCleans = inputControl.querySelector('small');

  //cleans error
  successCleans.innerText = '';
  element.classList.add("border-none");
  element.classList.remove("border-red-700", "border-2");

}


const isValidEmail = email => {
  const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
  return re.test(String(email).toLowerCase());
}



