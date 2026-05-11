<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNova Blog</title>

    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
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

                    <li><a href="/contact">Contact</a></li>
                </ul>
            </nav>

        </div>
    </header>

    <main class="container">

        <section class="hero">
            <h1>La technologie de demain, aujourd'hui.</h1>
            <p>Aperçu des technologies qui façonnent notre avenir.</p>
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
                        {{ Str::limit($post->content, 60) }}
                    </p>

                    <div class="post-footer">
                        <span>
                            {{ $post->created_at->format('d M Y') }}
                        </span>

                        <span>4 min de lecture</span>
                    </div>

                </div>

            </a>

        </article>

    @endforeach

</div>

                </a>
            </article>

            <article class="post-card">

                <a href="/post?id=2">

                    <div class="post-image">🌐</div>

                    <div class="post-content">

                        <span class="post-category">Dév Web</span>

                        <h3 class="post-title">
                            La mort des Bundlers ?
                        </h3>

                        <p>
                            L'ESM natif prend d'assaut le monde du développement web.
                        </p>

                        <div class="post-footer">
                            <span>6 janv. 2026</span>
                            <span>6 min de lecture</span>
                        </div>

                    </div>

                </a>
                    <div style="padding: 1rem;">

                            <a href="/edit-post/{{ $post->id }}"
                               class="btn">
                                Modifier
                            </a>

                            <a href="/delete-post/{{ $post->id }}"
                            class="btn"
                            style="background:red;">
                                Supprimer
                            </a>

                    </div>
            </article>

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