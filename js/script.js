document.addEventListener('DOMContentLoaded', function() {
    console.log("sistema de InnovaBet cargado correctamente");

    // Revisamos si la URL trae el parámetro ?status=exito
    const urlParams = new URLSearchParams(window.location.search);
    const statusActual = urlParams.get('status');

    if (statusActual === 'exito') {
        // Si el formulario se envió con éxito, muestra este mensaje
        alert("¡Solicitud enviada con éxito! Un asesor se pondrá en contacto contigo pronto.");
    } else {
        // Si es una visita normal a la página, muestra la bienvenida
        alert("Bienvenido a InnovaBet");
    }

    // Reloj dinámico en tiempo real (12 horas)
    function actualizarReloj() {
        const ahora = new Date();
        let horas = ahora.getHours();
        const minutos = String(ahora.getMinutes()).padStart(2, '0');
        const segundos = String(ahora.getSeconds()).padStart(2, '0');
        const ampm = horas >= 12 ? 'PM' : 'AM';

        horas = horas % 12 || 12;
        const horasFormateadas = String(horas).padStart(2, '0');

        const relojElemento = document.getElementById("reloj");
        if (relojElemento) {
            relojElemento.textContent = `Hora actual: ${horasFormateadas}:${minutos}:${segundos} ${ampm}`;
        }
    }
    setInterval(actualizarReloj, 1000);
    actualizarReloj();

    // Evento change en el menú desplegable <select>
    const selectServicio = document.getElementById("servicio");
    if (selectServicio) {
        selectServicio.addEventListener("change", function(e) {
            console.log("Servicio seleccionado:", e.target.value);
        });
    }

    // Eventos de mouseover y mouseleave en botones
    const botones = document.querySelectorAll("input[type='submit'], input[type='reset']");
    botones.forEach(function(boton) {
        boton.addEventListener("mouseover", function() {
            console.log("El cursor entró al botón:", boton.value);
        });
        boton.addEventListener("mouseleave", function() {
            console.log("El cursor salió del botón:", boton.value);
        });
    });
});