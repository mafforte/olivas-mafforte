// Olivas SaaS Hub - Main JavaScript
import '../scss/main.scss';

console.log('Olivas SaaS Hub - Build de Produção carregado', 
    'color: #00d1ff; font-weight: bold;');

//Theme Toggle
const toggle = document.querySelector('.theme-toggle');

toggle.addEventListener('click', () => {
  document.body.classList.toggle('dark-mode');

  localStorage.setItem(
    'theme',
    document.body.classList.contains('dark-mode') ? 'dark' : 'light'
  );
});

if (localStorage.getItem('theme') === 'dark') {
  document.body.classList.add('dark-mode');
}