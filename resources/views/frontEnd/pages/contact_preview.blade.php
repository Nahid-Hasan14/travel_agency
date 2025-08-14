@extends('frontEnd.layouts.master')

@section('title', 'Contact Preview')

@section('content')
            <div class="page-title-area black-overlay text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="page-title-inner">
                                <div class="page-title-inner-table-cell">
                                    <h1>Contact us</h1>
                                    <div class="page-title-menu">
                                        <ul>
                                            <li><a href="{{route('index')}}">Home</a></li>
                                            <li><a href="#">Contact us</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <div class="section-padding">
        <div class="container ">
            <div class="row justify-content-center">
                <div class="mx-auto">
                <h3 class="mb-4 text-center">Preview Your Message</h3>
                <div class="table-responsive">
                 <table class="table table-light text-center">
                    <tbody>
                        <tr>
                            <th>Name</th>
                            <td>{{ session('contactData.name') }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ session('contactData.email') }}</td>
                        </tr>
                        <tr>
                            <th>Subject</th>
                            <td>{{ session('contactData.subject') }}</td>
                        </tr>
                        <tr>
                            <th>Message</th>
                            <td>{{ session('contactData.message') }}</td>
                        </tr>
                    </tbody>
                   </table>
                </div>
                <div class="text-center">
                    <a href="{{ route('contact.edit') }}" type="submit" class="btn btn-warning btn px-4">Edit</a>
                    <a href="{{ route('contact.confirm') }}" class="btn btn-success px-4">Confirm</a>
                </div>
            </div>
            </div>
        </div>
    </div>

@endsection
