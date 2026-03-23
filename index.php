<?php
const API_URL = "https://whenisthenextmcufilm.com/api";
// 1) inicializamos una sesion de CURL
$cH = curl_init(API_URL);
// 2) Indicamos que queremos recibir la peticion del CURL, pero no mostrarla en pantalla
curl_setopt($cH, CURLOPT_RETURNTRANSFER, true);
// 3) Ejecutamos la peticion  y guardamos el resultado
$result = curl_exec($cH);

$data = json_decode($result, true);

curl_close($cH);



?>

<head>
    <title>La proxima pelicula de Marvel</title>
    <meta charset="UTF-8" />
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css">
</head>



<main>
    <h2>La proxima pelicula de Marvel</h2>
    <section>
        <img src="<?= $data["poster_url"]; ?>" width="200px" alt="poster de <?php $data["title"]; ?>" style="border-radius: 15px;">
    </section>
    <hgroup>
        <h3><?= $data["title"]; ?> se estrena en <?= $data["days_until"]; ?> dias </h3>
        <p>Fecha de estreno: <?= $data["release_date"]; ?></p>
        <p>La proxima pelicual es <?= $data["following_production"]["title"]; ?></p>
    </hgroup>
</main>


<style>
    :root {
        color-scheme: light dark;
    }

    body {
        display: grid;
        place-content: center;
    }
</style>