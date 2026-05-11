<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>

<body>

<div class="container" style="padding: 4rem 0;">

    <h1 style="margin-bottom:2rem;">
        Dashboard Admin
    </h1>

    <a href="/create-post" class="btn">
        Ajouter Article
    </a>

    <br><br>

    <table
        border="1"
        cellpadding="15"
        width="100%"
        style="border-collapse: collapse;"
    >

        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>

        @foreach($posts as $post)

            <tr>

                <td>{{ $post->id }}</td>

                <td>{{ $post->title }}</td>

                <td>{{ $post->category }}</td>

                <td>

                    <a
                        href="/edit-post/{{ $post->id }}"
                        class="btn"
                    >
                        Modifier
                    </a>

                    <a
                        href="/delete-post/{{ $post->id }}"
                        class="btn"
                        style="background:red;"
                    >
                        Supprimer
                    </a>

                </td>

            </tr>

        @endforeach

    </table>

</div>

</body>

</html>