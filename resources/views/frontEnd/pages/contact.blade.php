@extends('frontEnd.layouts.master')

@section('title', 'contact')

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
        <!--contact-page-conent-area start -->
        <div class="contact-page-conent-area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 col-sm-7">
                       <div class="contact-page-form">
                           <h3>Get in touch</h3>
                           <form action="{{route('contact.preview')}}" method="POST">
                            @csrf
                               <div class="row">
                                   <div class="col-md-6">
                                       <label for="name">Name*</label>
                                       <input value="{{ old('name', $data['name'] ?? '') }}" name="name" type="text">
                                   </div>
                                   <div class="col-md-6">
                                       <label for="email">Email*</label>
                                       <input value="{{ old('email', $data['email'] ?? '') }}" id="email" name="email" type="email" required>
                                   </div>
                               </div>
                               <label for="subject">Subject*</label>
                               <input value="{{ old('subject', $data['subject'] ?? '') }}" id="subject" name="subject" type="text">
                               <label for="message">Message*</label>
                               <textarea value="" name="message" id="message" cols="30" rows="10">{{ old('message', $data['message'] ?? '') }}</textarea>
                               <button type="submit" class="pink-btn">Submit</button>
                           </form>
                       </div>
                    </div>
                    <div class="col-md-4 col-sm-5">
                        <div class="contact-us-right-area">
                            <h3>Contact Us</h3>
                            <a class="contact-info-box" href="#"><i class="zmdi zmdi-home"></i>6281 Liana Extensions, Lemkeport,
NY 01688-8754</a>
                            <a class="contact-info-box" href="#"><i class="zmdi zmdi-phone"></i>(517) 548-4152 <br>(229) 469-5358</a>
                            <a class="contact-info-box" href="#"><i class="zmdi zmdi-email"></i>toni14@hotmail.com <br>zoey.friesen@hotmail.com</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--contact-page-conent-area end -->
        <!--contact-map-area start -->
        <div class="contact-map-area padding-bottom">
            <div id="googleMap" style="width:100%;height:500px"></div>
            <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD7CQl6fRhagGok6CzFGOOPne2X1u1spoA"></script>
            <!--map.js -->
            <script src="{{asset('frontEnd')}}/js/map.js"></script>
        </div>
        <!--contact-map-area end -->
        <!--contact-page-socials-area start -->
        <div class="contact-page-socials-area text-center padding-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="social-links-icon">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                            <a href="#"><i class="fa fa-google-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection
