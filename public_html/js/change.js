document.addEventListener('DOMContentLoaded', () => {
  const darkButton = document.querySelector('.dark');
  const whiteButton = document.querySelector('.white');

  // Функция для применения темы ко всем элементам с нужными классами
  function applyTheme(theme) {
    const borderElements = document.querySelectorAll('.border');
    const backColorElements = document.querySelectorAll('.back_color');
    const burgerMenuElements = document.querySelectorAll('.burger_menu');
    const bodyColorElements = document.querySelectorAll('.body_color');

    if (theme === 'dark') {
      document.documentElement.style.setProperty('--primary-gradient', 'linear-gradient(135deg,rgb(0, 139, 0), #003300)');
      borderElements.forEach(el => {
        el.style.transition = 'all 0.3s ease';
        el.style.border = '2px solid rgb(1, 53, 1)';
      });
      backColorElements.forEach(el => {
        el.style.transition = 'all 0.3s ease';
        el.style.background = 'var(--primary-gradient)';
      });
      burgerMenuElements.forEach(el => el.style.background = 'rgba(0, 0, 0, 0.8)');
      bodyColorElements.forEach(el => el.style.background = 'rgba(0, 128, 0, 0.05)');
    } else if (theme === 'white') {
      document.documentElement.style.setProperty('--primary-gradient', 'linear-gradient(135deg, rgb(45, 2, 201),rgb(14, 0, 92))');
      borderElements.forEach(el => el.style.border = '2px solid rgb(0, 2, 112)');
      backColorElements.forEach(el => el.style.background = 'linear-gradient(135deg, rgb(45, 2, 201),rgb(14, 0, 92)');
      burgerMenuElements.forEach(el => el.style.background = 'rgba(0, 0, 0, 0.8)');
      bodyColorElements.forEach(el => el.style.background = '#fff');
    }
  }

  // Загрузка сохраненной темы из localStorage или применение светлой темы по умолчанию
  const savedTheme = localStorage.getItem('theme') || 'white';
  applyTheme(savedTheme);

  // Обработчик для кнопки "dark"
  darkButton.addEventListener('click', () => {
    applyTheme('dark');
    localStorage.setItem('theme', 'dark');
  });

  // Обработчик для кнопки "white"
  whiteButton.addEventListener('click', () => {
    applyTheme('white');
    localStorage.setItem('theme', 'white');
  });
});