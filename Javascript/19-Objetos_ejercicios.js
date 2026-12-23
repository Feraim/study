//1
let objetoSimple={
    altura:'170cm',
    ancho:'100cm',
    peso:'40 kilos'
}
//2
console.log(objetoSimple)
//3
objetoSimple.color='rojo'
console.log(objetoSimple)
//4
delete objetoSimple.color
console.log(objetoSimple)
//5
objetoSimple.mostrarInformacion=function(){
    console.log(`Las medidas son ${this.altura} y ${this.ancho}`)
}
objetoSimple.mostrarInformacion()
//7
let objetoSimpleDos={
altura:'170cm',
ancho:'100cm',
peso:'40 kilos',
colores:{
colorUno:'rojo',
colorDos:'Azul'
}
}
//8
console.log(objetoSimpleDos)
//9
if(Object.keys(objetoSimple)==Object.keys(objetoSimpleDos)&&Object.values(objetoSimple)==Object.values(objetoSimpleDos)){
console.log('Los valores son iguales')
}else{
    console.log('Los valores no son iguales')
}
