<?php
$repo = 'https://github.com/josealbertoxyz/laboratorio-git';

$misiones = [
    [
        'id' => 'estado',
        'titulo' => 'Mira el estado del repositorio',
        'aprende' => 'Abre la terminal en la carpeta del proyecto (en VS Code: Terminal → Nueva terminal) y pregunta a Git cómo van las cosas. <code>git status</code> te dice en qué rama estás y qué archivos cambiaron; <code>git log --oneline</code> te enseña el historial resumido.',
        'comandos' => ['git status', 'git log --oneline'],
        'tip' => 'En rojo aparecen los cambios que aún no preparas; en verde, los que ya están listos para guardarse.',
    ],
    [
        'id' => 'diff',
        'titulo' => 'Provoca un cambio y compáralo',
        'aprende' => 'Edita cualquier texto de este proyecto —por ejemplo, el título de una misión aquí en <code>index.php</code> o una línea de <code>README.md</code>— y guarda el archivo. Después pide a Git que te muestre exactamente qué cambió.',
        'comandos' => ['git diff'],
        'tip' => 'Las líneas que empiezan con − se quitaron y las que empiezan con + se agregaron. Para salir de la vista pulsa <code>q</code>.',
    ],
    [
        'id' => 'add',
        'titulo' => 'Prepara el cambio (staging)',
        'aprende' => '<code>git add</code> mete tus cambios en la «sala de espera» (staging area): eso es lo que se guardará en el próximo commit. Preparar y guardar son dos pasos distintos a propósito: así eliges qué entra en cada fotografía.',
        'comandos' => ['git add .', 'git status'],
        'tip' => '<code>git add .</code> prepara todo lo que cambió. Si solo quieres un archivo: <code>git add index.php</code>.',
    ],
    [
        'id' => 'commit',
        'titulo' => 'Crea tu commit',
        'aprende' => 'Un commit es una fotografía de tu proyecto con un mensaje. Escribe el mensaje en presente y que responda a «¿qué hace este cambio?»: «Agrego una misión nueva», «Corrijo el color del botón».',
        'comandos' => ['git commit -m "Misión 4: agrego mi primera mejora"'],
        'tip' => 'Si escribes solo <code>git commit</code> se abrirá un editor para redactar el mensaje. Con <code>-m</code> lo pasas directo.',
    ],
    [
        'id' => 'push',
        'titulo' => 'Sube tu repositorio a GitHub',
        'aprende' => '<code>git push</code> envía tus commits al repositorio remoto en GitHub. La primera vez se usa <code>-u</code> para enlazar tu rama local <code>main</code> con <code>origin/main</code>; después basta con <code>git push</code>.',
        'comandos' => ['git remote -v', 'git push -u origin main'],
        'tip' => 'Recarga la página de tu repositorio en GitHub: ahí verás tu commit y el archivo actualizado.',
    ],
    [
        'id' => 'clone',
        'titulo' => 'Clona el repositorio en otra carpeta',
        'aprende' => 'Clonar es traer una copia completa del repositorio (con todo su historial) desde GitHub a tu computadora. Es lo que harías en otra máquina o con un compañero de equipo.',
        'comandos' => ['cd ~/Documents', 'git clone ' . $repo . '.git mi-copia', 'cd mi-copia'],
        'tip' => 'Dentro de <code>mi-copia</code>, <code>git status</code> debe decir «working tree clean». ¡Ahora tienes dos copias del mismo proyecto!',
    ],
    [
        'id' => 'rama',
        'titulo' => 'Crea una rama y un Pull Request',
        'aprende' => 'Las ramas te dejan experimentar sin tocar <code>main</code>. En GitHub, un Pull Request (PR) propone fusionar tu rama con <code>main</code>: es donde se revisa el cambio antes de integrarlo.',
        'comandos' => ['git switch -c mi-rama', 'git add .', 'git commit -m "Experimento en mi rama"', 'git push -u origin mi-rama'],
        'tip' => 'Entra a tu repo en GitHub: aparecerá el botón «Compare &amp; pull request». Créalo, fusiónalo con «Merge» y de vuelta en la terminal: <code>git switch main</code> y <code>git pull</code>.',
    ],
    [
        'id' => 'pull',
        'titulo' => 'Mantén tus copias sincronizadas',
        'aprende' => 'Si haces un cambio en una copia y la subes con <code>git push</code>, la otra copia se pone al día con <code>git pull</code>. También sirve para traer cambios que hiciste desde la web de GitHub.',
        'comandos' => ['git switch main', 'git pull'],
        'tip' => 'Antes de empezar a trabajar cada día: <code>git pull</code>. Así siempre partes de la última versión.',
    ],
];
?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laboratorio Git y GitHub · 247.li/control</title>
<meta name="description" content="Laboratorio práctico para aprender Git y GitHub: estado, diff, add, commit, push, clone, ramas y pull.">
<meta name="theme-color" content="#060a0f">
<link rel="icon" href="data:,">
<link rel="stylesheet" href="assets/style.css?v=<?= (int) @filemtime(__DIR__ . '/assets/style.css') ?>">
</head>
<body>
<div class="bg-glow" aria-hidden="true"></div>

