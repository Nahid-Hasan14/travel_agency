@extends('frontEnd.layouts.master')

@section('title', 'Sign up')

@section('content')
            <div class="page-title-area black-overlay text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="page-title-inner">
                                <div class="page-title-inner-table-cell">
                                    <h1>Register</h1>
                                    <div class="page-title-menu">
                                        <ul>
                                            <li><a href="{{route('index')}}">Home</a></li>
                                            <li><a href="#">Register</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="login-page-content-area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-md-offset-4">
                        <div class="login-page-logo text-center">
                            <img src="{{asset('frontEnd')}}/img/footer-logo.png" alt="">
                            <p>Please login to your account</p>
                        </div>
                        <div class="login-form-div">
                            <form action="https://formspree.io/rabukushia@gmail.com" method="POST">
                                <input type="text" name="user-name" placeholder="User Name">
                                <input type="email" name="email" placeholder="Email">
                                <input type="password" name="password" placeholder="Password">
                                <input type="password" name="confirm-password" placeholder="Confirm Password">
                                <input type="checkbox" name="checkbox" id="login-checkbox" value="value">
                                <label for="login-checkbox">I agree to the terms of use and privacy.</label>
                                <button type="submit">Register Now</button>
                                <a href="#" class="login-via-btn login-via-facebook"><i class="zmdi zmdi-facebook"></i> <span>Login via faceboo</span>k</a>
                                <a href="#" class="login-via-btn login-via-google-plus"><i class="zmdi zmdi-google-plus"></i> <span>Login via google</span></a>
                                <a href="#" class="login-via-btn login-via-twitter"><i class="zmdi zmdi-twitter"></i> <span>Login via twitter</span></a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection
