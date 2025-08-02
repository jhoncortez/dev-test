const eliminarEmpleado = (id) => {
  if (confirm("¿Está seguro de eliminar este empleado?")) {
    fetch('delete.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded', // O 'application/json'
      },
      body: new URLSearchParams({ id }) // Si usas JSON: body: JSON.stringify({ id })
    })
      .then(response => {
        if (!response.ok) throw new Error("Error en la respuesta");
        return response.json();
      })
      .then(data => {
        if (data.estado === 'ok') {
          window.location.replace('index.php');
        } else {
          alert('Error al eliminar el empleado');
        }
      })
      .catch(error => {
        console.error("Error en fetch:", error);
        alert('Error al conectar con el servidor');
      });
  }
};