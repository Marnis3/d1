const init = () => {
    initPhoneMask();
    initSlider();
};

document.addEventListener('DOMContentLoaded', init);
document.addEventListener('livewire:navigated', init);

function initPhoneMask() {
    const phone = document.querySelector('input[name="phone"]');
    if (!phone) return;

    const mask = (val) => {
        let digits = val.replace(/\D/g, '');
        if (!digits) return '';
        if (digits[0] === '8') digits = '7' + digits.slice(1);
        if (digits[0] !== '7') digits = '7' + digits;
        digits = digits.slice(0, 11);

        let out = '+7';
        if (digits.length >= 2)  out += ' (' + digits.slice(1, Math.min(4, digits.length));
        if (digits.length >= 5)  out += ') ' + digits.slice(4, Math.min(7, digits.length));
        if (digits.length >= 8)  out += '-'  + digits.slice(7, Math.min(9, digits.length));
        if (digits.length >= 10) out += '-'  + digits.slice(9, 11);
        return out;
    };

    phone.addEventListener('input', (e) => {
        const formatted = mask(e.target.value);
        e.target.value = formatted;
    });

    phone.addEventListener('focus', (e) => {
        if (!e.target.value) e.target.value = '+7 (';
    });

    phone.addEventListener('blur', (e) => {
        if (e.target.value === '+7 (' || e.target.value === '+7') e.target.value = '';
    });
}

function initSlider() {
    const track = document.querySelector('[data-slider-track]');
    if (!track) return;

    const prev  = document.querySelector('[data-slider-prev]');
    const next  = document.querySelector('[data-slider-next]');
    const dots  = document.querySelectorAll('[data-slider-dot]');
    const total = track.children.length;
    let current = 0;
    let timer   = null;

    const goTo = (n) => {
        current = ((n % total) + total) % total;
        track.style.transform = `translateX(-${current * 100}%)`;
        dots.forEach((d, i) => {
            d.style.opacity = i === current ? '1' : '0.3';
        });
    };

    const resetTimer = () => {
        clearInterval(timer);
        timer = setInterval(() => goTo(current + 1), 4500);
    };

    prev?.addEventListener('click', () => { goTo(current - 1); resetTimer(); });
    next?.addEventListener('click', () => { goTo(current + 1); resetTimer(); });
    dots.forEach((d, i) => d.addEventListener('click', () => { goTo(i); resetTimer(); }));

    goTo(0);
    resetTimer();
}
