/* Al crear una orden: suma el precio de los servicios marcados y muestra el total */
const casillas = document.querySelectorAll('#lista-servicios input');
const textoTotal = document.getElementById('total');

function mostrarTotal() {
  let total = 0;
  for (let i = 0; i < casillas.length; i++) {
    if (casillas[i].checked) {
      total = total + Number(casillas[i].dataset.precio);
    }
  }
  textoTotal.textContent = 'B/. ' + total.toFixed(2);
}

for (let i = 0; i < casillas.length; i++) {
  casillas[i].addEventListener('change', mostrarTotal);
}
mostrarTotal();
