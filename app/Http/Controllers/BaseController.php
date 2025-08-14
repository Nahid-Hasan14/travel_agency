<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BaseController extends Controller
{
    public function index (){
        return view('frontEnd.index');
    }
    public function contact (){
        return view('frontEnd.pages.contact');
    }
    public function about (){
        return view('frontEnd.pages.about');
    }
    public function login (){
        return view('frontEnd.pages.login');
    }
    public function signup (){
        return view('frontEnd.pages.signup');
    }
    public function tour (){
        return view('frontEnd.pages.tour');
    }
    public function tourDetails (){
        return view('frontEnd.pages.tour_details');
    }
    public function cart (){
        return view('frontEnd.pages.cart');
    }
    public function checkout (){
        return view('frontEnd.pages.checkout');
    }
    public function shop (){
        return view('frontEnd.pages.shop');
    }
    public function product (){
        return view('frontEnd.pages.product_details');
    }
    public function blog (){
        return view('frontEnd.pages.blog');
    }
    public function blogDetails (){
        return view('frontEnd.pages.blog_details');
    }
}
