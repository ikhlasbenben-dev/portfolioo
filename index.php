<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8"/>

    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <title>Ikhlas Benjoudare — Portfolio</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>

    <style>

        :root {

            --bg-main: #fdfaf8;

            --bg-card: #ffffff;

            --accent-pink: #fce4ec;

            --soft-pink: #f8bbd0;

            --deep-brown: #5d4037;

            --text-main: #4e342e;

            --text-muted: #8d6e63;

            --border-color: #f3e5f5;

        }

        *{

            margin:0;

            padding:0;

            box-sizing:border-box;

        }

        html{

            scroll-behavior:smooth;

        }

        body{

            font-family:'Poppins',sans-serif;

            background-color:var(--bg-main);

            color:var(--text-main);

            line-height:1.6;

        }

        nav{

            position:fixed;

            top:0;

            width:100%;

            height:70px;

            display:flex;

            align-items:center;

            justify-content:space-between;

            padding:0 8vw;

            background:rgba(253,250,248,0.8);

            backdrop-filter:blur(10px);

            z-index:1000;

            border-bottom:1px solid var(--accent-pink);

        }

        .logo{

            font-family:'Playfair Display',serif;

            font-size:22px;

            color:var(--deep-brown);

            text-decoration:none;

            font-weight:700;

        }

        .nav-links{

            display:flex;

            list-style:none;

            gap:30px;

        }

        .nav-links a{

            text-decoration:none;

            color:var(--text-main);

            font-size:14px;

            font-weight:500;

            transition:0.3s;

        }

        .nav-links a:hover{

            color:var(--soft-pink);

        }

        #home{

            min-height:100vh;

            display:flex;

            align-items:center;

            justify-content:center;

            padding:100px 8vw;

        }

        .hero-container{

            display:flex;

            align-items:center;

            gap:60px;

            max-width:1100px;

            width:100%;

        }

        .hero-image-placeholder{

            width:350px;

            height:450px;

            background:var(--accent-pink);

            border-radius:100px 20px 100px 20px;

            border:8px solid white;

            box-shadow:0 20px 40px rgba(93,64,55,0.1);

            overflow:hidden;

            flex-shrink:0;

        }

        .hero-image-placeholder img{

            width:100%;

            height:100%;

            object-fit:cover;

        }

        .hero-content h1{

            font-family:'Playfair Display',serif;

            font-size:3.5rem;

            color:var(--deep-brown);

            margin-bottom:15px;

            line-height:1.1;

        }

        .hero-content p{

            font-size:1.1rem;

            color:var(--text-muted);

            margin-bottom:30px;

            max-width:500px;

        }

        .btn-contact{

            padding:12px 35px;

            background-color:var(--deep-brown);

            color:white;

            text-decoration:none;

            border-radius:50px;

            font-weight:500;

            transition:0.3s;

            display:inline-block;

        }

        .btn-contact:hover{

            background-color:var(--text-muted);

            transform:translateY(-3px);

        }

        #projects{

            padding:100px 8vw;

            background:white;

        }

        .section-title{

            text-align:center;

            font-family:'Playfair Display',serif;

            font-size:2.5rem;

            color:var(--deep-brown);

            margin-bottom:60px;

        }

        .projects-grid{

            display:grid;

            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));

            gap:30px;

        }

        .project-card{

            background:var(--bg-main);

            border-radius:20px;

            padding:30px;

            text-align:center;

            transition:0.3s;

            border:1px solid var(--accent-pink);

        }

        .project-card:hover{

            transform:translateY(-10px);

            box-shadow:0 15px 30px rgba(248,187,208,0.3);

        }

        .project-card h3{

            margin-bottom:15px;

            color:var(--deep-brown);

        }

        .project-card p{

            font-size:0.9rem;

            color:var(--text-muted);

            margin-bottom:20px;

        }

        .project-links{

            display:flex;

            flex-wrap:wrap;

            justify-content:center;

            gap:10px;

        }

        .project-links a{

            font-size:13px;

            text-decoration:none;

            color:var(--deep-brown);

            font-weight:600;

            padding:5px 15px;

            border:1px solid var(--deep-brown);

            border-radius:20px;

            transition:0.3s;

        }

        .project-links a:hover{

            background:var(--deep-brown);

            color:white;

        }

        #about{

            padding:100px 8vw;

            text-align:center;

        }

        .about-text{

            max-width:800px;

            margin:0 auto;

            color:var(--text-muted);

        }

        footer{

            padding:40px;

            text-align:center;

            background:var(--bg-main);

            border-top:1px solid var(--accent-pink);

            color:var(--text-muted);

            font-size:14px;

        }

        .reveal{

            opacity:0;

            transform:translateY(30px);

            transition:all 0.8s ease-out;

        }

        .reveal.active{

            opacity:1;

            transform:translateY(0);

        }

        @media(max-width:768px){

            .hero-container{

                flex-direction:column;

                text-align:center;

            }

            .hero-image-placeholder{

                width:250px;

                height:320px;

            }

            .hero-content h1{

                font-size:2.5rem;

            }

        }

    </style>

