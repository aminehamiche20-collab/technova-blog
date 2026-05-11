<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cat }} | TechNova</title>

    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>

<body>

    <header>
        <div class="container">

            <nav>

                <a href="/" class="logo">TechNova</a>

                <ul class="nav-links">

                    <li><a href="/">Accueil</a></li>

                    <li>
                        <a href="/category?cat=IA">
                            IA & Robotique
                        </a>
                    </li>

                    <li>
                        <a href="/category?cat=Dév Web">
                            Dév Web
                        </a>
                    </li>

                    <li>
                        <a href="/category?cat=Cloud">
                            Cloud Computing
                        </a>
                    </li>

                    <li><a href="/about">À Propos</a></li>

                    <li><a href="/contact">Contact</a></li>

                </ul>

            </nav>

        </div>
    </header>

    <main class="container">

        <section class="hero" style="padding: 4rem 0;">

            <h1>{{ $cat }}</h1>

            <p>
                Articles liés à la catégorie {{ $cat }}
            </p>

        </section>

        <div class="post-grid">

            @foreach($posts as $post)

                <article class="post-card">

                    <a href="/post/{{ $post->id }}">

                        <div class="post-image">
                            {{ $post->image }}
                        </div>

                        <div class="post-content">

                            <span class="post-category">
                                {{ $post->category }}
                            </span>

                            <h3 class="post-title">
                                {{ $post->title }}
                            </h3>

                            <p>
                                {{ Str::limit($post->content, 80) }}
                            </p>

                            <div class="post-footer">

                                <span>
                                    {{ $post->created_at->format('d M Y') }}
                                </span>

                                <span>
                                    4 min de lecture
                                </span>

                            </div>

                        </div>

                    </a>

                </article>

            @endforeach

        </div>

    </main>

    <footer>

        <div class="container">

            <p>
                &copy; 2026 TechNova |
                <a href="/admin">Administration</a>
            </p>

        </div>

    </footer>

</body>

</html>