<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Article</title>

    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>

<body>

<div class="container" style="padding: 4rem 0; max-width:700px;">

    <h1>Modifier Article</h1>

    <form method="POST" action="/update-post/{{ $post->id }}">

        @csrf

        <div class="form-group">
            <label>Titre</label>
            <input type="text" name="title" value="{{ $post->title }}">
        </div>

        <div class="form-group">
            <label>Catégorie</label>
            <input type="text" name="category" value="{{ $post->category }}">
        </div>

        <div class="form-group">
            <label>Image Emoji</label>
            <input type="text" name="image" value="{{ $post->image }}">
        </div>

        <div class="form-group">
            <label>Contenu</label>

            <textarea name="content" rows="8">{{ $post->content }}</textarea>
        </div>

        <button class="btn">
            Modifier
        </button>

    </form>

</div>

</body>

</html>