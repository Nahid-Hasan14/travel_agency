@extends('frontEnd.layouts.master')

@section('title', 'Checkout page')


@section('content')
 <div class="page-title-area black-overlay text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="page-title-inner">
                                <div class="page-title-inner-table-cell">
                                    <h1>Checkout</h1>
                                    <div class="page-title-menu">
                                        <ul>
                                            <li><a href="{{route('index')}}">Home</a></li>
                                            <li><a href="#">Checkout</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--page-welcome-area end -->
        <!--checkout-page-content-area start -->
        <div class="checkout-page-content-area section-padding">
            <div class="checkout-left-top">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <p>Returning customer? <b><a href="#">Click here to login</a></b></p>
                            <p>Have a coupon? <b><a href="#">Click here to enter your code</a></b></p>
                        </div>
                    </div>
                </div>
            </div>
           <form action="https://formspree.io/rabukushia@gmail.com" method="POST">
            <div class="container">
                <div class="row">
                    <div class="col-sm-8">
                        <div class="checkout-page-left-form">
                            <h4>Billing details</h4>

                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="first-name-checkout">First Name*</label>
                                        <input type="text" name="first-name-checkout" id="first-name-checkout" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="last-name-checkout">Last Name*</label>
                                        <input type="text" name="last-name-checkout" id="last-name-checkout" required>
                                    </div>
                                </div>
                                <label for="checkout-company-name">Company name</label>
                                <input type="text" name="checkout-company-name" id="checkout-company-name">
                                <label for="checkout-country">Country*</label>
                                <select name="checkout-country" id="checkout-country" size="9" required>
                                    <option value="1">Country Name</option>
                                    <option value="2">Country Name</option>
                                    <option value="3">Country Name</option>
                                    <option value="4">Country Name</option>
                                    <option value="5">Country Name</option>
                                    <option value="6">Country Name</option>
                                    <option value="7">Country Name</option>
                                    <option value="8">Country Name</option>
                                    <option value="9">Country Name</option>
                                </select>
                                <label for="street-address-checkout">Street address</label>
                                <input type="text" name="street-address-checkout" placeholder="House number and street name" id="street-address-checkout">
                                <input type="text" name="apartment" placeholder="Apartment, suite,unit etc. (optional)" id="street-address-checkout2">
                                <label for="town-city-checkout">Town / City *</label>
                                <input type="text" name="town-city-checkout" id="town-city-checkout" required>
                                <label for="checkout-district">District *</label>
                                <select name="checkout-district" id="checkout-district">
                                    <option value="1">District Name</option>
                                    <option value="2">District Name</option>
                                    <option value="3">District Name</option>
                                    <option value="4">District Name</option>
                                    <option value="5">District Name</option>
                                    <option value="6">District Name</option>
                                    <option value="7">District Name</option>
                                </select>
                                <label for="checkout-postcode">Postcode / ZIP</label>
                                <input type="text" name="checkout-postcode" id="checkout-postcode">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="checkout-phone">Phone*</label>
                                        <input type="text" name="checkout-phone" required id="checkout-phone">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="checkout-email">Email*</label>
                                        <input type="email" name="checkout-email" required id="checkout-email">
                                    </div>
                                </div>
                                <input type="checkbox" name="checkout-checkbox" required id="checkout-checkbox">
                                <label for="checkout-checkbox" class="checkbox-label">Create an account?</label>
                                <h5>Additional information <span>Order Notes</span></h5>
                                <textarea name="checkout-textarea" id="checkout-textarea" cols="30" rows="10" placeholder="Notes about your order, e.g. special notes for delivery"></textarea>

                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="checkout-page-right-box">
                           <h4>Your order</h4>
                           <div class="products-list">
                               <ul>
                                   <li><b>Product <span>Total</span></b></li>
                                   <li>Slepping bag <span>$90.00</span></li>
                                   <li><b>Subtotal <span>$90.00</span></b></li>
                                   <li><b>Total <span>$90.00</span></b></li>
                               </ul>
                           </div>
                           <div class="productts-radio-buttons">
                               <div class="products-radio-btn-single">
                                   <input type="radio" name="radio-btn-one" id="radio-btn-one">
                                   <label for="radio-btn-one">Direct Bank Transfer </label>
                               </div>
                               <div class="products-radio-btn-single">
                                   <input type="radio" name="radio-btn-two" id="radio-btn-two">
                                   <label for="radio-btn-two">Check payments </label>
                               </div>
                               <div class="products-radio-btn-single">
                                   <input type="radio" name="radio-btn-three" id="radio-btn-three">
                                   <label for="radio-btn-three">Cash on Delivery</label>
                               </div>
                           </div>
                           <button type="submit" class="pink-btn">Place Order</button>
                        </div>
                    </div>
                </div>
            </div>
            </form>
        </div>

@endsection
