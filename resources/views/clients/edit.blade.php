@extends('layouts.app')

@section('title','Edit Client')

@section('content')
    <h1>Edit Client</h1>
    <form method="POST" action="{{ route('clients.update', $client) }}">
        @csrf
        @method('PUT')
        @include('clients._form')
        <button class="btn btn-primary">Update</button>
    </form>
@endsection