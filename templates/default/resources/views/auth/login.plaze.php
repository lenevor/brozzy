<@extends('layouts.credential')

<@section('title', __('Login'))

<@section('content')    
    <main class="login-form">
        <div class="cotainer">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card">
                        <h3 class="card-header text-center">Login</h3>
                        <div class="card-body">
                            <form action="{{ route('login') }}" method="POST">
                                <@csrf
                                <div class="form-group mb-3">
                                    <input id="email" class="form-control"
                                            type="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            required
                                            autofocus
                                            autocomplete="username">

                                    <@error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                    <@enderror
                                </div>

                                <div class="form-group mb-3">
                                    <input type="password" id="password" class="form-control" name="password" value="{{ old('password') }}" required autocomplete="current-password">
                                    <@error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                    <@enderror
                                </div>

                                <div class="form-group mb-3">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="remember"> Remember Me
                                        </label>
                                    </div>
                                </div>

                                <div class="d-grid mx-auto">
                                    <button type="submit" class="btn btn-dark btn-block">Signin</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<@stop