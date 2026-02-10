// слайдер
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelector('.dots');
    let current = 0;


    slides.forEach((_, i) => {
        const dot = document.createElement('span');
        dot.className = 'dot';
        if (i === 0) dot.classList.add('active');
        dot.onclick = () => goToSlide(i);
        dots.appendChild(dot);
    });

    function goToSlide(n) {
        document.querySelectorAll('.slide, .dot').forEach(el => el.classList.remove('active'));
        slides[n].classList.add('active');
        dots.children[n].classList.add('active');
        current = n;
    }

    setInterval(() => {
        current = (current + 1) % slides.length;
        goToSlide(current);
    }, 3000);

    // аккордеон
    const accordionHeaders = document.querySelectorAll('.accordion-header');

    accordionHeaders.forEach(header => {
        header.addEventListener('click', function () {
            const content = this.nextElementSibling;
            const card = this.closest('.feature-card');

            document.querySelectorAll('.accordion-content.active').forEach(activeContent => {
                if (activeContent !== content) {
                    activeContent.classList.remove('active');
                    activeContent.closest('.feature-card').classList.remove('active');
                }
            });

            content.classList.toggle('active');
            card.classList.toggle('active');
        });
    });



});
//стрелка

function checkScroll() {
    const scrollToTop = document.getElementById('scrollToTop');
    const banner = document.querySelector('.banner');

    if (banner) {
        const bannerHeight = banner.offsetHeight;
        const scrollPosition = window.scrollY;

        if (scrollPosition > bannerHeight) {
            scrollToTop.classList.add('active');
        } else {
            scrollToTop.classList.remove('active');
        }
    } else {

        if (window.scrollY > 300) {
            scrollToTop.classList.add('active');
        } else {
            scrollToTop.classList.remove('active');
        }
    }
}

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const scrollToTopBtn = document.getElementById('scrollToTop');
    window.addEventListener('scroll', checkScroll);
    scrollToTopBtn.addEventListener('click', scrollToTop);

    checkScroll();

    // модалка
    const promoBtn = document.querySelector('.btn_banner2 button');
    const modal = document.getElementById('promoModal');
    const closeModal = document.getElementById('closeModal');
    const copyBtn = document.getElementById('copyPromo');

    promoBtn.addEventListener('click', function () {
        modal.classList.add('active');
    });

    closeModal.addEventListener('click', function () {
        modal.classList.remove('active');
    });

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.classList.remove('active');
        }
    });

    copyBtn.addEventListener('click', function () {
        const promoCode = document.querySelector('.promo-code').textContent;

        navigator.clipboard.writeText(promoCode).then(() => {

            const originalText = copyBtn.textContent;
            copyBtn.textContent = 'Скопировано!';
            copyBtn.classList.add('copied');

            setTimeout(() => {
                copyBtn.textContent = originalText;
                copyBtn.classList.remove('copied');
            }, 2000);
        });
    });

});

// выпадающее меню
document.addEventListener('DOMContentLoaded', function () {
    const dropdownBtn = document.querySelector('.dropdown-btn');
    const dropdownContent = document.querySelector('.dropdown-content');

    dropdownBtn.addEventListener('click', function (e) {
        e.stopPropagation(); 
        dropdownContent.classList.toggle('show');
    });


    document.addEventListener('click', function () {
        dropdownContent.classList.remove('show');
    });

  
    dropdownContent.addEventListener('click', function (e) {
        e.stopPropagation();
    });
});