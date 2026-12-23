/*
Clases 61 a 68 - DOM (Document Object Model)
Interacción entre JavaScript y el HTML/CSS de la página.
*/

// 'document' es el objeto raíz que contiene todo el árbol del HTML
console.log(document)

// --- 1. SELECCIÓN DE ELEMENTOS ---
// Uso: Para "atrapar" elementos del HTML y poder trabajar con ellos.

// Métodos tradicionales:
const myElementById = document.getElementById("id") // Rápido y directo por ID único
const myElementsByClass = document.getElementsByClassName("class") // Devuelve una lista (HTMLCollection)
const myElementsByTag = document.getElementsByTagName("tag") // Por tipo de etiqueta (p, div, h1)

// Métodos modernos (Sintaxis de selector CSS):
// Uso: Son los más versátiles y utilizados hoy en día.
document.querySelector(".paragraph") // Selecciona el PRIMERO que coincida
document.querySelectorAll(".paragraph") // Selecciona TODOS (devuelve una NodeList)

// --- 2. MANIPULACIÓN DE CONTENIDO ---
// Uso: Cambiar textos o estructuras sin recargar la página.

const title = document.getElementById("title")
title.textContent = "Hola JavaScript" // Solo cambia el texto (Seguro contra ataques XSS)

const container = document.querySelector(".container")
container.innerHTML = "<p>Esto es un nuevo párrafo</p>" // Renderiza HTML real dentro del elemento

// --- 3. MODIFICACIÓN DE ATRIBUTOS ---
// Uso: Cambiar enlaces, imágenes (src), estados de botones (disabled), etc.

const link = document.querySelector("a")
const url = link.getAttribute("href") // Leer a dónde apunta
link.setAttribute("href", "https://example.com") // Cambiar el destino del enlace
link.removeAttribute("target") // Eliminar el atributo (ej: que no abra en pestaña nueva)

// --- 4. INTERACCIÓN CON CLASES Y ESTILOS CSS ---
// Uso: Cambiar la apariencia visual en respuesta a acciones del usuario.

const box = document.querySelector(".box")
box.classList.add("selected")    // Añade clase CSS
box.classList.remove("selected") // Quita clase CSS
box.classList.toggle("selected") // Si la tiene la quita, si no, la pone (ideal para menús)

// Estilos directos (Inline styles):
const button = document.querySelector("button")
button.style.backgroundColor = "blue" // Aplica estilo directo al HTML

// --- 5. CREACIÓN Y ELIMINACIÓN DE ELEMENTOS ---
// Uso: Generar contenido dinámico (como mensajes nuevos en un chat o filas en una tabla).

const newParagraph = document.createElement("p") // Crea el objeto en memoria
newParagraph.textContent = "Este es un nuevo párrafo creado desde JS"
container.appendChild(newParagraph) // Lo inserta físicamente como último hijo

// Inserciones precisas:
// .prepend() (al principio), .before() (justo antes), .after() (justo después)

newParagraph.remove() // El elemento desaparece del documento

// --- 6. EVENTOS (Interacción) ---
// Uso: Detectar qué hace el usuario y reaccionar.

function showMsg() { alert("Clic!") }

const sendButton = document.querySelector("#send")
// addEventListener es la forma recomendada: permite múltiples funciones al mismo evento
sendButton.addEventListener("click", showMsg)

// Eventos de ratón comunes:
sendButton.addEventListener("mouseenter", () => {
    sendButton.style.backgroundColor = "green" // Hover manual
})

// Eventos de formulario:
const form = document.querySelector("form")
form.addEventListener("submit", (event) => {
    // IMPORTANTE: event.preventDefault() suele usarse aquí para evitar 
    // que la página se recargue al enviar.
})

// Evento de carga:
// Uso: Asegurarse de que el HTML existe antes de intentar seleccionarlo con JS.
document.addEventListener("DOMContentLoaded", () => {
    console.log("El DOM está listo para ser manipulado")
})