<?php

$tips = [

    "♻️ Reduce el uso de plásticos de un solo uso",
    "🌱 Separa correctamente tus residuos",
    "🧼 Lava los envases antes de reciclar",
    "🚯 No mezcles orgánico con reciclables",
    "🔄 Reutiliza antes de desechar"

];

$tipAleatorio = $tips[array_rand($tips)];

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>🌌 Ecotree</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<style>

/* ===== RESET ===== */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    font-family:'Poppins',sans-serif;

    background:
    linear-gradient(
    135deg,
    #090979,
    #5f0a87,
    #a4508b,
    #00dbde
    );

    background-size:400% 400%;

    animation:fondoGalaxy 15s ease infinite;

    color:white;

    overflow:hidden;

    min-height:100vh;
}

/* ===== FONDO GALAXIA ===== */

@keyframes fondoGalaxy{

    0%{
        background-position:0% 50%;
    }

    50%{
        background-position:100% 50%;
    }

    100%{
        background-position:0% 50%;
    }

}

body::before{

    content:"";

    position:absolute;

    width:300%;
    height:300%;

    background:
    radial-gradient(white 1px,transparent 1px);

    background-size:50px 50px;

    opacity:0.15;

    animation:estrellas 50s linear infinite;

    z-index:-1;
}

@keyframes estrellas{

    from{
        transform:translate(0,0);
    }

    to{
        transform:translate(-500px,-500px);
    }

}

/* ===== HEADER ===== */

header{

    text-align:center;

    padding:20px;
}

header h1{

    font-size:3.5rem;

    background:
    linear-gradient(
    90deg,
    #00fff7,
    #ff00f7,
    #00ff95,
    #00fff7
    );

    background-size:300%;

    -webkit-background-clip:text;

    -webkit-text-fill-color:transparent;

    animation:titulo 6s linear infinite;
}

@keyframes titulo{

    from{
        background-position:0%;
    }

    to{
        background-position:300%;
    }

}

header p{

    opacity:0.9;

    margin-top:10px;

    font-size:1.1rem;
}

/* ===== TIP ===== */

#tip{

    width:90%;
    max-width:700px;

    margin:auto;

    padding:15px;

    border-radius:20px;

    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.2);

    backdrop-filter:blur(10px);

    text-align:center;

    box-shadow:0 0 20px rgba(255,255,255,0.15);
}

/* ===== HUD ===== */

#hud{

    display:flex;

    justify-content:center;

    gap:20px;

    flex-wrap:wrap;

    margin-top:25px;
}

.card{

    width:170px;

    padding:18px;

    border-radius:25px;

    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.15);

    backdrop-filter:blur(10px);

    text-align:center;

    box-shadow:0 0 20px rgba(0,0,0,0.3);
}

.card h2{

    font-size:2rem;

    color:#00fff7;
}

/* ===== XP ===== */

#xp-container{

    width:80%;

    height:18px;

    margin:20px auto;

    background:#ffffff22;

    border-radius:20px;

    overflow:hidden;
}

#xp{

    width:0%;

    height:100%;

    background:
    linear-gradient(
    90deg,
    #00fff7,
    #00ff95,
    #ff00f7
    );

    transition:0.4s;
}

#nivelTexto{

    text-align:center;

    margin-bottom:15px;

    color:#00fff7;

    font-weight:bold;
}

/* ===== ARBOL ===== */

#arbolContainer{

    width:100%;

    display:flex;

    justify-content:center;

    align-items:center;

    margin-bottom:10px;
}

#arbolEvolucion{

    width:190px;

    transition:0.5s;

    animation:flotar 3s ease-in-out infinite;

    filter:
    drop-shadow(0 0 25px rgba(0,255,150,0.5));
}

@keyframes flotar{

    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-10px);
    }

    100%{
        transform:translateY(0px);
    }

}

/* ===== AREA ===== */

#gameArea{

    position:relative;

    width:100%;

    height:320px;

    overflow:hidden;
}

/* ===== BASURA ===== */

#basura{

    width:130px;

    position:absolute;

    top:-150px;

    left:50%;

    transform:translateX(-50%);

    cursor:grab;

    z-index:10;

    filter:
    drop-shadow(0 0 25px #00ffbf88);
}

#basura:hover{

    transform:
    translateX(-50%)
    scale(1.1)
    rotate(10deg);
}

/* ===== ANIMACION ===== */

@keyframes caer{

    from{
        top:-150px;
    }

    to{
        top:220px;
    }

}

