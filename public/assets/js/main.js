window.addEventListener('scroll', function () {
    document.getElementById('header-nav').classList.toggle('headernav-scroll', window.scrollY > 135);
});

const offcanvasCartEl = document.getElementById('offcanvasCart');
const offcanvasCart = new bootstrap.Offcanvas(offcanvasCartEl);

document.getElementById('cart-open').addEventListener('click', (e) => {
    e.preventDefault();
    offcanvasCart.toggle();
});

document.querySelectorAll('.closecart').forEach(item => {
    item.addEventListener('click', (e) => {
        e.preventDefault();
        offcanvasCart.hide();
        let href = item.dataset.href;
        document.getElementById(href).scrollIntoView();
    });
});



$(document).ready(function () {
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('#top').fadeIn();
        } else {
            $('#top').fadeOut();
        }
    });

    $('#top').click(function () {
        $('html, body').animate({ scrollTop: 0 }, 500);
        return false;
    });

    $(".owl-carousel-full").owlCarousel({
        margin: 20,
        loop: true,
        autoplay: true,
        autoplayTimeout: 3000,
        responsive: {
            0: {
                items: 1
            },
            500: {
                items: 2
            },
            700: {
                items: 3
            },
            1000: {
                items: 4
            }
        }
    });
});


///////////////// button social

document.getElementById('x-message').onmouseover = function(){
    document.getElementById('x-social').style.visibility = 'visible';
}
document.getElementById('x-message').onmouseout = function(){
        document.getElementById('x-social').style.visibility = 'hidden';
}

///////////////// search input


const div = document.querySelector( '#search_list');
div.style.display = 'none';

document.addEventListener( 'click', (e) => {
    const withinBoundaries = e.composedPath().includes(div);

    if ( ! withinBoundaries ) {
        div.style.display = 'none';
    }
})



const input_search  = document.querySelector( '#search');

input_search.addEventListener('input', function (evt) {
    div.style.display = 'block';
});


/////////////////////

[].forEach.call(document.querySelectorAll('img[data-src]'), function(img) {
    img.setAttribute('src', img.getAttribute('data-src'));
    img.onload = function() {
        img.removeAttribute('data-src');
    };
});

let servicesImg = document.getElementById('service-img');

if ((window.innerWidth < 768)) servicesImg.style.display = 'none';



///////////////////////////////////////

window.onload = function(event) {

    let viber = document.getElementById('viber_numb')

    let dropdowns = document.querySelectorAll('.dropdown-toggle');

    let breadcrumbs = document.querySelector('.breadcrumbs');

    if ((window.innerWidth < 768))  {

        viber.href = 'viber://add?number=375291264804';

        breadcrumbs ? breadcrumbs.style.display = 'none' : '';

    }else {
        viber.href = 'viber://chat?number=+375291264804';

        dropdowns.forEach(dropdown => dropdown.setAttribute('data-bs-toggle', ''))
    }



}












