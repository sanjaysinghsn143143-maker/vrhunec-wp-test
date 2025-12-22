document.addEventListener('DOMContentLoaded', function () {

  const slider = document.querySelector('.resources-swiper');

  if (slider) {
    new Swiper(slider, {
      slidesPerView: 1.15,
      spaceBetween: 20,
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
      breakpoints: {
        768: {
          slidesPerView: 2,
        },
        1024: {
          slidesPerView: 3,
        }
      }
    });
  }

});
