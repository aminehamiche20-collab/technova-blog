<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos | TechNova</title>

    <link rel="stylesheet" href="{{ asset('css/index.css') }}">

    <style>
        .about-section {
            padding: 4rem 0;
            max-width: 800px;
            margin: 0 auto;
        }

        .about-section p {
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }
    </style>
</head>

<body>

    <header>
        <div class="container">

            <nav>

                <a href="/" class="logo">TechNova</a>

                <ul class="nav-links">
                    <li><a href="/">Accueil</a></li>

                    <li><a href="/category?cat=ai">IA & Robotique</a></li>

                    <li><a href="/category?cat=web">Dév Web</a></li>

                    <li><a href="/category?cat=cloud">Cloud Computing</a></li>

                    <li><a href="/about" class="active">À Propos</a></li>

                    <li><a href="/contact">Contact</a></li>
                </ul>

            </nav>

        </div>
    </header>

    <main class="container">

        <section class="about-section">

            <h2>Notre Histoire</h2>

            <p>
                TechNova a été lancé avec un seul objectif :
                rendre la technologie complexe simple et accessible à tous.
            </p>

            <p>
                Nous proposons des analyses approfondies,
                des tutoriels et des actualités sur le monde de la tech.
            </p>

        </section>

    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 TechNova</p>
        </div>
    </footer>

</body>

</html>