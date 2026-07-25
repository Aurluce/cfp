 AOS.init({

  // Settings that can be overridden on per-element basis, by `data-aos-*` attributes:
  offset: 120, // offset (in px) from the original trigger point
  delay: 0, // values from 0 to 3000, with step 50ms
  duration: 700, // values from 0 to 3000, with step 50ms
  easing: 'ease', // default easing for AOS animations
  once: false, // whether animation should happen only once - while scrolling down
  mirror: false, // whether elements should animate out while scrolling past them
  anchorPlacement: 'top-bottom', // defines which position of the element regarding to window should trigger the animation

});

 const toastTrigger = document.getElementById('liveToastBtn');
const toastLiveExample = document.getElementById('liveToast');

if (toastTrigger) {
  const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastLiveExample);
  toastTrigger.addEventListener('click', () => {
    toastBootstrap.show()
  })
};

const toastTrigger1 = document.getElementById('liveToastBtn1');
const toastLiveExample1 = document.getElementById('liveToast1');

if (toastTrigger) {
  const toastBootstrap1 = bootstrap.Toast.getOrCreateInstance(toastLiveExample1);
  toastTrigger1.addEventListener('click', () => {
    toastBootstrap1.show()
  })
};

let swiperCards = new Swiper('.card__content', {
  loop: true,
  spaceBetween:32,
  grapCursor:true,


  // If we need pagination
  pagination: {
    el: '.swiper-pagination',
    clickable:true,
    dynamicBullets:true,

  },

  // Navigation arrows
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },

  // And if we need scrollbar
  scrollbar: {
    el: '.swiper-scrollbar',
  },

  breakpoints: {
    600:{
      slidesPerView: 2,
    },
    968:{
      slidesPerView: 3,
    },
  }
});


// const toastTrigger = document.getElementById('liveToastBtn');
// const toastLiveExample = document.getElementById('liveToast');

// if (toastTrigger) {
//   const toastBootstrap = bootstrap.Toast.getOrCreateInstance(toastLiveExample);
//   toastTrigger.addEventListener('click', () => {
//     toastBootstrap.show()
//   })
// };


// const toastTrigger1 = document.getElementById('liveToastBtn1');
// const toastLiveExample1 = document.getElementById('liveToast1');

// if (toastTrigger) {
//   const toastBootstrap1 = bootstrap.Toast.getOrCreateInstance(toastLiveExample1);
//   toastTrigger1.addEventListener('click', () => {
//     toastBootstrap1.show()
//   })
// };


const countdownElement = document.getElementById("counter");
// const countdownDisplay = document.getElementById("counter1");

// Configuration de l'Observer
      const observer = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
              if (entry.isIntersecting) {

                // DeÌmarrer le compte aÌ€ rebours
                  startCountdown1();
                  startCountdown2();
                  startCountdown3(); 
                  startCountdown4();
                  // observer.unobserve(entry.target); // Ne plus observer apreÌ€s deÌclenchement
              }
          });
      }, { threshold: 0.0 });


      // DeÌmarrer l'observation
      observer.observe(countdownElement);

      function startCountdown1(){
        const counterEl=document.querySelector('#counter1');
        let countMin=0;

        const updateCounter=setInterval(function(){
          countMin++;
          counterEl.textContent=countMin;

          if(countMin>=95)
          {
            clearInterval(updateCounter);
          }
          
        },15);
      }


      function startCountdown2(){
        const counterEl1=document.querySelector('#counter2');
        let countMin1=0;

        const updateCounter1=setInterval(function(){
          countMin1++;
          counterEl1.textContent=countMin1;

          if(countMin1>=500)
          {
            clearInterval(updateCounter1);
          }
          
        },3);
      }


      function startCountdown3(){
        const counterEl2=document.querySelector('#counter3');
        let countMin2=0;

        const updateCounter2=setInterval(function(){
          countMin2++;
          counterEl2.textContent=countMin2;

          if(countMin2>=460)
          {
            clearInterval(updateCounter2);
          }
          
        },3);
      }


      function startCountdown4(){
        const counterEl3=document.querySelector('#counter4');
          let countMin3=0;

          const updateCounter3=setInterval(function(){
            countMin3++;
            counterEl3.textContent=countMin3;

            if(countMin3>=100)
            {
              clearInterval(updateCounter3);
            }
            
          },15);
      }





