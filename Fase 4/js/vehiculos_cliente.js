/* En los formularios de cita y de orden: la lista de vehículos solo muestra los del cliente elegido */
const selectCliente = document.getElementById('cliente_id');
const selectVehiculo = document.getElementById('vehiculo_id');

function filtrarVehiculos() {
  const cliente = selectCliente.value;
  const opciones = selectVehiculo.options;
  for (let i = 1; i < opciones.length; i++) {
    const coincide = (opciones[i].dataset.cliente === cliente);
    opciones[i].hidden = !coincide;
    opciones[i].disabled = !coincide;
  }
  /* Si el vehículo elegido no es de este cliente, se borra la elección */
  const elegida = opciones[selectVehiculo.selectedIndex];
  if (selectVehiculo.value !== '' && elegida.dataset.cliente !== cliente) {
    selectVehiculo.value = '';
  }
}

selectCliente.addEventListener('change', filtrarVehiculos);
filtrarVehiculos();
