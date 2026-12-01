// Coordenadas de respaldo (Ciudad Juárez, Chihuahua)
const FALLBACK_LAT = 31.6904;
const FALLBACK_LON = -106.4245;
const API_KEY = "c49e0b78b20afbccb2ab76cae865caed";

document.addEventListener("DOMContentLoaded", () => {
    obtenerUbicacionDispositivo();
});

function obtenerUbicacionDispositivo() {
    if (!("geolocation" in navigator)) {
        console.error("Error: Este navegador no soporta la API de Geolocalización.");
        usarCoordenadasRespaldo("Navegador no compatible");
        return;
    }

    console.log("Solicitando permiso de ubicación al usuario...");

    const opciones = {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0
    };

    navigator.geolocation.getCurrentPosition(
        (posicion) => {
            const latitud = posicion.coords.latitude;
            const longitud = posicion.coords.longitude;
            const precision = posicion.coords.accuracy;

            console.log("Permiso de ubicación concedido.");
            console.log(`Latitud: ${latitud}`);
            console.log(`Longitud: ${longitud}`);
            console.log(`Precisión aproximada: ${precision.toFixed(2)} metros`);

            consultarClima(latitud, longitud, "Ubicación actual");
        },
        (error) => {
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    console.warn("Permiso denegado: El usuario rechazó compartir la ubicación del dispositivo.");
                    break;
                case error.POSITION_UNAVAILABLE:
                    console.error("Ubicación no disponible: No se pudo determinar la posición actual.");
                    break;
                case error.TIMEOUT:
                    console.error("Tiempo agotado: Se excedió el tiempo de espera para obtener la ubicación.");
                    break;
                default:
                    console.error("Error desconocido al obtener la ubicación:", error.message);
                    break;
            }
            usarCoordenadasRespaldo("Ciudad Juárez (Respaldo)");
        },
        opciones
    );
}

function usarCoordenadasRespaldo(motivo) {
    console.info(`Activando coordenadas de respaldo -> Latitud: ${FALLBACK_LAT}, Longitud: ${FALLBACK_LON}`);
    consultarClima(FALLBACK_LAT, FALLBACK_LON, motivo);
}

async function consultarClima(lat, lon, etiquetaUbicacion) {
    const url = `https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lon}&appid=${API_KEY}&units=metric&lang=es`;

    try {
        const respuesta = await fetch(url);
        if (!respuesta.ok) {
            throw new Error(`Error HTTP: ${respuesta.status}`);
        }
        const datos = await respuesta.json();

        document.getElementById("clima-ubicacion").textContent = `${datos.name} • ${etiquetaUbicacion}`;
        document.getElementById("clima-temp").textContent = `${Math.round(datos.main.temp)} °C - ${datos.weather[0].description}`;
        document.getElementById("clima-humedad").textContent = `Humedad: ${datos.main.humidity}%`;

        const icono = document.getElementById("clima-icono");
        icono.src = `https://openweathermap.org/img/wn/${datos.weather[0].icon}@2x.png`;
        icono.style.display = "block";
    } catch (err) {
        console.error("Error al consultar OpenWeatherMap:", err);
        document.getElementById("clima-ubicacion").textContent = "Clima no disponible";
    }
}
