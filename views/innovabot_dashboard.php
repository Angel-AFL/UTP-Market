<?php

if (!function_exists('dp_escape')) {
    function dp_escape($valor)
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}

/* Ruta de las imágenes de INNOVABOT */
$dp_img = 'assets/img/cursos/';

/* Galería de cursos */
$galeria = [
    [
        'imagen' => 'Curso IA.jpeg',
        'etiqueta' => 'CURSOS DE IA',
        'titulo' => 'Inteligencia Artificial',
        'descripcion' => 'Descubre los fundamentos de la Inteligencia Artificial y aprende cómo funcionan estas tecnologías, explorando herramientas y aplicaciones que forman parte de nuestra vida cotidiana.',
    ],
    [
        'imagen' => 'IoT.jpeg',
        'etiqueta' => 'CURSOS DE IoT',
        'titulo' => 'Internet de las Cosas (IoT)',
        'descripcion' => 'Conoce cómo los dispositivos pueden conectarse e intercambiar información a través de Internet. Aprende los conceptos básicos de esta tecnología y sus aplicaciones en el mundo actual.',
    ],
    [
        'imagen' => 'Robotica.jpeg',
        'etiqueta' => 'CURSOS DE ROBÓTICA',
        'titulo' => 'Robótica',
        'descripcion' => 'Adéntrate en el mundo de la robótica y conoce los principios básicos de la construcción, programación y funcionamiento de robots mediante actividades prácticas y educativas.',
    ],
];

/* Cómo trabajamos */
$pasos = [
    [
        'numero' => '1',
        'titulo' => 'Conoce nuestros cursos',
        'descripcion' => 'Explora nuestras áreas de aprendizaje y descubre los temas de Inteligencia Artificial, IoT y Robótica que tenemos para ti.'
    ],
    [
        'numero' => '2',
        'titulo' => 'Elige tu área de interés',
        'descripcion' => 'Selecciona el campo tecnológico que más te interese aprender, de acuerdo con tus gustos y curiosidad por la tecnología.'
    ],
    [
        'numero' => '3',
        'titulo' => 'Aprende desde cero',
        'descripcion' => 'Conoce los conceptos y fundamentos de cada área mediante contenidos básicos, explicaciones y actividades diseñadas para facilitar tu aprendizaje.'
    ],
    [
        'numero' => '4',
        'titulo' => 'Explora y ponlo en práctica',
        'descripcion' => 'Refuerza lo aprendido experimentando con herramientas, dispositivos y actividades que te permitan descubrir las posibilidades de la tecnología.'
    ],
];

/* Preguntas frecuentes */
$faq = [
    [
        'pregunta' => '¿Qué cursos ofrece INNOVABOT?',
        'respuesta' => 'Ofrecemos cursos básicos enfocados en tres áreas tecnológicas: Inteligencia Artificial (IA), Internet de las Cosas (IoT) y Robótica.'
    ],
    [
        'pregunta' => '¿Quiénes pueden participar en los cursos?',
        'respuesta' => 'Nuestros cursos están dirigidos a niños, adolescentes y adultos que tengan interés en aprender sobre tecnología e innovación. No importa la edad, lo importante es tener ganas de aprender.'
    ],
    [
        'pregunta' => '¿Necesito tener conocimientos previos?',
        'respuesta' => 'No. Los cursos están diseñados para principiantes, por lo que puedes comenzar desde cero y aprender los conceptos básicos de cada área.'
    ],
    [
        'pregunta' => '¿Qué aprenderé en cada área?',
        'respuesta' => 'En Inteligencia Artificial conocerás sus fundamentos y aplicaciones; en IoT aprenderás cómo se conectan los dispositivos; y en Robótica descubrirás los principios básicos de construcción y programación de robots.'
    ],
    [
        'pregunta' => '¿Los cursos son avanzados?',
        'respuesta' => 'No. INNOVABOT se enfoca en la enseñanza de conocimientos básicos, facilitando un primer acercamiento a estas tecnologías para cualquier persona interesada.'
    ],
];

?>

