// public/registro.js
const API_URL_REGISTRO = '/api/registro.php';
const API_URL_LOGIN = '/api/login.php';

async function registrar() {
    const usuario = document.getElementById('regUsuario').value;
    const contrasena = document.getElementById('regPassword').value;
    const mensajeDiv = document.getElementById('mensajeRegistro');

    if (!usuario || !contrasena) {
        mensajeDiv.innerText = 'Por favor, completa ambos campos.';
        mensajeDiv.style.color = 'orange';
        return;
    }

    const datos = { usuario: usuario, contrasena: contrasena };

    try {
        const respuesta = await fetch(API_URL_REGISTRO, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datos)
        });

        const resultado = await respuesta.json();

        if (respuesta.ok) {
            mensajeDiv.innerText = `✅ Éxito: ${resultado.message}`;
            mensajeDiv.style.color = 'green';
            // Limpiar el formulario de registro si se desea
            document.getElementById('regUsuario').value = '';
            document.getElementById('regPassword').value = '';
        } else {
            mensajeDiv.innerText = `❌ Error (${respuesta.status}): ${resultado.message}`;
            mensajeDiv.style.color = 'red';
        }
    } catch (error) {
        console.error('Error al conectar con la API:', error);
        mensajeDiv.innerText = 'Error de red o servidor no disponible.';
        mensajeDiv.style.color = 'red';
    }
}

async function iniciarSesion() {
    const usuario = document.getElementById('loginUsuario').value;
    const contrasena = document.getElementById('loginPassword').value;
    const mensajeDiv = document.getElementById('mensajeLogin');

    if (!usuario || !contrasena) {
        mensajeDiv.innerText = 'Por favor, completa ambos campos.';
        mensajeDiv.style.color = 'orange';
        return;
    }

    const datos = { usuario: usuario, contrasena: contrasena };

    try {
        const respuesta = await fetch(API_URL_LOGIN, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datos)
        });

        const resultado = await respuesta.json();

        if (respuesta.ok) {
            mensajeDiv.innerText = `✅ ${resultado.message} (ID de usuario: ${resultado.user_id})`;
            mensajeDiv.style.color = 'green';
            // Limpiar el formulario de login si se desea
            document.getElementById('loginUsuario').value = '';
            document.getElementById('loginPassword').value = '';
        } else {
            mensajeDiv.innerText = `❌ ${resultado.message}`;
            mensajeDiv.style.color = 'red';
        }
    } catch (error) {
        console.error('Error al conectar con la API:', error);
        mensajeDiv.innerText = 'Error de red o servidor no disponible.';
        mensajeDiv.style.color = 'red';
    }
}