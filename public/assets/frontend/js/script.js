{
  const mainElement = document.getElementById('main');
  const mainNav = document.getElementById('nav-main');
  window.addEventListener("scroll", (event) => {
    if (this.scrollY > 95) mainNav.classList.add('glass-nav');
    else mainNav.classList.remove('glass-nav');
  });
}

$(function () {
  $('.lazy').Lazy();

  new WOW().init();

  $('.owl-carousel').owlCarousel({
    nav: false,
    loop: true,
    responsiveClass: true,
    responsive: {
      0: {
        margin: 8,
        items: 1,
      },
      1200: {
        items: 2,
        margin: 24,
      },
    },
    autoplay: true,
    autoplayTimeout: 3000,
    autoplayHoverPause: true,
  });
});

const nilaiAwal = 21;
const pengKali = 0.90;
let nilaiSekarang = nilaiAwal;
const result = {};
const res = [991, 767, 575, 474];
const className = 'network-title-sub';
for (r of res) {
  nilaiSekarang *= pengKali;
  result[r] = nilaiSekarang.toFixed(2);
  console.log(`.${className} {
    font-size: ${nilaiSekarang.toFixed(2)}px;
  }`);
}

console.table(result);