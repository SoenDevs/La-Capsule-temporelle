const toggle = document.querySelector('.header__toggle');
const nav = document.querySelector('.nav');
const icon = toggle.querySelector('img');

toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    icon.src = open ? 'assets/icons/close.svg' : 'assets/icons/menu.svg';
});