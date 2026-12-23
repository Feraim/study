//1-
for(let i=1;i<=20;i++){
    console.log(i)
}

let sum=0
for(let i=0;i<=100;i++){
sum=sum+i
}
console.log(sum)

for(let i =0;i<=50;i++){
    if(i%2==0){
        console.log(i);
    }
}

let nombres=['Pablo','Raul','Lucia','Maria']
for(let i=0;i<nombres.length;i++){
    console.log(nombres[i])
}

let vocales='aeiou';
let frase="Que buen dia hace";
let contadorVocales=0
for(let i=0;i<frase.length;i++){
    for(let j=0;j<vocales.length;j++){
        if(frase[i]===vocales[j]){
        ++contadorVocales
        }
    }
}

console.log("Las vocales totales son "+contadorVocales)

let numeros=[2,6,9,6,3,1,34,]
let resultadoM=1
for(let i=0;i<numeros.length;i++){
   resultadoM=resultadoM*numeros[i]
}
console.log(resultadoM)

for(let i=0;i<=10;i++){
    console.log(`${i} x 5 =`+(i*5))
}

let fraseDos='hola mi gente'
for(let i=0;i<fraseDos.length;i++){
        console.log(fraseDos[i])
        
}