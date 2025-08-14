@extends('frontEnd.layouts.master')

@section('title', 'Product Details')

@section('content')
 <div class="page-title-area black-overlay text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="page-title-inner">
                                <div class="page-title-inner-table-cell">
                                    <h1>Shop details</h1>
                                    <div class="page-title-menu">
                                        <ul>
                                            <li><a href="{{route('index')}}">Home</a></li>
                                            <li><a href="#">Shop details</a></li>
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
        <!--shop-details-content-area start -->
        <div class="shop-details-content-area section-padding">
            <div class="shop-details-content-top">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="shop-details-gallery owl-carousel">
                                <div class="shop-details-gallery-single" data-dot="<img src='{{asset('frontEnd')}}/img/shop-details-small3.jpg' alt=''>">
                                    <img src="{{asset('frontEnd')}}/img/shop-details-1.jpg" alt="">
                                </div>
                                <div class="shop-details-gallery-single" data-dot="<img src='{{asset('frontEnd')}}/img/shop-details-small2.jpg' alt=''>">
                                    <img src="{{asset('frontEnd')}}/img/shop-details-1.jpg" alt="">
                                </div>
                                <div class="shop-details-gallery-single" data-dot="<img src='{{asset('frontEnd')}}/img/shop-details-small3.jpg' alt=''>">
                                    <img src="{{asset('frontEnd')}}/img/shop-details-1.jpg" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="shop-details-top-right">
                                <h2>Sleeping bag</h2>
                                <div class="shop-rating-stars">
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                    <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                </div>
                                <h4>$90.00</h4>
                                <p>Saturn and its innermost ring on April 26, the first of 22 such encounters before
will plunge into Saturn’s atmosphere in September What Cassini did not detect
were many of the collisions of dust particles hitting the spacecraft as it passed
through the plane of the rings.</p>
                               <p><b>Category: </b>Travel tools</p>

                               <div class="shop-details-form">
                                  <form action="https://formspree.io/your@email.com" method="POST">
                                       <input type="number" name="number" value="1">
                                       <button type="submit" class="pink-btn">Add to cart</button>
                                  </form>
                               </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="shop-details-content-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="shop-details-bottom-menu padding-top">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li role="presentation" class="active"><a href="#description" aria-controls="description" role="tab" data-toggle="tab">Description</a></li>
                                    <li role="presentation"><a href="#reviews" aria-controls="reviews" role="tab" data-toggle="tab">Reviews (2)</a></li>
                                </ul>
                            </div>
                            <div class="tab-content padding-top">
                                <div role="tabpanel" class="tab-pane fade in active" id="description">
                                    <div class="shop-details-comments">
                                        <div class="row">
                                            <div class="col-md-9">
                                                <div class="blog-single-comment-item">
                                                    <div class="blog-single-comment-image blog-single-comment-image1"></div>
                                                    <div class="blog-single-comment-text">
                                                        <h6>Mashok khan <span class="blog-single-comment-date">- 17, May 2017</span></h6>
                                                        <div class="shop-rating-stars">
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                        </div>
                                                        <p>Significant slowdown in the rate of air quality improvement as a result of the ramping up of
                industrial activity around Beijing Li claimed Last December tens . </p>
                                                    </div>
                                                </div>
                                                <div class="blog-single-comment-item blog-single-reply-item">
                                                    <div class="blog-single-comment-image blog-single-comment-image2"></div>
                                                    <div class="blog-single-comment-text">
                                                        <h6>Mashok khan <span class="blog-single-comment-date">- 17, May 2017</span></h6>
                                                        <div class="shop-rating-stars">
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                        </div>
                                                        <p>Significant slowdown in the rate of air quality improvement as a result of the ramping up of
                industrial activity around Beijing Li claimed Last December tens . </p>
                                                    </div>
                                                </div>
                                                <div class="blog-single-comment-item">
                                                    <div class="blog-single-comment-image blog-single-comment-image3"></div>
                                                    <div class="blog-single-comment-text">
                                                        <h6>Mashok khan <span class="blog-single-comment-date">- 17, May 2017</span></h6>
                                                        <div class="shop-rating-stars">
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                            <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                        </div>
                                                        <p>Significant slowdown in the rate of air quality improvement as a result of the ramping up of
                industrial activity around Beijing Li claimed Last December tens . </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="leave-a-comment-form">
                                                    <h4>Add a review</h4>
                                                    <p>Your email address will not be published. Required fields are marked *</p>
                                                    <div class="shop-rating-stars">
                                                        <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                        <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                        <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                        <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                        <a href="#"><i class="zmdi zmdi-star-outline"></i></a>
                                                    </div>
                                                    <form action="https://formspree.io/rabukushia@gmail.com" method="POST">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <input type="text" placeholder="Name*" name="name" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input type="email" placeholder="Email*" name="email" required>
                                                            </div>
                                                        </div>
                                                        <textarea name="leave-comment-message" id="leave-comment-message" cols="30" rows="10" placeholder="Comment*"></textarea>
                                                        <button type="submit">Submit now</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div role="tabpanel" class="tab-pane fade" id="reviews">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. In doloribus facilis eaque ducimus neque quisquam nesciunt fuga laborum et maxime delectus similique aspernatur incidunt, alias, enim totam iure. Illum possimus molestiae ullam eius ipsa. Ab blanditiis temporibus doloribus minima consequuntur, provident hic in aliquid est dicta qui adipisci quod laborum voluptatibus! Maiores veniam, veritatis tempore eum ex quo itaque recusandae! Rem suscipit, delectus debitis. Ipsum ratione saepe mollitia, expedita aperiam iusto consectetur vel omnis tempora? Porro rem repellendus corrupti obcaecati dignissimos totam animi, sequi officia odio esse praesentium facere sed magni quae reiciendis debitis asperiores blanditiis molestiae officiis hic! Beatae.</p>

                                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ducimus, tempora voluptatem voluptate nulla. Sed eum, consequatur culpa voluptatum doloribus, nisi ut commodi assumenda, voluptas animi facilis laudantium illum? Suscipit, ipsum laudantium distinctio atque similique nisi mollitia consectetur fuga ipsam illo beatae dolor itaque aliquam asperiores consequuntur ullam ut odio. Accusamus?</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection
