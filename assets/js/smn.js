(function ($) {
    $(function () {
        document.querySelectorAll('a[href]').forEach(function (link) {
            if (/\.pdf$/i.test(link.pathname)) {
                link.target = '_blank';
                link.relList.remove('opener');
                link.relList.add('noopener');
            }
        });

        $('.wp-block-post-template.is-style-slider').not('.slick-initialized').each(function () {
            var $slider = $(this);
            var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (!$slider.children().length) {
                return;
            }

            $slider.slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                rows: 0,
                infinite: true,
                autoplay: !reducedMotion,
                arrows: false,
                dots: false,
                speed: reducedMotion ? 0 : 300
            });
        });

        $('.wp-block-group.is-style-carousel, .wp-block-post-template').filter(function () {
            return $(this).hasClass('is-style-carousel') ||
                $(this).closest('.wp-block-query').hasClass('is-style-carousel');
        }).not('.slick-initialized').each(function () {
            var $carousel = $(this);
            var slideCount = $carousel.children().length;

            if (!slideCount) {
                return;
            }

            $carousel.addClass('is-style-carousel').slick({
                slidesToShow: Math.min(2.5, slideCount),
                slidesToScroll: 1,
                rows: 0,
                infinite: false,
                autoplay: false,
                dots: false,
                speed: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 300,
                prevArrow: $('<button>', {
                    type: 'button',
                    class: 'slick-prev',
                    'aria-label': smnCarouselLabels.previous,
                    text: smnCarouselLabels.previous
                }).prop('outerHTML'),
                nextArrow: $('<button>', {
                    type: 'button',
                    class: 'slick-next',
                    'aria-label': smnCarouselLabels.next,
                    text: smnCarouselLabels.next
                }).prop('outerHTML'),
                responsive: [{
                    breakpoint: 782,
                    settings: {
                        slidesToShow: Math.min(1.2, slideCount)
                    }
                }]
            });
        });
        var $mobileCarousels = $('.wp-block-group.is-style-carousel-mobile');
        var mobileQuery = window.matchMedia('(max-width: 781px)');

        // Slick only below 782px; restore the original layout on wider screens.
        function toggleMobileCarousels() {
            $mobileCarousels.each(function () {
                var $carousel = $(this);
                var slideCount = $carousel.children().length;

                if (!mobileQuery.matches) {
                    if ($carousel.hasClass('slick-initialized')) {
                        $carousel.slick('unslick');
                    }
                    return;
                }

                if (!slideCount || $carousel.hasClass('slick-initialized')) {
                    return;
                }

                $carousel.slick({
                    slidesToShow: Math.min(1.2, slideCount),
                    slidesToScroll: 1,
                    rows: 0,
                    infinite: false,
                    autoplay: false,
                    dots: false,
                    speed: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 300,
                    prevArrow: $('<button>', {
                        type: 'button',
                        class: 'slick-prev',
                        'aria-label': smnCarouselLabels.previous,
                        text: smnCarouselLabels.previous
                    }).prop('outerHTML'),
                    nextArrow: $('<button>', {
                        type: 'button',
                        class: 'slick-next',
                        'aria-label': smnCarouselLabels.next,
                        text: smnCarouselLabels.next
                    }).prop('outerHTML')
                });
            });
        }

        if ($mobileCarousels.length) {
            toggleMobileCarousels();
            mobileQuery.addEventListener('change', toggleMobileCarousels);
        }
    });
})(jQuery);

