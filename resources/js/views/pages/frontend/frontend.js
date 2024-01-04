$(document).ready(function () {
    $('.lazy').Lazy({
        scrollDirection: 'vertical',
    });
    new WOW().init();
});


{
    const mainElement = document.getElementById('main');
    const mainNav = document.getElementById('nav-main');
    window.addEventListener("scroll", (event) => {
        if (this.scrollY > 95) mainNav.classList.add('glass-nav');
        else mainNav.classList.remove('glass-nav');
    });

    if (this.scrollY > 95) mainNav.classList.add('glass-nav');
    else mainNav.classList.remove('glass-nav');
}

function setBtnLoading(element, text, status = true) {
    const el = $(element);
    if (status) {
        el.attr("disabled", "");
        el.html(`<span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"> </span> <span>${text}</span>`);
    } else {
        el.removeAttr("disabled");
        el.html(text);
    }
}

{
    const nilaiAwal = 60;
    const pengKali = 0.90;
    let nilaiSekarang = nilaiAwal;
    const result = {};
    const res = [991, 767, 575, 474];
    const className = '.hero-sub-title';
    let out = '';
    for (r of res) {
        nilaiSekarang *= pengKali;
        result[r] = nilaiSekarang.toFixed(2);
        out += (`${className} {
        font-size: ${nilaiSekarang.toFixed(2)}px;
    }
    
    `);
    }

    console.log(out);
}












