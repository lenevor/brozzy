<@extends('layouts.credential')

<@section('title', __('Dashboard'))

<@section('content')
    <div class="menu">
        <h2>Welcome, {{ Auth::user()->name }}</h2>
        <!-- Solo visible para 'admin' -->
        <@can('ver-menu-admin')
        <a href="{{ route('posts.index') }}">Users</a> |
        <@endcan 
        <@include('partials.logout')
    </div>
<@stop