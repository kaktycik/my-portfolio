const burger = document.querySelector('.burger');
const burgerMenu = document.querySelector('.burger_menu');
burger.addEventListener('click', () => {
    burgerMenu.classList.toggle('active'); // Переключаем класс active
});