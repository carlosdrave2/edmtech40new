

/////////////////////////////////
///////////  MENU   /////////////
/////////////////////////////////


// Menu sublinhado

export function renderMenu(){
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
      fileFromPath === 'catalogue'
      ){ 
    activeLang = "eng";
  }
  

}




