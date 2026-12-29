<@extends('layouts.credential')

<@section('title', __('Register'))

<@section('content')
    <main class="signup-form">
        <div class="cotainer">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card">
                        <h3 class="card-header text-center">Register User</h3>
                        <div class="card-body">
                            <form action="{{ route('register') }}" method="POST">
                                <@csrf
                                <div class="form-group mb-3">
                                    <input id="name" class="form-control"
                                            type="text"
                                            name="name"
                                            value="{{ old('name') }}"
                                            required
                                            autofocus
                                            autocomplete="name">

                                    <@if ($errors->has('name'))
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                    <@endif
                                </div>

                                <div class="form-group mb-3">
                                    <input id="email_address" class="form-control"
                                            type="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            required
                                            autocomplete="username">

                                    <@if ($errors->has('email'))
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                    <@endif
                                </div>

                                <div class="form-group mb-3">
                                    <input id="password" class="form-control"
                                            type="password"
                                            name="password" 
                                            required 
                                            autocomplete="new-password">

                                    <@if ($errors->has('password'))
                                    <span class="text-danger">{{ $errors->first('password') }}</span>
                                    <@endif
                                </div>

                                <div>
                                    <input id="password_confirmation"
                                            type="password"
                                            name="password_confirmation"
                                            autocomplete="new-password">
                                </div>

                                <div class="form-group mb-3">
                                    <div class="checkbox">
                                        <label><input type="checkbox" name="remember"> Remember Me</label>
                                    </div>
                                </div>

                                <div class="d-grid mx-auto">
                                    <button type="submit" class="btn btn-dark btn-block">Sign up</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<@stop