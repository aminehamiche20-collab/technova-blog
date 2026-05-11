<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | TechNova</title>

    <link rel="stylesheet" href="{{ asset('css/index.css') }}">

    <style>
        .contact-form {
            max-width: 600px;
            margin: 4rem auto;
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

                    <li><a href="/about">À Propos</a></li>

                    <li><a href="/contact" class="active">Contact</a></li>

                </ul>

            </nav>

        </div>
    </header>

    <main class="container">

        <div class="contact-form">

            <h2>Contactez-nous</h2>

            <form method="POST" action="/contact-send">

                @csrf

                <div class="form-group">

                    <label>Nom</label>

                    <input
                        type="text"
                        name="name"
                        placeholder="Votre nom"
                    >

                </div>

                <div class="form-group">

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="email@exemple.com"
                    >

                </div>

                <div class="form-group">

                    <label>Message</label>

                    <textarea
                        name="message"
                        rows="5"
                        placeholder="Votre message..."
                    ></textarea>

                </div>

                <button type="submit" class="btn">
                    Envoyer
                </button>

            </form>

        </div>

    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 TechNova</p>
        </div>
    </footer>

</body>

</html>