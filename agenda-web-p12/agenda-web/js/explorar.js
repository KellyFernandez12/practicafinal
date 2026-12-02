const lista = document.getElementById('lista');
const estado = document.getElementById('estado');
const campoQ = document.getElementById('q');
const campoCat = document.getElementById('categoria');
const formulario = document.getElementById('filtros');

function formatearFecha(fecha) {
    const partes = fecha.split('-');
    if (partes.length !== 3) return fecha;
    return `${partes[2]}/${partes[1]}/${partes[0]}`;
}

function crearTarjeta(evento) {
    const tarjeta = document.createElement('article');
    tarjeta.className = 'card';

    const categoria = document.createElement('p');
    categoria.textContent = evento.categoria || 'Sin categoría';
    categoria.className = 'card__badge';

    const titulo = document.createElement('h2');
    titulo.textContent = evento.titulo || '';

    const cuando = document.createElement('p');
    cuando.textContent = formatearFecha(evento.fecha)
        + (evento.hora ? ` · ${evento.hora}` : '');

    tarjeta.append(categoria, titulo, cuando);

    if (evento.descripcion) {
        const descripcion = document.createElement('p');
        descripcion.textContent = evento.descripcion;
        tarjeta.append(descripcion);
    }

    return tarjeta;
}

function pintar(datos) {
    lista.replaceChildren();

    const buscando = datos.filtros.q !== '' || datos.filtros.categoria !== 0;

    if (datos.total === 0) {
        estado.textContent = buscando
            ? 'Sin resultados para tu búsqueda.'
            : 'Aún no tienes eventos registrados.';
        return;
    }

    const plural = datos.total === 1 ? '' : 's';
    estado.textContent = `${datos.total} evento${plural} `
        + (buscando ? `encontrado${plural}` : `registrado${plural}`);

    datos.eventos.forEach(evento => {
        lista.append(crearTarjeta(evento));
    });
}

async function cargarEventos() {
    const parametros = new URLSearchParams({
        q: campoQ.value.trim(),
        categoria: campoCat.value
    });

    estado.textContent = 'Cargando eventos…';

    try {
        const respuesta = await fetch(`api.php?${parametros.toString()}`);

        if (respuesta.status === 401) {
            lista.replaceChildren();
            estado.textContent = '';

            const mensaje = document.createElement('span');
            mensaje.textContent = 'Tu sesión terminó. ';

            const enlace = document.createElement('a');
            enlace.href = 'login.php';
            enlace.textContent = 'Inicia sesión de nuevo.';

            mensaje.append(enlace);
            estado.append(mensaje);
            return;
        }

        if (!respuesta.ok) {
            throw new Error(`La API respondió ${respuesta.status}`);
        }

        const datos = await respuesta.json();
        pintar(datos);
    } catch (error) {
        console.error(error);
        lista.replaceChildren();
        estado.textContent =
            'No se pudieron cargar los eventos. Intenta de nuevo más tarde.';
    }
}

let espera;
campoQ.addEventListener('input', () => {
    clearTimeout(espera);
    espera = setTimeout(cargarEventos, 300);
});

campoCat.addEventListener('change', cargarEventos);

formulario.addEventListener('submit', evento => {
    evento.preventDefault();
});

cargarEventos();
