@extends('layouts.app')

@section('title','Create Client')

@section('content')
    <h1>Create Client</h1>
    <form method="POST" action="{{ route('clients.store') }}">
        @csrf
        @include('clients._form')
        <button class="btn btn-primary">Save</button>
    </form>
@endsection