<style>
    .dope-page {
        --dp-vino: #7b2e34;
        --dp-vino-oscuro: #652329;
        --dp-amarillo: #ffbf35;
        --dp-fondo: #f8f6f4;
        --dp-texto: #34271f;
        --dp-gris: #77716d;
        --dp-borde: #eee7e2;

        width: 100%;
        padding: 28px 20px 55px;
        background: var(--dp-fondo);
        color: var(--dp-texto);
        font-family: inherit;
    }

    .dope-page *,
    .dope-page *::before,
    .dope-page *::after {
        box-sizing: border-box;
    }

    .dope-container {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
    }

    .dope-breadcrumb {
        margin-bottom: 25px;
        color: var(--dp-gris);
        font-size: 13px;
    }

    .dope-breadcrumb a {
        color: inherit;
        text-decoration: none;
    }

    .dope-breadcrumb a:hover {
        color: var(--dp-vino);
    }

    /* Bienvenida */
    .dope-hero {
        display: grid;
        grid-template-columns: 1.4fr .6fr;
        align-items: center;
        gap: 30px;
        padding: 42px;
        margin-bottom: 35px;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--dp-borde);
        border-radius: 12px;
    }

    .dope-eyebrow {
        margin-bottom: 15px;
        color: var(--dp-vino);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .dope-hero h1 {
        margin: 0;
        color: var(--dp-texto);
        font-size: clamp(32px, 4vw, 48px);
        font-weight: 800;
        line-height: 1.13;
        letter-spacing: -1.3px;
    }

    .dope-hero h1 span {
        color: var(--dp-vino);
    }

    .dope-hero p {
        max-width: 650px;
        margin: 18px 0 24px;
        color: var(--dp-gris);
        font-size: 14px;
        line-height: 1.9;
    }

    .dope-button {
        display: inline-block;
        padding: 13px 22px;
        border: 0;
        border-radius: 6px;
        background: var(--dp-amarillo);
        color: #352719 !important;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .dope-button:hover {
        background: #f2ae1d;
        transform: translateY(-1px);
    }

    .dope-brand-panel {
        display: flex;
        min-height: 220px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 25px;
        border-radius: 10px;
        background: var(--dp-vino);
        color: #fff;
        text-align: center;
    }

    .dope-brand-panel strong {
        color: var(--dp-amarillo);
        font-size: 32px;
        font-weight: 900;
        letter-spacing: 2px;
    }

    .dope-brand-panel small {
        margin-top: 12px;
        color: #f0dddd;
        font-size: 10px;
        letter-spacing: 2px;
    }

    /* Secciones */
    .dope-section {
        margin-top: 38px;
    }

    .dope-section-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
    }

    .dope-section-heading h2 {
        margin: 0;
        color: var(--dp-texto);
        font-size: 25px;
        font-weight: 800;
    }

    .dope-section-heading p {
        margin: 8px 0 0;
        color: var(--dp-gris);
        font-size: 13px;
        line-height: 1.6;
    }

    /* Galería de cursos */
    .dope-gallery {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .dope-gallery-card {
        overflow: hidden;
        border: 1px solid var(--dp-borde);
        border-radius: 9px;
        background: #fff;
        transition: transform .2s, box-shadow .2s;
    }

    .dope-gallery-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px #3d21100d;
    }

    .dope-gallery-photo {
        height: 260px;
        background: #f1e9e5;
        overflow: hidden;
    }

    .dope-gallery-photo img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .dope-gallery-body {
        padding: 20px 21px 24px;
    }

    .dope-gallery-body h3 {
        margin: 14px 0 9px;
        color: var(--dp-texto);
        font-size: 17px;
    }

    .dope-gallery-body p {
        margin: 0;
        color: var(--dp-gris);
        font-size: 12px;
        line-height: 1.8;
    }

    .dope-tag {
        display: inline-block;
        padding: 6px 9px;
        border-radius: 4px;
        background: #f7eddf;
        color: var(--dp-vino);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    /* Cómo trabajamos */
    .dope-steps {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .dope-step {
        position: relative;
        padding: 23px;
        border: 1px solid var(--dp-borde);
        border-radius: 9px;
        background: #fff;
        transition: transform .2s, box-shadow .2s;
    }

    .dope-step:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px #3d21100d;
    }

    .dope-step-number {
        display: inline-flex;
        width: 39px;
        height: 39px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: var(--dp-vino);
        color: #fff;
        font-weight: 800;
    }

    .dope-step h3 {
        margin: 17px 0 9px;
        font-size: 15px;
        color: var(--dp-texto);
    }

    .dope-step p {
        margin: 0;
        color: var(--dp-gris);
        font-size: 12px;
        line-height: 1.8;
    }

    /* Preguntas frecuentes */
    .dope-faq {
        display: grid;
        gap: 12px;
    }

    .dope-faq details {
        border: 1px solid var(--dp-borde);
        border-radius: 9px;
        background: #fff;
        padding: 16px 20px;
        transition: box-shadow .2s;
    }

    .dope-faq details[open] {
        box-shadow: 0 5px 18px #3d21100a;
    }

    .dope-faq summary {
        cursor: pointer;
        font-size: 14px;
        font-weight: 700;
        color: var(--dp-texto);
        list-style-position: inside;
    }

    .dope-faq details[open] summary {
        color: var(--dp-vino);
    }

    .dope-faq details p {
        margin: 12px 0 0;
        color: var(--dp-gris);
        font-size: 13px;
        line-height: 1.8;
    }

    /* Responsive */
    @media (max-width: 850px) {
        .dope-hero {
            grid-template-columns: 1fr;
            padding: 28px;
        }

        .dope-brand-panel {
            min-height: 170px;
        }

        .dope-gallery {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dope-steps {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 520px) {
        .dope-page {
            padding: 22px 12px 40px;
        }

        .dope-hero {
            padding: 22px;
        }

        .dope-gallery,
        .dope-steps {
            grid-template-columns: 1fr;
        }

        .dope-section-heading h2 {
            font-size: 22px;
        }
    }
</style>

<div class="dope-page">
    <div class="dope-container">

        <div class="dope-breadcrumb">
            <a href="<?= dp_escape(function_exists('url') ? url('home') : '/') ?>">
                Inicio
            </a>
            / <strong>INNOVABOT</strong>
        </div>

        <!-- Bienvenida a INNOVABOT -->
        <section class="dope-hero">
            <div>
                <div class="dope-eyebrow">
                    APRENDE · EXPLORA · INNOVA
                </div>

                <h1>
                    ¡Bienvenido a<br>
                    <span>INNOVABOT!</span>
                </h1>

                <p>
                    En INNOVABOT creemos que la tecnología y la innovación
                    están al alcance de todos. Somos una iniciativa dedicada
                    a ofrecer cursos básicos de Inteligencia Artificial,
                    Internet de las Cosas (IoT) y Robótica, diseñados para
                    que cualquier persona pueda descubrir y desarrollar
                    nuevas habilidades tecnológicas.

                    Nuestros cursos están dirigidos a niños, adolescentes
                    y adultos interesados en aprender, experimentar y
                    conocer más sobre estas áreas, sin importar su edad
                    o experiencia previa. ¡El primer paso para innovar
                    comienza aprendiendo!
                </p>

                <a href="#innovabot-cursos" class="dope-button">
                    Explorar nuestros cursos →
                </a>
            </div>

            <div class="dope-brand-panel">
                <strong>INNOVABOT</strong>
                <small>TECNOLOGÍA PARA TODOS</small>
            </div>
        </section>

        <!-- Tres áreas de aprendizaje -->
        <section id="innovabot-cursos" class="dope-section">

            <div class="dope-section-heading">
                <div>
                    <h2>Nuestras áreas de aprendizaje</h2>
                    <p>
                        Conoce los tres campos tecnológicos que puedes
                        explorar y aprender con INNOVABOT.
                    </p>
                </div>
            </div>

            <div class="dope-gallery">

                <?php foreach ($galeria as $foto): ?>

                    <article class="dope-gallery-card">

                        <div class="dope-gallery-photo">
                            <img
                                src="<?= dp_escape($dp_img . $foto['imagen']) ?>"
                                alt="<?= dp_escape($foto['titulo']) ?>"
                                loading="lazy"
                            >
                        </div>

                        <div class="dope-gallery-body">

                            <span class="dope-tag">
                                <?= dp_escape($foto['etiqueta']) ?>
                            </span>

                            <h3>
                                <?= dp_escape($foto['titulo']) ?>
                            </h3>

                            <p>
                                <?= dp_escape($foto['descripcion']) ?>
                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <!-- Cómo trabajamos -->
        <section id="innovabot-proceso" class="dope-section">

            <div class="dope-section-heading">
                <div>
                    <h2>¿Cómo trabajamos?</h2>
                    <p>
                        Te acompañamos en tus primeros pasos por el mundo
                        de la tecnología y la innovación.
                    </p>
                </div>
            </div>

            <div class="dope-steps">

                <?php foreach ($pasos as $paso): ?>

                    <article class="dope-step">

                        <span class="dope-step-number">
                            <?= dp_escape($paso['numero']) ?>
                        </span>

                        <h3>
                            <?= dp_escape($paso['titulo']) ?>
                        </h3>

                        <p>
                            <?= dp_escape($paso['descripcion']) ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>
        </section>

        <!-- Preguntas frecuentes -->
        <section id="innovabot-faq" class="dope-section">

            <div class="dope-section-heading">
                <div>
                    <h2>Preguntas frecuentes</h2>
                    <p>
                        Resolvemos algunas dudas sobre nuestros cursos
                        y las áreas de aprendizaje.
                    </p>
                </div>
            </div>

            <div class="dope-faq">

                <?php foreach ($faq as $item): ?>

                    <details>

                        <summary>
                            <?= dp_escape($item['pregunta']) ?>
                        </summary>

                        <p>
                            <?= dp_escape($item['respuesta']) ?>
                        </p>

                    </details>

                <?php endforeach; ?>

            </div>
        </section>

    </div>
</div>