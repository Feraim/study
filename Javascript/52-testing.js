/*
===============================================================================
            MÓDULO: TESTING (CALIDAD DE SOFTWARE)
===============================================================================
*/

// --- 1. TIPOS DE TESTING ---

/*
   - PRUEBAS UNITARIAS (Unit Tests): Prueban la unidad más pequeña de código (una función) de forma aislada.
   - PRUEBAS DE INTEGRACIÓN: Comprueban cómo varios módulos o funciones trabajan juntos.
   - PRUEBAS END-TO-END (E2E): Simulan el comportamiento real del usuario (abrir navegador, hacer clic, login).
*/

// 

// --- 2. MECÁNICA DE UNA PRUEBA UNITARIA ---

function sum(a, b) {
    return a + b
}

// Para que otros archivos (o el framework de test) puedan usar la función:
// module.exports = sum (En entornos Node.js)
// export default sum (En entornos modernos/Frontend)

// Prueba manual básica (Assertion)
// Verificamos si el resultado esperado coincide con el real.
const testSum = () => {
    const result = sum(3, 5);
    const expected = 8;

    if (result === expected) {
        console.log("✅ Test Unitario Suma: PASÓ");
    } else {
        console.error(`❌ Test Unitario Suma: FALLÓ (Esperaba ${expected}, recibí ${result})`);
    }
}

testSum();

// --- 3. CONCEPTOS DE INTEGRACIÓN ---
/*
   Imagina una función 'comprarProducto()'. 
   Para funcionar necesita:
   1. Buscar el precio (Función A)
   2. Aplicar descuento (Función B)
   3. Procesar pago (Función C)
   
   El test de integración asegura que el flujo de A -> B -> C es correcto.
*/

// --- 4. CONCEPTOS DE E2E ---
/*
   Se usan herramientas como Jest, Cypress o Playwright.
   El código se ve así (pseudo-código):
   
   it("Debería permitir al usuario comprar", () => {
       browser.goto("/tienda");
       browser.click("#comprar");
       expect(browser.text("#mensaje")).toBe("Gracias por su compra");
   });
*/