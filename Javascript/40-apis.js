/*
Clases 46 a 59 - Consumo de APIs
Comunicación entre el Frontend y el Backend mediante HTTP.
*/

// --- CONCEPTOS DE API REST ---
// REST utiliza la infraestructura de la web (HTTP) para interactuar con datos.

/*
 MÉTODOS HTTP (Verbos): Define la INTENCIÓN de la petición.
 - GET: Leer datos.
 - POST: Crear datos.
 - PUT: Actualizar (reemplazar) datos.
 - PATCH: Actualizar (modificar una parte) datos.
 - DELETE: Borrar datos.
*/

/*
 CÓDIGOS DE RESPUESTA: El servidor nos dice qué pasó.
 - 2xx (200, 201): Todo salió bien.
 - 4xx (400, 404): Error nuestro (cliente), como pedir algo que no existe.
 - 5xx (500): Error del servidor (algo se rompió allá).
*/

// --- CONSUMIR UNA API (GET) ---

// fetch(): Función nativa para hacer peticiones HTTP. Devuelve una Promesa.
fetch("https://jsonplaceholder.typicode.com/posts")
    // .then() captura la respuesta inicial (metadatos y cabeceras).
    .then(response => response.json()) // .json() extrae el cuerpo y lo convierte de texto a objeto JS.
    // .then() captura los datos ya convertidos.
    .then(data => console.log(data))   
    // .catch() solo se dispara si hay un error de red (ej: sin internet).
    .catch(error => console.log("Error de red", error))

// --- USO DE ASYNC/AWAIT (Recomendado) ---

// 'async' permite usar 'await' dentro de la función.
async function getPosts() {
    try {
        // 'await' pausa la ejecución hasta que la promesa se resuelva.
        const response = await fetch("https://jsonplaceholder.typicode.com/posts")
        const data = await response.json() // Esperamos a que el texto se convierta en objeto.
        console.log(data)
    } catch (error) {
        // Captura cualquier error ocurrido en el bloque try.
        console.log("Error en la petición", error)
    }
}

// --- SOLICITUD POST (Crear datos) ---

async function createPost() {
    try {
        // Datos que queremos enviar al servidor.
        const newPost = { userId: 1, title: "Nuevo Post", body: "Contenido" }

        const response = await fetch("https://jsonplaceholder.typicode.com/posts", {
            method: "POST", // Cambiamos el método (por defecto es GET).
            headers: {
                // Indicamos al servidor que el cuerpo del mensaje es un JSON.
                "Content-Type": "application/json" 
            },
            // Convertimos el objeto de JavaScript a una cadena de texto JSON.
            body: JSON.stringify(newPost) 
        })
        const data = await response.json() // El servidor suele devolver el objeto creado.
        console.log("Creado:", data)
    } catch (error) { console.log(error) }
}

// --- MANEJO DE ERRORES AVANZADO ---

fetch("https://jsonplaceholder.typicode.com/mouredev")
    .then(response => {
        // .ok es un booleano: true si el status está entre 200 y 299.
        if (!response.ok) {
            // Si el status es 404 o 500, lanzamos un error manualmente.
            throw Error(`Error HTTP: ${response.status}`) 
        }
        return response.json()
    })
    .catch(error => console.log(error)) // Aquí caerá el error manual del throw.

// --- AUTENTICACIÓN ---

/*
 1. API Key: Se envía como parámetro en la URL (?key=valor).
 2. Bearer Token: Se envía en los headers por seguridad para que no quede en el historial de URLs.
    headers: { "Authorization": "Bearer MI_TOKEN_JWT" }
*/

// --- EJEMPLO REAL (PokeAPI) ---

async function getPokemon(pokemon) {
    const url = `https://pokeapi.co/api/v2/pokemon/${pokemon}`
    try {
        const response = await fetch(url)
        const data = await response.json()
        // Navegamos por la estructura del JSON (data -> abilities -> array).
        data.abilities.forEach(ability => {
            console.log(`Habilidad: ${ability.ability.name}`)
        })
    } catch (error) { console.log(error) }
}