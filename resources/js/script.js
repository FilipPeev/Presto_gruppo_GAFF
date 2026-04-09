

document.addEventListener("DOMContentLoaded", () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {


                entry.target.classList.add("active");
            } else {
                entry.target.classList.remove("active");
            }
        });
    });

    // Osserva sia gli elementi animate-on-scroll che animate-from-left
    const animatedElements = document.querySelectorAll(".animate-on-scroll, .svgblob");
    animatedElements.forEach((el) => observer.observe(el));
});


//Swiper
var swiper = new Swiper(".mySwiper", {
    effect: "cards",
    grabCursor: true,
});

// Seleziona il pulsante
const backToTopButton = document.getElementById("backToTop");

// Mostra il pulsante quando si scorre verso il basso
window.addEventListener("scroll", function () {
    if (window.scrollY > 300) {
        backToTopButton.classList.add("show");
    } else {
        backToTopButton.classList.remove("show");
    }
});

// Aggiungi un listener di clic al pulsante
backToTopButton.addEventListener("click", function () {
    window.scrollTo({
        top: 0, // Torna all'inizio
        behavior: "smooth" // Effetto fluido
    });
});
const words = document.getElementsByTagName('span');
const cites = document.getElementsByTagName('cite');

const animate = () => {
    let maxDelay = 0;
    let maxDuration = 0;

    // Animazione per ciascuna parola
    Array.from(words).forEach((word) => {
        const duration = parseFloat(word.dataset.duration) || 0;
        const delay = parseFloat(word.dataset.delay) || 0;
        const blur = parseFloat(word.dataset.blur) || 0;

        maxDelay = Math.max(delay, maxDelay);
        maxDuration = Math.max(duration, maxDuration);

        // Imposta il blur iniziale
        word.style.filter = `blur(${blur}px)`;

        // Imposta le animazioni e i tempi
        setTimeout(() => {
            word.classList.add('animate');
            word.style.transition = `all ${duration}s ease-in ${delay}s`;
        }, delay * 10); // Ritardo in millisecondi
    });

    // Animazione per <cite>
    Array.from(cites).forEach((cite) => {
        setTimeout(() => {
            cite.classList.add('animate');
            cite.style.transition = `all ${maxDuration}s ease-in ${maxDelay}s`;
        }, maxDelay * 1000); // Ritardo massimo
    });

    // Reset delle animazioni
    const baseDelay = 3; // Ritardo base per il reset
    setTimeout(() => {
        Array.from(words).forEach((word) => {
            word.classList.remove('animate');
        });

        Array.from(cites).forEach((cite) => {
            cite.classList.remove('animate');
        });

        // Richiama l'animazione dopo il reset
        setTimeout(animate, (baseDelay + maxDuration * 2) * 1000);
    }, (maxDuration + maxDelay) * 1000);
};

// Avvia l'animazione
animate();

document.addEventListener("DOMContentLoaded", function () {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.textContent, 10);
                let current = 0;
                const duration = 4000;
                const increment = target / (duration / 100);

                const animateCounter = () => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(interval);
                    }
                    counter.textContent = Math.ceil(current);
                };

                const interval = setInterval(animateCounter, 100);
                observer.unobserve(counter);
            }
        });
    });

    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => observer.observe(counter));
});

const container = document.querySelector('.container-laterale');
container.addEventListener('animationend', () => {
    container.classList.remove('active');
});
let left_side = document.querySelector(".left-side-laterale");
let card = document.querySelector(".card-laterale");
let triangle = document.querySelector(".triangle-laterale");

left_side.addEventListener('click', function () {
    card.classList.toggle('widen');
    triangle.classList.toggle('righttriangle');

});
function changeImage(element) {
    var mainImage = document.getElementById('main_product_image');
    mainImage.src = element.src;
}