</head>

<body>

<nav>

    <a href="#" class="logo">Ikhlas Benjoudare</a>

    <ul class="nav-links">

        <li><a href="#home">Accueil</a></li>

        <li><a href="#projects">Projets</a></li>

        <li><a href="#about">À propos</a></li>

    </ul>

</nav>

<section id="home">

    <div class="hero-container">

        <div class="hero-image-placeholder">

            <img src="../public/me.jpeg">

        </div>

        <div class="hero-content">

            <h1>Ikhlas Benjoudare</h1>

            <p>

                Développeuse web passionnée par le design épuré

                et les expériences utilisateur élégantes.

            </p>

            <a href="#about" class="btn-contact">

                Me contacter

            </a>

        </div>

    </div>

</section>

<section id="projects">

    <h2 class="section-title reveal">

        Mes Ateliers

    </h2>

    <div class="projects-grid">

<?php

$ateliers = [

[
    "title"=>"Atelier 1",
    "desc"=>"",
    "links"=>[
        ["code"=>"exercice1.php","pdf"=>"Rapport ex1.pdf"],
        ["code"=>"exercice2.php","pdf"=>"Rapport ex2.pdf"],
        ["code"=>"td1.php","pdf"=>"Rapport td1.pdf"],
        ["code"=>"td2.php","pdf"=>"Rapport td2.pdf"],
        ["code"=>"td3.php","pdf"=>"Rapport td3.pdf"],
        ["code"=>"td4.php","pdf"=>"Rapport td4.pdf"],
        ["code"=>"td5.php","pdf"=>"Rapport td5.pdf"],
        ["code"=>"td6.php","pdf"=>"Rapport td6.pdf"],
        ["code"=>"td7.php","pdf"=>"Rapport td7.pdf"],
        ["code"=>"td8.php","pdf"=>"Rapport td8.pdf"],
        ["code"=>"td9.php","pdf"=>"Rapport td9.pdf"],
        ["code"=>"td10.php","pdf"=>"Rapport td10.pdf"],
        ["code"=>"td11.php","pdf"=>"Rapport td11.pdf"],
        ["code"=>"td12.php","pdf"=>"Rapport td12.pdf"],
        ["code"=>"td13.php","pdf"=>"Rapport td13.pdf"]
    ]
],

[
    "title"=>"Atelier 2",
    "desc"=>"",
    "links"=>[
        ["code"=>"exercice3.php","pdf"=>"Rapport ex3.pdf"],
        ["code"=>"exercice4.php","pdf"=>"Rapport ex4.pdf"]
    ]
],

[
    "title"=>"Atelier 3",
    "desc"=>"",
    "links"=>[
        ["code"=>"exercice5.php","pdf"=>"Rapport ex5.pdf"],
        ["code"=>"exercice6.php","pdf"=>"Rapport ex6.pdf"]
    ]
],

[
    "title"=>"Atelier 4",
    "desc"=>"",
    "code"=>"https://github.com/ikhlasbenben-dev/ateliiier44.git",
    "pdf"=>"Rapport ex5.pdf"
],

[
    "title"=>"Atelier 5",
    "desc"=>"",
    "code"=>"https://github.com/ikhlasbenben-dev/atelier55.git",
    "pdf"=>"Rapport ex6.pdf"
],

[
    "title"=>"Atelier 6",
    "desc"=>"",
    "code"=>"exercice7.php",
    "pdf"=>"Rapport ex7.pdf"
],

[
    "title"=>"Atelier 7",
    "desc"=>"",
    "code"=>"https://github.com/ikhlasbenben-dev/ttt.git",
    "pdf"=>"Rapport ex8.pdf"
],

[
    "title"=>"Atelier 8",
    "desc"=>"",
    "code"=>"https://github.com/ikhlasbenben-dev/mmmm.git",
    "pdf"=>"Rapport ex9.pdf"
],

[
    "title"=>"Atelier 9",
    "desc"=>"",
    "code"=>"https://github.com/ikhlasbenben-dev/ooo.git",
    "pdf"=>"Rapport ex10.pdf"
],

[
    "title"=>"Atelier 10",
    "desc"=>"",
    "code"=>"https://github.com/ikhlasbenben-dev/ooo.git",
    "pdf"=>"Rapport ex11.pdf"
],

[
    "title"=>"Mon projet",
    "desc"=>"Développement d'une boutique de luxe (Coolbags).",
    "code"=>"https://github.com/ikhlasbenben-dev/store.git",
    "pdf"=>"monprojet.pdf"
],

[
    "title"=>"Atelier 11",
    "desc"=>"",
    "code"=>"https://github.com/ikhlasbenben-dev/ooo.git",
    "pdf"=>"atelier11.pdf"
],

[
    "title"=>"Atelier 12",
    "desc"=>"",
    "code"=>"https://github.com/ikhlasbenben-dev/ooo.git",
    "pdf"=>"atelier12.pdf"
],

[
    "title"=>"Atelier 13",
    "desc"=>"",
    "code"=>"https://github.com/ikhlasbenben-dev/ooo.git",
    "pdf"=>"atelier13.pdf"
],

[
    "title"=>"Atelier 14",
    "desc"=>"",
    "code"=>"https://github.com/ikhlasbenben-dev/ooo.git",
    "pdf"=>"atelier14.pdf"
]

];

