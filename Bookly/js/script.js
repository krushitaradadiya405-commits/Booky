let userBox = document.querySelector('.header .header-2 .user-box');

document.querySelector('#user-btn').onclick = () =>{
   userBox.classList.toggle('active');
   navbar.classList.remove('active');
}

// Close user box on clicking outside
document.addEventListener('click', (e) => {
   const userBtn = document.querySelector('#user-btn');
   if (userBox.classList.contains('active') && e.target !== userBtn && !userBtn.contains(e.target) && !userBox.contains(e.target)) {
      userBox.classList.remove('active');
   }
});

let navbar = document.querySelector('.header .header-2 .navbar');
const sideNavbar = document.querySelector('.side-navbar');
const sideOverlay = document.querySelector('.side-navbar-overlay');

document.querySelector('#menu-btn').onclick = () =>{
   sideNavbar.classList.add('active');
   sideOverlay.classList.add('active');
   document.body.classList.add('stop-scrolling');
   userBox.classList.remove('active');
}

document.querySelector('#close-side-navbar').onclick = () =>{
   sideNavbar.classList.remove('active');
   sideOverlay.classList.remove('active');
   document.body.classList.remove('stop-scrolling');
}

sideOverlay.onclick = () =>{
   sideNavbar.classList.remove('active');
   sideOverlay.classList.remove('active');
   document.body.classList.remove('stop-scrolling');
}

window.onscroll = () =>{
   userBox.classList.remove('active');
   navbar.classList.remove('active');

   if(window.scrollY > 60){
      document.querySelector('.header .header-2').classList.add('active');
   }else{
      document.querySelector('.header .header-2').classList.remove('active');
   }
}

/* Product Quick View Logic */
const quickViewModal = document.querySelector('.quick-view-modal');
const closeQuickView = document.querySelector('#close-quick-view');

// Modal Elements
const modalImg = document.querySelector('#modal-img');
const modalName = document.querySelector('#modal-name');
const modalPrice = document.querySelector('#modal-price');
const hiddenName = document.querySelector('#hidden-name');
const hiddenPrice = document.querySelector('#hidden-price');
const hiddenImg = document.querySelector('#hidden-img');

// Use Event Delegation to catch clicks on any '.image-wrapper' or its image
document.addEventListener('click', (e) => {
   const imageWrapper = e.target.closest('.image-wrapper');
   if (imageWrapper) {
      const box = imageWrapper.closest('.box');
      const img = box.querySelector('.image').src;
      const name = box.querySelector('.name').innerText;
      const price = box.querySelector('.price').innerText;

      // Populate Modal
      modalImg.src = img;
      modalName.innerText = name;
      modalPrice.innerText = price;
      
      // Populate Hidden Form Fields
      hiddenName.value = name;
      hiddenPrice.value = price.replace(/[^\d]/g, ''); // Extract just the numbers
      hiddenImg.value = img.split('/').pop(); // Get filename only

      quickViewModal.classList.add('active');
      document.body.style.overflow = 'hidden'; // Prevent scrolling
   }
});

closeQuickView.onclick = () => {
   quickViewModal.classList.remove('active');
   document.body.style.overflow = 'auto';
}

// Close on backdrop click
quickViewModal.onclick = (e) => {
   if (e.target === quickViewModal) {
      quickViewModal.classList.remove('active');
      document.body.style.overflow = 'auto';
   }
}