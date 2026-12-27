(function () {
    'use strict';

    var burger = document.querySelector('[data-burger]');
    var nav = document.querySelector('[data-nav]');
    if (burger && nav) {
        burger.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    var slider = document.querySelector('[data-slider]');
    if (slider) {
        var slides = slider.querySelectorAll('.slide');
        var dots = slider.querySelectorAll('.slider__dot');
        var index = 0;
        var timer = null;

        function show(next) {
            index = (next + slides.length) % slides.length;
            slides.forEach(function (slide, i) {
                slide.classList.toggle('is-active', i === index);
            });
            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === index);
                dot.setAttribute('aria-current', i === index ? 'true' : 'false');
            });
        }

        function start() {
            stop();
            timer = setInterval(function () { show(index + 1); }, 6000);
        }

        function stop() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () {
                show(i);
                start();
            });
        });

        slider.addEventListener('mouseenter', stop);
        slider.addEventListener('mouseleave', start);
        slider.addEventListener('focusin', stop);
        slider.addEventListener('focusout', start);
        start();
    }

    var tools = document.querySelector('[data-a11y]');
    if (tools) {
        var current = parseInt(document.body.getAttribute('data-font-scale') || '100', 10);
        function apply(scale) {
            current = Math.min(150, Math.max(80, scale));
            document.documentElement.style.fontSize = current + '%';
            document.body.setAttribute('data-font-scale', String(current));
        }
        var plus = tools.querySelector('[data-zoom="plus"]');
        var minus = tools.querySelector('[data-zoom="minus"]');
        var reset = tools.querySelector('[data-zoom="reset"]');
        if (plus) plus.addEventListener('click', function () { apply(current + 10); });
        if (minus) minus.addEventListener('click', function () { apply(current - 10); });
        if (reset) reset.addEventListener('click', function () { apply(100); });
    }
})();