foreach($ateliers as $at){

?>

        <div class="project-card reveal">

            <h3><?php echo $at['title']; ?></h3>

            <p><?php echo $at['desc']; ?></p>

            <div class="project-links">

<?php

if(isset($at['links'])){

    foreach($at['links'] as $index => $link){

?>

        <a href="<?php echo $link['code']; ?>" target="_blank">

            Source Code <?php echo $index + 1; ?>

        </a>

        <a href="<?php echo $link['pdf']; ?>" target="_blank">

            PDF <?php echo $index + 1; ?>

        </a>

<?php

    }

}else{

?>

        <a href="<?php echo $at['code']; ?>" target="_blank">

            Source Code

        </a>

        <a href="<?php echo $at['pdf']; ?>" target="_blank">

            PDF

        </a>

<?php

}

?>

            </div>

        </div>

<?php

}

?>

    </div>

</section>

<section id="about" class="reveal">

    <h2 class="section-title">

        À propos

    </h2>

    <div class="about-text">

        <p>

            Étudiante passionnée par le monde digital,

            je m'efforce de créer des solutions web qui

            allient performance technique et esthétique raffinée.

            Spécialisée en PHP et technologies Front-end.

        </p>

    </div>

</section>

<footer>

    <p>

        &copy; <?php echo date("Y"); ?>

        Ikhlas Benjoudare — Créé avec passion

    </p>

</footer>

<script>

function reveal(){

    var reveals = document.querySelectorAll(".reveal");

    for(var i = 0; i < reveals.length; i++){

        var windowHeight = window.innerHeight;

        var elementTop = reveals[i].getBoundingClientRect().top;

        var elementVisible = 150;

        if(elementTop < windowHeight - elementVisible){

            reveals[i].classList.add("active");

        }

    }

}

window.addEventListener("scroll", reveal);

reveal();

</script>

</body>

</html>