<header class="top">
    <a class="brand" href="/control/" aria-label="Laboratorio Git y GitHub">
        <span class="brand-code">&lt;/&gt;</span>
        <span class="brand-name">josealberto<span class="brand-x">xyz</span></span>
    </a>
    <span class="badge">Laboratorio · Git &amp; GitHub</span>
</header>

<main>
    <section class="hero">
        <p class="eyebrow">// Control de versiones</p>
        <h1>Aprende <span class="grad">Git</span> y <span class="grad2">GitHub</span><br>practicando de verdad</h1>
        <p class="lead">Este es tu campo de pruebas. Edita archivos, guarda versiones con <code>git commit</code>, súbelas a tu cuenta de GitHub y clónalas donde quieras. Sin miedo a romper nada: Git lo recuerda todo.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="#ruta">Empezar la ruta ↓</a>
            <a class="btn btn-ghost" href="<?= htmlspecialchars($repo, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">Ver repo en GitHub ↗</a>
        </div>
        <ul class="chips" aria-label="Detalles del laboratorio">
            <li><?= count($misiones) ?> misiones</li>
            <li>~20 minutos</li>
            <li>PHP · CSS · JS</li>
        </ul>
    </section>

    <section class="zonas" aria-labelledby="zonas-titulo">
        <div class="seccion-head">
            <p class="eyebrow">// Cómo funciona</p>
            <h2 id="zonas-titulo">Las cuatro zonas de Git</h2>
            <p class="seccion-sub">Tu código viaja de tu editor a GitHub pasando por alto intermedio. Estos son los cuatro lugares:</p>
        </div>
        <ol class="flow">
            <li class="zona">
                <span class="zona-num">01</span>
                <h3>Directorio de trabajo</h3>
                <p>Los archivos que editas en VS Code. Aquí los cambios todavía son solo tuyos.</p>
                <code>editar</code>
            </li>
            <li class="zona">
                <span class="zona-num">02</span>
                <h3>Staging area</h3>
                <p>La sala de espera: eliges qué cambios quieres incluidos en la próxima fotografía.</p>
                <code>git add</code>
            </li>
            <li class="zona">
                <span class="zona-num">03</span>
                <h3>Repositorio local</h3>
                <p>La carpeta oculta <code>.git</code>: guarda todas las fotografías (commits) y su historia.</p>
                <code>git commit</code>
            </li>
            <li class="zona zona-remota">
                <span class="zona-num">04</span>
                <h3>GitHub remoto</h3>
                <p>Tu copia en la nube. Compartida, respaldada y accesible desde cualquier equipo.</p>
                <code>git push</code>
            </li>
        </ol>
    </section>

    <section class="ruta" id="ruta" aria-labelledby="ruta-titulo">
        <div class="ruta-head">
            <div>
                <p class="eyebrow">// Tu ruta</p>
                <h2 id="ruta-titulo">Misiones en orden</h2>
                <p class="seccion-sub">Marca cada misión cuando la completes. Tu progreso se guarda en este navegador.</p>
            </div>
            <div class="progreso" role="group" aria-label="Progreso del laboratorio">
                <p class="contador" id="contador">0 de <?= count($misiones) ?></p>
                <div class="barra" role="progressbar" aria-valuemin="0" aria-valuemax="<?= count($misiones) ?>" aria-valuenow="0" id="barra"><span id="barra-fill"></span></div>
            </div>
        </div>

        <p class="completo" id="completo" hidden>🎉 ¡Laboratorio completado! Ya sabes moverte por el ciclo completo de Git. Sigue practicando con cambios reales en tus proyectos.</p>

        <ol class="misiones">
            <?php foreach ($misiones as $i => $m): ?>
            <li class="mision" data-id="<?= htmlspecialchars($m['id'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="mision-top">
                    <span class="num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
                    <h3 class="mision-titulo"><?= $m['titulo'] ?></h3>
                    <button type="button" class="check" aria-pressed="false" aria-label="Marcar misión <?= $i + 1 ?> como completada">Marcar como hecha</button>
                </div>
                <p class="aprende"><?= $m['aprende'] ?></p>
                <div class="terminal">
                    <div class="terminal-bar">
                        <span class="dot dot-r" aria-hidden="true"></span>
                        <span class="dot dot-y" aria-hidden="true"></span>
                        <span class="dot dot-g" aria-hidden="true"></span>
                        <span class="terminal-title">terminal</span>
                    </div>
                    <?php foreach ($m['comandos'] as $cmd): ?>
                    <div class="cmd">
                        <span class="prompt" aria-hidden="true">$</span>
                        <code><?= htmlspecialchars($cmd, ENT_QUOTES, 'UTF-8') ?></code>
                        <button type="button" class="copiar" data-copy="<?= htmlspecialchars($cmd, ENT_QUOTES, 'UTF-8') ?>" aria-label="Copiar comando">Copiar</button>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p class="tip"><strong>Tip:</strong> <?= $m['tip'] ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </section>

    <section class="cheatsheet" aria-labelledby="chuleta-titulo">
        <div class="seccion-head">
            <p class="eyebrow">// Chuleta</p>
            <h2 id="chuleta-titulo">Comandos para llevar</h2>
            <p class="seccion-sub">Los que de verdad vas a usar. Guarda esta lista o vuelve aquí cuando lo necesites.</p>
        </div>
        <div class="tabla" role="table" aria-label="Comandos de Git">
            <div class="fila cabecera" role="row">
                <span role="columnheader">Comando</span>
                <span role="columnheader">Qué hace</span>
            </div>
            <?php
            $chuleta = [
                ['git status', 'Estado del working tree y del staging.'],
                ['git diff', 'Muestra los cambios que aún no preparas.'],
                ['git diff --staged', 'Muestra los cambios ya preparados para el commit.'],
                ['git add archivo', 'Prepara un archivo (o <code>git add .</code> para todo).'],
                ['git commit -m "mensaje"', 'Guarda una nueva versión con su descripción.'],
                ['git log --oneline --graph --all', 'Historial resumido y dibujado como árbol.'],
                ['git switch -c mi-rama', 'Crea una rama y se mueve a ella.'],
                ['git switch main', 'Vuelve a la rama principal.'],
                ['git merge mi-rama', 'Fusiona una rama dentro de la actual.'],
                ['git push -u origin mi-rama', 'Sube una rama nueva a GitHub.'],
                ['git pull', 'Descarga los cambios de GitHub y los integra.'],
                ['git clone url', 'Copia un repositorio remoto a tu equipo.'],
                ['git restore archivo', 'Descarta los cambios no preparados (¡cuidado!).'],
            ];
            foreach ($chuleta as $c): ?>
            <div class="fila" role="row">
                <code role="cell"><?= htmlspecialchars($c[0], ENT_QUOTES, 'UTF-8') ?></code>
                <span role="cell"><?= $c[1] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<footer class="pie">
    <span>Hecho para aprender · José Alberto · <a href="https://247.li/control/">247.li/control</a></span>
    <a href="https://josealberto.xyz">josealberto.xyz ↗</a>
</footer>

<script src="assets/app.js?v=<?= (int) @filemtime(__DIR__ . '/assets/app.js') ?>"></script>
</body>
</html>