/* ===== BOTES ===== */

#zonaBotes{

    display:flex;

    justify-content:center;

    gap:25px;

    flex-wrap:wrap;

    padding-bottom:30px;
}

.bote{

    width:220px;

    height:250px;

    border-radius:30px;

    display:flex;

    flex-direction:column;

    justify-content:center;

    align-items:center;

    cursor:pointer;

    transition:0.3s;

    border:2px solid rgba(255,255,255,0.2);
}

.bote:hover{

    transform:
    translateY(-10px)
    scale(1.05);
}

.bote img{

    width:90px;

    margin-bottom:10px;
}

.bote h3{

    font-size:1.5rem;
}

.bote p{

    opacity:0.8;
}

/* ===== COLORES ===== */

.plastico{

    background:
    linear-gradient(145deg,#00b0ff,#01579b);
}

.papel{

    background:
    linear-gradient(145deg,#ffd54f,#f57f17);
}

.organico{

    background:
    linear-gradient(145deg,#00e676,#1b5e20);
}

/* ===== EFECTOS ===== */

.efectoTexto{

    position:absolute;

    left:50%;

    top:40%;

    transform:translate(-50%,-50%);

    font-size:4rem;

    font-weight:bold;

    z-index:999;

    animation:pop 1s forwards;

    pointer-events:none;
}

.bienTexto{

    color:#00ff95;

    text-shadow:
    0 0 20px #00ff95,
    0 0 40px #00ff95;
}

.malTexto{

    color:#ff1744;

    text-shadow:
    0 0 20px #ff1744,
    0 0 40px #ff1744;
}

@keyframes pop{

    0%{
        opacity:0;
        transform:translate(-50%,-50%) scale(0.3);
    }

    50%{
        opacity:1;
        transform:translate(-50%,-50%) scale(1.2);
    }

    100%{
        opacity:0;
        transform:translate(-50%,-120%) scale(1);
    }

}

/* ===== BOTON MUTE ===== */

#btnMute{

    position:fixed;

    top:20px;

    right:20px;

    width:60px;

    height:60px;

    border:none;

    border-radius:50%;

    cursor:pointer;

    font-size:1.4rem;

    z-index:999;

    color:white;

    background:
    linear-gradient(
    145deg,
    #00fff7,
    #ff00f7
    );
}

/* ===== FINAL ===== */

#pantallaFinal{

    position:fixed;

    inset:0;

    background:rgba(0,0,0,0.75);

    display:flex;

    justify-content:center;

    align-items:center;

    z-index:9999;

    backdrop-filter:blur(10px);
}

#finalBox{

    width:90%;
    max-width:500px;

    padding:35px;

    border-radius:30px;

    text-align:center;

    background:
    linear-gradient(
    145deg,
    rgba(255,255,255,0.12),
    rgba(255,255,255,0.05)
    );

    border:1px solid rgba(255,255,255,0.2);
}

#finalBox h1{

    font-size:2.5rem;

    margin-bottom:15px;

    color:#00fff7;
}

#finalBox h2{

    margin-bottom:15px;

    font-size:2rem;
}

#finalBox p{

    margin:10px 0;

    font-size:1.2rem;
}

#finalBox button{

    margin-top:25px;

    padding:15px 30px;

    border:none;

    border-radius:20px;

    cursor:pointer;

    color:white;

    font-weight:bold;

    background:
    linear-gradient(
    90deg,
    #00fff7,
    #ff00f7
    );
}

</style>

</head>

<body>

<button id="btnMute">🔊</button>

<header>

    <h1>🌌 EcoTree</h1>

    <p>
        ¡Recicla y haz crecer la naturaleza!
    </p>

</header>

<div id="tip">
    💡 <?php echo $tipAleatorio; ?>
</div>

<!-- HUD -->

<div id="hud">

    <div class="card">

        <p>PUNTOS</p>

        <h2 id="puntos">0</h2>

    </div>

    <div class="card">

        <p>TIEMPO</p>

        <h2 id="tiempo">45</h2>

    </div>

    <div class="card">

        <p>NIVEL</p>

        <h2 id="nivel">1</h2>

    </div>

    <div class="card">

        <p>VIDAS</p>

        <h2 id="vidas">❤️❤️❤️</h2>

    </div>

</div>

<div id="xp-container">

    <div id="xp"></div>

</div>

<div id="nivelTexto">

    🚀 ¡Sube de nivel reciclando!

</div>

<!-- ===== ARBOL ===== -->

