@extends('layouts.app')

@section('title', $client->name)

@section('content')
    <h1>{{ $client->name }}</h1>
    <p><strong>Email:</strong> {{ $client->email }}</p>
    <p><strong>Phone:</strong> {{ $client->phone }}</p>
    <p><strong>Address:</strong> {{ $client->address }}</p>
    <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('clients.index') }}" class="btn btn-secondary">Back</a>
@endsection