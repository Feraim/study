/*
Clase 44 - Módulos: Módulos Externos (Node.js)
Vídeo: https://youtu.be/1glVfFxj8a4?t=21480
*/

// --- MÓDULOS EXTERNOS (Built-in Modules) ---

// 'require' es la forma de importar módulos en Node.js (CommonJS).
// "os" (Operating System) es un módulo nativo de Node que da información del sistema.
const os = require("os")

// --- USO DEL MÓDULO 'os' ---

// .platform(): Devuelve la plataforma del sistema operativo (ej: 'win32', 'linux', 'darwin').
console.log(os.platform())

// .arch(): Devuelve la arquitectura de la CPU del ordenador (ej: 'x64', 'arm64').
console.log(os.arch())

// .totalmem(): Devuelve la cantidad total de memoria RAM del sistema en bytes.
console.log(os.totalmem())

// .freemem(): Devuelve la cantidad de memoria RAM que está libre actualmente en bytes.
console.log(os.freemem())