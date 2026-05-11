<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Article</title>

    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>

<body>

<div class="container" style="padding: 4rem 0; max-width: 700px;">

    <h1>Ajouter un article</h1>

    <form method="POST" action="/create-post">

        @csrf

        <div class="form-group">
            <label>Titre</label>
            <input type="text" name="title">
        </div>

        <div class="form-group">
            <label>Catégorie</label>
            <input type="text" name="category">
        </div>

        <div class="form-group">
            <label>Image Emoji</label>
            <input type="text" name="image">
        </div>

        <div class="form-group">
            <label>Contenu</label>
            <textarea name="content" rows="8"></textarea>
        </div>

        <button class="btn">
            Ajouter
        </button>

    </form>

</div>

</body>

</html>