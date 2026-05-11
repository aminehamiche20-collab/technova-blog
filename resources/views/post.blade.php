<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} | TechNova</title>

    <link rel="stylesheet" href="{{ asset('css/index.css') }}">

    <style>
        .post-detail {
            max-width: 800px;
            margin: 4rem auto;
        }

        .post-header {
            margin-bottom: 2rem;
        }

        .post-header h1 {
            font-size: 3.5rem;
            line-height: 1.1;
            margin-bottom: 1rem;
        }

        .post-meta {
            color: var(--text-secondary);
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .post-meta .dot {
            width: 4px;
            height: 4px;
            background: var(--border-color);
            border-radius: 50%;
        }

        .post-hero-image {
            width: 100%;
            height: 400px;
            background: #f0f2f5;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8rem;
            margin-bottom: 3rem;
        }

        .post-body {
            font-size: 1.25rem;
            line-height: 1.8;
            color: var(--text-primary);
        }

        .post-body p {
            margin-bottom: 2rem;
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

                    <li><a href="/contact">Contact</a></li>

                </ul>

            </nav>

        </div>
    </header>

    <main class="container">

        <article class="post-detail">

            <header class="post-header">

                <span class="post-category" style="font-size: 0.9rem;">
                    {{ $post->category }}
                </span>

                <h1>
                    {{ $post->title }}
                </h1>

                <div class="post-meta">

                    <span>Par Alex Tech</span>

                    <div class="dot"></div>

                    <span>
                        {{ $post->created_at->format('d M Y') }}
                    </span>

                    <div class="dot"></div>

                    <span>4 min de lecture</span>

                </div>

            </header>

            <div class="post-hero-image">
                {{ $post->image }}
            </div>

            <div class="post-body">

                <p>
                    {{ $post->content }}
                </p>

            </div>

        </article>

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