/* Menú del celular: se abre con el botón de la cabecera y se cierra con Escape o tocando afuera */
const botonMenu = document.getElementById('btn-menu');
const menu = document.getElementById('menu-principal');
const fondo = document.getElementById('menu-fondo');

function abrirMenu(abrir) {
  menu.classList.toggle('abierto', abrir);
  fondo.hidden = !abrir;
  botonMenu.setAttribute('aria-expanded', String(abrir));
  botonMenu.setAttribute('aria-label', abrir ? 'Cerrar menú' : 'Abrir menú');
}

botonMenu.addEventListener('click', function () {
  abrirMenu(!menu.classList.contains('abierto'));
});
fondo.addEventListener('click', function () {
  abrirMenu(false);
});
document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape' && menu.classList.contains('abierto')) {
    abrirMenu(false);
  }
});