<div id="arbolContainer">

    <img
    id="arbolEvolucion"
    src="arbol1.png">

</div>

<!-- ===== GAME ===== -->

<div id="gameArea">

    <img id="basura" draggable="true">

</div>

<!-- ===== BOTES ===== -->

<div id="zonaBotes">

    <div
    class="bote plastico"
    data-tipo="plastico">

        <img src="https://cdn-icons-png.flaticon.com/512/1046/1046857.png">

        <h3>Plástico</h3>

        <p>Botellas y envases</p>

    </div>

    <div
    class="bote papel"
    data-tipo="papel">

        <img src="https://cdn-icons-png.flaticon.com/512/2541/2541988.png">

        <h3>Papel</h3>

        <p>Cartón y hojas</p>

    </div>

    <div
    class="bote organico"
    data-tipo="organico">

        <img src="https://cdn-icons-png.flaticon.com/512/135/135620.png">

        <h3>Orgánico</h3>

        <p>Comida y frutas</p>

    </div>

</div>

<!-- ===== SONIDOS ===== -->

<audio id="bien"
src="https://www.soundjay.com/buttons/sounds/button-3.mp3">
</audio>

<audio id="mal"
src="https://www.soundjay.com/buttons/sounds/button-10.mp3">
</audio>

<!-- ===== MUSICA ===== -->

<audio
id="musicaFondo"
autoplay
loop>

<source
src="fondo.mp3"
type="audio/mpeg">

</audio>

<script>

/* ===== VARIABLES ===== */

let puntos = 0;
let tiempo = 45;
let nivel = 1;
let xp = 0;
let vidas = 3;
let velocidadCaida = 5;

const musica =
document.getElementById("musicaFondo");

musica.volume = 0.25;

let muteado = false;

const basura = [

    {
        tipo:"plastico",
        img:"https://cdn-icons-png.flaticon.com/512/159/159604.png"
    },

    {
        tipo:"plastico",
        img:"https://cdn-icons-png.flaticon.com/512/3081/3081559.png"
    },

    {
        tipo:"papel",
        img:"https://cdn-icons-png.flaticon.com/512/2541/2541988.png"
    },

    {
        tipo:"papel",
        img:"https://cdn-icons-png.flaticon.com/512/2921/2921222.png"
    },

    {
        tipo:"organico",
        img:"https://cdn-icons-png.flaticon.com/512/135/135620.png"
    },

    {
        tipo:"organico",
        img:"https://cdn-icons-png.flaticon.com/512/766/766653.png"
    }

];

let actual = {};

/* ===== MUTE ===== */

document.getElementById("btnMute")
.addEventListener("click",()=>{

    muteado = !muteado;

    musica.muted = muteado;

    document.getElementById("btnMute")
    .innerText =
    muteado ? "🔇" : "🔊";

});

/* ===== NUEVA BASURA ===== */

function nuevaBasura(){

    actual =
    basura[
        Math.floor(
            Math.random()*basura.length
        )
    ];

    let basuraImg =
    document.getElementById("basura");

    basuraImg.src = actual.img;

    basuraImg.style.animation = "none";

    basuraImg.offsetHeight;

    basuraImg.style.left =
    Math.random()*70 + 15 + "%";

    basuraImg.style.animation =
    `caer ${velocidadCaida}s linear forwards`;

    basuraImg.onanimationend = ()=>{

        perderVida();

        tiempo -= 2;

        actualizarHUD();

        nuevaBasura();
    };
}

nuevaBasura();

/* ===== DRAG ===== */

document.getElementById("basura")
.addEventListener("dragstart",e=>{

    e.dataTransfer.setData(
        "tipo",
        actual.tipo
    );

});

/* ===== DROP ===== */

document.querySelectorAll(".bote")
.forEach(bote=>{

    bote.addEventListener(
    "dragover",
    e=>e.preventDefault());

    bote.addEventListener("drop",e=>{

        e.preventDefault();

        let tipo =
        e.dataTransfer.getData("tipo");

        if(tipo === bote.dataset.tipo){

            puntos += 10;

            xp += 20;

            tiempo += 1;

            efectoPantalla(
                "¡PERFECTO!",
                "bien"
            );

            document
            .getElementById("bien")
            .play();

            if(xp >= 100){

                xp = 0;

                nivel++;

                velocidadCaida -= 0.5;

                if(velocidadCaida < 2){

                    velocidadCaida = 2;
                }

                document
                .getElementById("nivel")
                .innerText = nivel;

                efectoNivel();
            }

        }else{

            puntos -= 5;

            tiempo -= 2;

            perderVida();

            efectoPantalla(
                "¡ERROR!",
                "mal"
            );

            document
            .getElementById("mal")
            .play();
        }

        actualizarHUD();

        nuevaBasura();

    });

});

