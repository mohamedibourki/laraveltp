<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <form action="{{ route('stagiaires.store') }}" method="post">
        @csrf
        <label for="">first_name</label>
        <input type="text" name="first_name" value="{{ old('first_name') }}">
        <br>
        <label for="">last_name</label>

        <input type="text" name="last_name" value="{{ old('last_name') }}">
        <br>
        <label for="">email</label>

        <input type="email" name="email" value="{{ old('email') }}">
        <br>
        <label for="">phone</label>

        <input type="tel" name="phone" value="{{ old('phone') }}">
        <br>

        @error('email' || 'first_name' || 'last_name')
            <span style="color: red;">{{ $message }}</span>
        @enderror

        <button type="submit">submit</button>
    </form>
</body>

</html>