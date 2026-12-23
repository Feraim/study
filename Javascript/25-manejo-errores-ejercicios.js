/*
Clase 41 - Ejercicios: Manejo de errores
Vídeo: https://youtu.be/1glVfFxj8a4?t=20392
*/

// 1. Captura una excepción utilizando try-catch
let numero
try{
    console.log(numero.hora)
}catch{
    console.log('El dato no existe')
}
// 2. Captura una excepción utilizando try-catch y finally
try{
    console.log(numero.date)

}catch{
    console.log("El tipo de dato no existe")
}finally{
    console.log("Pon un codigo valido")
}
// 3. Lanza una excepción genérica
try{
    console.log(numero.jota)
}catch(error){
    console.log("Se ha producido un error"+error.message)
}
// 4. Crea una excepción personalizada
let numero2=-3
 function validarNumero(numero){
    if(numero<=0){
        throw new Error("El numero no es válido")
    }
    return numero2
 }
try{
    validarNumero(numero2)
}catch(error){
    console.log(error.message)
}
// 5. Lanza una excepción personalizada
numero2=0
 function validarNumero(numero){
    if(numero<=0){
        throw new Error("El numero no es válido")
    }
    return numero2
 }
try{
    validarNumero(numero2)
}catch(error){
    console.log(error.message)
}
// 6. Lanza varias excepciones según una lógica definida
function validarNumeros(numeros){
    if( typeof numeros!='numero'){
        
    }
}
// 7. Captura varias excepciones en un mismo try-catch

// 8. Crea un bucle que intente transformar a float cada valor y capture y muestre los errores

// 9. Crea una función que verifique si un objeto tiene una propiedad específica y lance una excepción personalizada

// 10. Crea una función que realice reintentos en caso de error hasta un máximo de 10