// Añade clase a body cuando se hace scroll
window.addEventListener("scroll", function() {
    if (window.scrollY > 80) {
        document.body.classList.add("scrolled");
    } else {
        document.body.classList.remove("scrolled");
    }
});
// Añade botones de scroll a la izquierda y derecha
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".is-style-group-horizontal-scroll-btns").forEach((content) => {
        if (content.children.length > 1) {
            const rightBtn = document.createElement("button");
            rightBtn.classList.add("scrolling-button", "scrolling-button--right");
            rightBtn.innerHTML = "→";
            rightBtn.disabled = false;

            const leftBtn = document.createElement("button");
            leftBtn.classList.add("scrolling-button", "scrolling-button--left");
            leftBtn.innerHTML = "←";
            leftBtn.disabled = true;

            const buttonContainer = document.createElement("div");
            buttonContainer.classList.add("scrolling-button-container");
            buttonContainer.appendChild(leftBtn);
            buttonContainer.appendChild(rightBtn);
            //content.parentNode.insertBefore(buttonContainer, content.nextSibling);
            // Agregar el contenedor de botones antes del contenido
            content.parentNode.insertBefore(buttonContainer, content);

            // Desplazamiento fijo para móvil y desktop
            function getScrollStep() {
                return window.innerWidth < 768 ? 400 : 288;
            }

            rightBtn.addEventListener("click", () => {
                const scrollContent = content;
                const scrollStep = getScrollStep();
                scrollContent.scrollLeft += scrollStep;
                leftBtn.disabled = false;

                if (scrollContent.scrollWidth - scrollContent.scrollLeft - scrollContent.clientWidth <= 0) {
                    rightBtn.disabled = true;
                }
            });

            leftBtn.addEventListener("click", () => {
                const scrollContent = content;
                const scrollStep = getScrollStep();
                scrollContent.scrollLeft -= scrollStep;
                rightBtn.disabled = false;

                if (scrollContent.scrollLeft <= 0) {
                    leftBtn.disabled = true;
                }
            });
        }
    });
});

// Añade drag para los elementos con scroll horizontal
document.addEventListener('DOMContentLoaded', (event) => {
    const sliders = document.querySelectorAll('.is-style-group-horizontal-scroll');
    let isDown = false;
    let startX;
    let scrollLeft;
  
    // Añade el evento a cada slider
    sliders.forEach(slider => {
        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('active');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });
        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.classList.remove('active');
        });
        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.classList.remove('active');
        });
        slider.addEventListener('mousemove', (e) => {
            if(!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 3; //scroll-fast
            slider.scrollLeft = scrollLeft - walk;
            console.log(walk);
        });
    });
  
  });

//Rank Math FAQ Dropdown
document.addEventListener('DOMContentLoaded', (event) => {
    const faqs = document.querySelectorAll('.rank-math-list-item');
    faqs.forEach(faq => {
        const question = faq.querySelector('.rank-math-question');
        question.addEventListener('click', () => {
            faq.classList.toggle('active');
        });
    });
});

// Navegación suave para enlaces a anclas
// Navegación suave para enlaces a anclas con offset para barra fija
document.addEventListener('DOMContentLoaded', (event) => {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    const offset = 120; // px
    anchorLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            // Ignora enlaces vacíos o solo "#"
            if (!href || href === '#') return;
            e.preventDefault();
            const targetId = href.substring(1);
            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                const elementPosition = targetElement.getBoundingClientRect().top + window.pageYOffset;
                const offsetPosition = elementPosition - offset;
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
});

// Redirige a la página de gracias tras enviar un formulario con Contact Form 7
document.addEventListener('wpcf7mailsent', function(event) {
    window.location.href = '/gracias/';
}, false);

// Reproducir automáticamente los vídeos con etiqueta <video> al hacer scroll
document.addEventListener('DOMContentLoaded', (event) => {
    const videos = document.querySelectorAll('video');
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.5
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.play();
            } else {
                entry.target.pause();
            }
        });
    }, observerOptions);

    videos.forEach(video => {
        observer.observe(video);
    });
});

// Abre todos los links externos en pestaña nueva
document.addEventListener('DOMContentLoaded', (event) => {
    const links = document.querySelectorAll('a[href^="http"]');
    links.forEach(link => {
        if (link.hostname !== window.location.hostname) {
            link.setAttribute('target', '_blank');
            link.setAttribute('rel', 'noopener noreferrer');
        }
    });
});
// Mostrar .contenido-pagina-wrapper al marcar el checkbox de aceptación de Contact Form 7
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.wpcf7-acceptance input').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            if (checkbox.checked) {
                const wpcf7Parent = checkbox.closest('.wpcf7');
                if (wpcf7Parent) {
                    const contenidoWrapper = wpcf7Parent.querySelector('.contenido-pagina-wrapper');
                    if (contenidoWrapper) {
                        contenidoWrapper.style.display = 'block';
                    }
                }
            }
            // No hacer nada al desactivar el checkbox
        });
    });
});