/*
===============================================================================
            MÓDULO: EXPRESIONES REGULARES (REGEX)
===============================================================================
*/

// --- 1. SINTAXIS Y DEFINICIÓN ---
/* 
   Uso: Definir patrones de búsqueda.
   Sintaxis: /patrón/banderas o usando el constructor RegExp.
   Banderas comunes: 
   'g' (global: busca todas las coincidencias, no solo la primera)
   'i' (case-insensitive: ignora mayúsculas/minúsculas)
*/

const textoBase = "Hola abc JavaScript, 123";
const regexSimple = /abc/; // Busca la cadena exacta "abc"
const regexConstructor = new RegExp("abc");

// --- 2. MÉTODOS PRINCIPALES ---

// .test() -> Devuelve true/false. Ideal para validaciones (if).
const tieneNumeros = /\d/g; // \d representa cualquier dígito (0-9)
console.log("¿Tiene números?:", tieneNumeros.test(textoBase));

// .replace() -> Reemplaza coincidencias con un nuevo texto.
const textoConMasNumeros = "Tengo 2 gatos y 3 perros";
// Reemplazamos todos los dígitos por la palabra [CANTIDAD]
const textoLimpio = textoConMasNumeros.replace(/\d/g, "[CANTIDAD]");
console.log(textoLimpio); // "Tengo [CANTIDAD] gatos y [CANTIDAD] perros"

// .exec() -> Devuelve un objeto con detalles (posición, grupo, etc.) o null.
// Útil para procesar coincidencias una por una en un bucle.
const regexDigitos = /\d/g;
let coincidencia;
while ((coincidencia = regexDigitos.exec(textoConMasNumeros)) !== null) {
    console.log(`Encontrado ${coincidencia[0]} en la posición ${coincidencia.index}`);
}

// --- 3. PATRONES COMUNES (Mecánica) ---

/*
  [a-z]   -> Cualquier letra minúscula
  [0-9]   -> Cualquier número
  ^       -> Inicio de la cadena
  $       -> Fin de la cadena
  +       -> Uno o más del anterior
  {n}     -> Exactamente n repeticiones
*/

// Ejemplo: Validar un formato de código simple (Ej: 2 letras y 3 números)
const regexCodigo = /^[A-Z]{2}\d{3}$/;
console.log("¿Código AB123 válido?:", regexCodigo.test("AB123")); // true
console.log("¿Código A12 válida?:", regexCodigo.test("A12"));     // false