/* ===== HUD ===== */

function actualizarHUD(){

    if(tiempo < 0){

        tiempo = 0;
    }

    document
    .getElementById("puntos")
    .innerText = puntos;

    document
    .getElementById("tiempo")
    .innerText = tiempo;

    document
    .getElementById("xp")
    .style.width = xp + "%";

    actualizarArbol();
}

/* ===== ARBOL ===== */

function actualizarArbol(){

    const arbol =
    document.getElementById(
        "arbolEvolucion"
    );

    let nuevaImagen = "";

    if(puntos >= 210){

        nuevaImagen = "arbol4.png";

    }else if(puntos >= 140){

        nuevaImagen = "arbol3.png";

    }else if(puntos >= 90){

        nuevaImagen = "arbol2.png";

    }else{

        nuevaImagen = "arbol1.png";
    }

    if(!arbol.src.includes(nuevaImagen)){

        arbol.style.transform =
        "scale(1.2)";

        arbol.style.opacity = "0.5";

        setTimeout(()=>{

            arbol.src = nuevaImagen;

            arbol.style.transform =
            "scale(1)";

            arbol.style.opacity = "1";

        },200);
    }
}

/* ===== EFECTOS ===== */

function efectoPantalla(texto,tipo){

    const efecto =
    document.createElement("div");

    efecto.classList.add(
        "efectoTexto"
    );

    efecto.innerText = texto;

    if(tipo === "bien"){

        efecto.classList.add(
            "bienTexto"
        );

    }else{

        efecto.classList.add(
            "malTexto"
        );
    }

    document.body
    .appendChild(efecto);

    setTimeout(()=>{

        efecto.remove();

    },1000);
}

/* ===== VIDAS ===== */

function perderVida(){

    vidas--;

    actualizarVidas();

    if(vidas <= 0){

        mostrarPantallaFinal();
    }
}

function actualizarVidas(){

    let corazones = "";

    for(let i=0;i<vidas;i++){

        corazones += "❤️";
    }

    document
    .getElementById("vidas")
    .innerHTML = corazones;
}

/* ===== NIVEL ===== */

function efectoNivel(){

    document
    .getElementById("nivelTexto")
    .innerHTML =
    "🚀 ¡SUBISTE AL NIVEL "
    + nivel + "!";
}

/* ===== FINAL ===== */

function mostrarPantallaFinal(){

    clearInterval(cronometro);

    let rango = "";
    let cancion = "";
    let color = "";

    if(puntos >= 250){

        rango = "🏆 PRO PLAYER";

        cancion =
        "🎵 Calvin Harris - Summer";

        color = "#00ff95";

    }else if(puntos >= 200){

        rango = "🔥 GOOD PLAYER";

        cancion =
        "🎵 Calvin Harris - Feel So Close";

        color = "#00fff7";

    }else if(puntos >= 150){

        rango = "🌱 ECO HERO";

        cancion =
        "🎵 Calvin Harris - Outside";

        color = "#ffeb3b";

    }else{

        rango =
        "💀 INTÉNTALO DE NUEVO";

        cancion =
        "🎵 Calvin Harris - Blame";

        color = "#ff1744";
    }

    const final =
    document.createElement("div");

    final.id = "pantallaFinal";

    final.innerHTML = `

    <div id="finalBox">

        <h1>🌌 FIN DEL JUEGO</h1>

        <h2 style="color:${color}">
            ${rango}
        </h2>

        <p>
            ⭐ Puntos:
            <b>${puntos}</b>
        </p>

        <p>
            🚀 Nivel:
            <b>${nivel}</b>
        </p>

        <p>
            ${cancion}
        </p>

        <button onclick="location.reload()">

            🔄 JUGAR OTRA VEZ

        </button>

    </div>

    `;

    document.body.appendChild(final);
}

/* ===== TIEMPO ===== */

let cronometro = setInterval(()=>{

    tiempo--;

    actualizarHUD();

    if(tiempo <= 0){

        mostrarPantallaFinal();
    }

},1000);

/* ===== AUTOPLAY ===== */

document.body
.addEventListener("click",()=>{

    musica.play();

},{once:true});

</script>

</body>
</html>