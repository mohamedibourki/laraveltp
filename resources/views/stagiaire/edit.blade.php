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
        <form action="{{ route('stagiaires.update', $stagiaire->id) }}" method="post">
            @csrf
            @method('PUT')
            <label for="">first_name</label>
            <input type="text" name="first_name" value="{{ old('first_name', $stagiaire->first_name) }}">
            <br>
            <label for="">last_name</label>

            <input type="text" name="last_name" value="{{ old('last_name', $stagiaire->last_name) }}">
            <br>
            <label for="">email</label>

            <input type="email" name="email" value="{{ old('email', $stagiaire->email) }}">
            <br>
            <label for="">phone</label>

            <input type="tel" name="phone" value="{{ old('phone', $stagiaire->phone) }}">
            <br>

            @error('email'||"first_name"||"last_name"||"phone")
                <span style="color: red;">{{ $message }}</span>
            @enderror

            <button type="submit">submit</button>
        </form>
    @endif
</body>

</html>