/*
 * ==========================================================
 * WEB WORKER DEL DASHBOARD (THREAD EN SEGUNDO PLANO)
 * ==========================================================
 * Este archivo corre en un HILO (thread) separado del
 * navegador, no en el hilo principal de la página.
 *
 * ¿Qué optimiza?
 *   1. Hace las 3 consultas al servidor EN PARALELO
 *      (resumen, próximas citas y actividad) en lugar de
 *      una tras otra.
 *   2. Lee el JSON y hace todos los cálculos (porcentajes de
 *      la gráfica, agrupar citas por día, tiempos "hace 5
 *      min", formatos de fecha) fuera del hilo principal.
 *
 * Así la página se dibuja de inmediato y nunca se congela
 * mientras llegan y se procesan los datos.
 *
 * Comunicación:
 *   página -> worker : { urlApi: "..." }
 *   worker -> página : { tipo: "datos" | "sesion" | "error", ... }
 */

const DIAS_SEMANA = ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"];

const MESES = ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"];


self.onmessage = async function (evento) {

    const urlApi = evento.data && evento.data.urlApi;

    if (!urlApi) {

        return;

    }

    const inicio = performance.now();

    try {

        // Las 3 peticiones salen al mismo tiempo.
        const [resumen, proximas, actividad] = await Promise.all([

            pedir(urlApi + "?accion=resumen"),

            pedir(urlApi + "?accion=proximas"),

            pedir(urlApi + "?accion=actividad")

        ]);

        self.postMessage({

            tipo: "datos",

            tarjetas: prepararTarjetas(resumen.resumen || {}),

            ranking: prepararRanking(resumen.medicos || []),

            proximas: agruparCitasPorDia(proximas.citas || []),

            actividad: prepararActividad(actividad.actividad || []),

            milisegundos: Math.round(performance.now() - inicio)

        });

    } catch (error) {

        self.postMessage({

            tipo: error.sesion ? "sesion" : "error",

            mensaje: error.message || "No se pudo cargar el dashboard."

        });

    }

};


/*
 * ----------------------------------------------------------
 * PETICION AL SERVIDOR (CON LA COOKIE DE SESION)
 * ----------------------------------------------------------
 */

async function pedir(url) {

    const respuesta = await fetch(url, { credentials: "same-origin", cache: "no-store" });

    let datos = null;

    try {

        datos = await respuesta.json();

    } catch (e) {

        datos = null;

    }

    if (respuesta.status === 401) {

        const error = new Error("Su sesión expiró.");

        error.sesion = true;

        throw error;

    }

    if (!respuesta.ok || !datos || datos.exito !== true) {

        throw new Error((datos && datos.mensaje) || "No se pudo cargar el dashboard.");

    }

    return datos;

}


/*
 * ----------------------------------------------------------
 * TARJETAS
 * ----------------------------------------------------------
 */

function prepararTarjetas(r) {

    const numero = (valor) => Number(valor || 0).toLocaleString("es-MX");

    return {

        totalMedicos: numero(r.totalMedicos),

        totalPacientes: numero(r.totalPacientes),

        totalCitas: numero(r.totalCitas),

        citasHoy: numero(r.citasHoy),

        citasPendientes: numero(r.citasPendientes),

        edadPromedio: r.edadPromedio === null || r.edadPromedio === undefined
            ? "--"
            : Number(r.edadPromedio).toLocaleString("es-MX", { maximumFractionDigits: 1 }) + " años",

        movimientosHoy: numero(r.movimientosHoy)

    };

}


/*
 * ----------------------------------------------------------
 * GRAFICA DE MEDICOS CON MAS CITAS (PORCENTAJES)
 * ----------------------------------------------------------
 */

function prepararRanking(medicos) {

    const maximo = medicos.reduce((max, m) => Math.max(max, Number(m.totalCitas)), 0);

    return medicos.map((m) => ({

        nombre: m.nombreMedico,

        departamento: m.numeroDepartamento,

        totalCitas: Number(m.totalCitas),

        pendientes: Number(m.citasPendientes),

        pacientes: Number(m.totalPacientes),

        porcentaje: maximo === 0 ? 0 : Math.round((Number(m.totalCitas) / maximo) * 100)

    }));

}


/*
 * ----------------------------------------------------------
 * PROXIMAS CITAS AGRUPADAS POR DIA
 * ----------------------------------------------------------
 */

function agruparCitasPorDia(citas) {

    const hoy = soloFecha(new Date());

    const grupos = [];

    let grupoActual = null;

    citas.forEach(function (cita) {

        if (!grupoActual || grupoActual.fecha !== cita.fechaCita) {

            grupoActual = { fecha: cita.fechaCita, titulo: tituloDia(cita.fechaCita, hoy), citas: [] };

            grupos.push(grupoActual);

        }

        grupoActual.citas.push({

            numCita: cita.numCita,

            hora: cita.horaCita,

            paciente: cita.nombrePaciente,

            edad: cita.edadPaciente,

            medico: cita.nombreMedico,

            departamento: cita.numeroDepartamento

        });

    });

    return grupos;

}

function soloFecha(fecha) {

    return new Date(fecha.getFullYear(), fecha.getMonth(), fecha.getDate());

}

function tituloDia(textoFecha, hoy) {

    const partes = textoFecha.split("-").map(Number);

    const fecha = new Date(partes[0], partes[1] - 1, partes[2]);

    const diferencia = Math.round((fecha - hoy) / 86400000);

    const largo = DIAS_SEMANA[fecha.getDay()] + " " + fecha.getDate() + " " + MESES[fecha.getMonth()];

    if (diferencia === 0) return "Hoy · " + largo;

    if (diferencia === 1) return "Mañana · " + largo;

    return largo.charAt(0).toUpperCase() + largo.slice(1) + " " + fecha.getFullYear();

}


/*
 * ----------------------------------------------------------
 * ACTIVIDAD RECIENTE (BITACORA)
 * ----------------------------------------------------------
 */

function prepararActividad(movimientos) {

    return movimientos.map((m) => ({

        accion: m.accion,

        texto: (m.accion === "alta" ? "Se registró la cita #" : "Se eliminó la cita #") + m.numCita,

        detalle: m.nombrePaciente + " con " + m.nombreMedico + " · " + formatoFecha(m.fechaCita) + " " + m.horaCita,

        hace: haceCuanto(Number(m.segundosTranscurridos))

    }));

}

function formatoFecha(texto) {

    const p = texto.split("-");

    return p[2] + "/" + p[1] + "/" + p[0];

}

function haceCuanto(segundos) {

    if (!isFinite(segundos) || segundos < 60) return "hace un momento";

    const minutos = Math.floor(segundos / 60);

    if (minutos < 60) return "hace " + minutos + (minutos === 1 ? " minuto" : " minutos");

    const horas = Math.floor(minutos / 60);

    if (horas < 24) return "hace " + horas + (horas === 1 ? " hora" : " horas");

    const dias = Math.floor(horas / 24);

    return "hace " + dias + (dias === 1 ? " día" : " días");

}
