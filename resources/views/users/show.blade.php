@extends('layouts.app')
@section('title', $user->name . ' – DBEBay')

@section('content')
<h1>{{ $user->name }}</h1>
@endsection
