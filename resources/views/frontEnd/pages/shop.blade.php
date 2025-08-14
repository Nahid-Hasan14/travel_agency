@extends('frontEnd.layouts.master')

@section('title', 'Shop Page')

@section('content')
<div class="page-title-area black-overlay text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="page-title-inner">
                                <div class="page-title-inner-table-cell">
                                    <h1>Shop</h1>
                                    <div class="page-title-menu">
                                        <ul>
                                            <li><a href="{{route('index')}}">Home</a></li>
                                            <li><a href="#">Shop</a></li>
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
        <!--shop-page-content-area start -->
        <div class="shop-page-content-area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-sm-6">
                        <div class="single-shop-product">
                            <div class="shop-product-image shop-product-image-1"></div>
                            <div class="shop-item-text">
                                <h3>Compact Shelter</h3>
                                <div class="shop-rating-stars">
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                </div>
                                <h4>$90.00</h4>
                                <a href="#" class="pink-btn">Add to cart</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="single-shop-product">
                            <div class="shop-product-image shop-product-image-2"></div>
                            <div class="shop-item-text">
                                <h3>Camera journey</h3>
                                <div class="shop-rating-stars">
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                </div>
                                <h4>$100.00</h4>
                                <a href="#" class="pink-btn">Add to cart</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="single-shop-product">
                            <div class="shop-product-image shop-product-image-3"></div>
                            <div class="shop-item-text">
                                <h3>Tourist Backpack</h3>
                                <div class="shop-rating-stars">
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                </div>
                                <h4>$65.00</h4>
                                <a href="#" class="pink-btn">Add to cart</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="single-shop-product">
                            <div class="shop-product-image shop-product-image-4"></div>
                            <div class="shop-item-text">
                                <h3>Safety Set</h3>
                                <div class="shop-rating-stars">
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                </div>
                                <h4>$130.00</h4>
                                <a href="#" class="pink-btn">Add to cart</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="single-shop-product">
                            <div class="shop-product-image shop-product-image-5"></div>
                            <div class="shop-item-text">
                                <h3>Snorkel</h3>
                                <div class="shop-rating-stars">
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                </div>
                                <h4>$45.00</h4>
                                <a href="#" class="pink-btn">Add to cart</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="single-shop-product">
                            <div class="shop-product-image shop-product-image-6"></div>
                            <div class="shop-item-text">
                                <h3>Flash Light</h3>
                                <div class="shop-rating-stars">
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                </div>
                                <h4>$25.00</h4>
                                <a href="#" class="pink-btn">Add to cart</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="single-shop-product">
                            <div class="shop-product-image shop-product-image-7"></div>
                            <div class="shop-item-text">
                                <h3>Beach Shoe</h3>
                                <div class="shop-rating-stars">
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                </div>
                                <h4>$13.00</h4>
                                <a href="#" class="pink-btn">Add to cart</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="single-shop-product">
                            <div class="shop-product-image shop-product-image-8"></div>
                            <div class="shop-item-text">
                                <h3>Sleeping bag</h3>
                                <div class="shop-rating-stars">
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                </div>
                                <h4>$120.00</h4>
                                <a href="#" class="pink-btn">Add to cart</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="single-shop-product">
                            <div class="shop-product-image shop-product-image-9"></div>
                            <div class="shop-item-text">
                                <h3>Beach Bagr</h3>
                                <div class="shop-rating-stars">
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                </div>
                                <h4>$45.00</h4>
                                <a href="#" class="pink-btn">Add to cart</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection
