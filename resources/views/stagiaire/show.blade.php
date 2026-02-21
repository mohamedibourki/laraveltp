<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    @if ($stagiaire)
        <ul>
            <li>{{ $stagiaire->id }}</li>
            <li>{{ $stagiaire->first_name }}</li>
            <li>{{ $stagiaire->last_name }}</li>
            <li>{{ $stagiaire->email }}</li>
            <li>{{ $stagiaire->phone }}</li>
            <li>{{ $stagiaire->created_at }}</li>
            <li>{{ $stagiaire->updated_at }}</li>
        </ul>
    @endif
</body>

</html>