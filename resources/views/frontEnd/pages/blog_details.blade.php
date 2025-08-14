@extends('frontEnd.layouts.master')

@section('title', 'Blog Details')

@section('content')
<div class="page-title-area black-overlay text-center">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="page-title-inner">
                                <div class="page-title-inner-table-cell">
                                    <h1>Blog details</h1>
                                    <div class="page-title-menu">
                                        <ul>
                                            <li><a href="{{route('index')}}">Home</a></li>
                                            <li><a href="#">Blog Details</a></li>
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
        <!--blog-details-page-area start -->
        <div class="blog-details-page-area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-8">
                        <div class="blog-sidebar-right-post">
                            <div class="single-blog-mediun-grid">
                                <div class="blog-medium-grid-img blog-medium-grid-img2"></div>
                                <div class="blog-medium-grid-text">
                                    <div class="blog-post-title-text">
                                        <h3>Thailand Special Places of 2017</h3>
                                    </div>
                                    <div class="blog-medium-grid-info">
                                        <a href="#"><i class="zmdi zmdi-calendar-note"></i> 28, December 2017</a>
                                        <a href="#"><i class="zmdi zmdi-account"></i>Mashok Khan</a>
                                    </div>
                                    <div class="blog-box-content-text">
                                        <p>Unfortunate intersection of comedy, dinner and a kitchen bench. Veep star Julia Louis-Dreyfus responded to
BuzzFeed journalist Mark Di Stefano’s tweet about the report: I mean, c’mon, I’m actually having a hard time
believing it. But the real question is  what episode? Perrett later told BuzzFeed .</p>
                                        <p>Intersection of comedy dinner and a kitchen bench. Veep star Julia Louis-Dreyfus responded to BuzzFeed jou
rnalist Mark Di Stefano’s tweet about the report: I mean, c’mon, I’m actually having a hard time believing it.
But the real question is  what episode Perrett later told BuzzFeed News the scene that induced the laughter
that led to choking was one in the first episode of the new season in whichn the ground.</p>
                                        <p>Chinese state media captured the severity of the city’s latest air pollution crisis which local authorities blamd
largely on sand that winds had blown in from Mongolia and the Chinese province of Inner Mongolia The Chin
ese magazine Caixin warned readers that high concentrations of particulates such as PM10 and PM2.5 had
been linked to lung cancer and strokes. Li, the Greenpeace activist,</p>
                                    </div>
                                </div>
                            </div>
                            <div class="blog-details-tag-line">
                                <span><i class="zmdi zmdi-label"></i>Posted In : </span>
                                <a href="#">Flights</a>
                                <a href="#">Travelling</a>
                                <a href="#">Dreams</a>
                                <a href="#">Package</a>
                                <a href="#">Adventure</a>
                            </div>
                            <div class="blog-details-socials-line">
                                <span><i class="zmdi zmdi-share"></i>Shares : </span>
                                <a href="#"><i class="zmdi zmdi-facebook"></i></a>
                                <a href="#"><i class="zmdi zmdi-twitter"></i></a>
                                <a href="#"><i class="zmdi zmdi-instagram"></i></a>
                                <a href="#"><i class="zmdi zmdi-google-plus"></i></a>
                            </div>
                            <div class="blog-details-comments padding-top">
                                <div class="blog-single-comment-item">
                                    <div class="blog-single-comment-image blog-single-comment-image1"></div>
                                    <div class="blog-single-comment-text">
                                        <h6>Mashok khan</h6>
                                        <span class="blog-single-comment-date">17, May 2017</span>
                                        <p>Significant slowdown in the rate of air quality improvement as a result of the ramping up of
industrial activity around Beijing Li claimed Last December tens . </p>
                                        <a href="#" class="blog-reply-btn"><i class="zmdi zmdi-mail-reply"></i> Reply</a>
                                    </div>
                                </div>
                                <div class="blog-single-comment-item blog-single-reply-item">
                                    <div class="blog-single-comment-image blog-single-comment-image2"></div>
                                    <div class="blog-single-comment-text">
                                        <h6>Mashok khan</h6>
                                        <span class="blog-single-comment-date">17, May 2017</span>
                                        <p>Significant slowdown in the rate of air quality improvement as a result of the ramping up of
industrial activity around Beijing Li claimed Last December tens . </p>
                                        <a href="#" class="blog-reply-btn"><i class="zmdi zmdi-mail-reply"></i> Reply</a>
                                    </div>
                                </div>
                                <div class="blog-single-comment-item">
                                    <div class="blog-single-comment-image blog-single-comment-image3"></div>
                                    <div class="blog-single-comment-text">
                                        <h6>Mashok khan</h6>
                                        <span class="blog-single-comment-date">17, May 2017</span>
                                        <p>Significant slowdown in the rate of air quality improvement as a result of the ramping up of
industrial activity around Beijing Li claimed Last December tens . </p>
                                        <a href="#" class="blog-reply-btn"><i class="zmdi zmdi-mail-reply"></i> Reply</a>
                                    </div>
                                </div>
                            </div>
                            <div class="leave-a-comment-form">
                                <h4>Leave a Comment</h4>
                                <form action="https://formspree.io/rabukushia@gmail.com" method="POST">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" name="name" placeholder="Name*" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="email" name="email" placeholder="Email*" required>
                                        </div>
                                    </div>
                                    <textarea name="leave-comment-message" id="leave-comment-message" cols="30" rows="10" placeholder="Comment*"></textarea>
                                    <button type="submit">Submit now</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="blog-sidebar-content">
                            <div class="blog-sidebar-widget">
                                <input type="text" placeholder="Search here">
                                <button type="submit"><i class="zmdi zmdi-search"></i></button>
                            </div>
                            <div class="blog-sidebar-widget recent-post-widget">
                                <h4>Recent Post</h4>
                                <div class="single-recent-post">
                                    <div class="recent-post-img-left recent-post-img-left1"></div>
                                    <div class="single-recent-post-text">
                                        <div class="single-recent-post-info">
                                            <a href="#"><i class="zmdi zmdi-account"></i>April 12,2017</a>
                                            <a href="#"><i class="zmdi zmdi-account"></i>Shamim Sultan</a>
                                        </div>
                                        <div class="single-recent-post-title">
                                            <h6><a href="#">Travel  the world  with a backpack</a></h6>
                                        </div>
                                        <div class="single-recent-post-info">
                                            <a href="#"><i class="zmdi zmdi-account"></i>11 comments</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="single-recent-post">
                                    <div class="recent-post-img-left recent-post-img-left2"></div>
                                    <div class="single-recent-post-text">
                                        <div class="single-recent-post-info">
                                            <a href="#"><i class="zmdi zmdi-account"></i>April 13,2017</a>
                                            <a href="#"><i class="zmdi zmdi-account"></i>Mashok Khan</a>
                                        </div>
                                        <div class="single-recent-post-title">
                                            <h6><a href="#">Introducing this amazing city</a></h6>
                                        </div>
                                        <div class="single-recent-post-info">
                                            <a href="#"><i class="zmdi zmdi-account"></i>12 comments</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="single-recent-post">
                                    <div class="recent-post-img-left recent-post-img-left3"></div>
                                    <div class="single-recent-post-text">
                                        <div class="single-recent-post-info">
                                            <a href="#"><i class="zmdi zmdi-account"></i>April 14,2017</a>
                                            <a href="#"><i class="zmdi zmdi-account"></i>Mashok Khan</a>
                                        </div>
                                        <div class="single-recent-post-title">
                                            <h6><a href="#">Pityful a rethoric question ran</a></h6>
                                        </div>
                                        <div class="single-recent-post-info">
                                            <a href="#"><i class="zmdi zmdi-account"></i>15 comments</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="blog-sidebar-widget blog-categories">
                                <h4>Categories</h4>
                                <ul>
                                    <li>Adventure <span>03</span></li>
                                    <li>Discover <span>08</span></li>
                                    <li>Explore <span>11</span></li>
                                    <li>Travel <span>13</span></li>
                                </ul>
                            </div>
                            <div class="blog-sidebar-widget blog-tags">
                                <h4>Popular tags</h4>
                                <a href="#">Flights</a>
                                <a href="#">Travelling</a>
                                <a href="#">Dream</a>
                                <a href="#">Package</a>
                                <a href="#">Adventure</a>
                                <a href="#">Tourism</a>
                            </div>
                            <div class="blog-sidebar-widget blog-widget-socials">
                               <h4>Socials</h4>
                                <a href="#"><i class="zmdi zmdi-facebook"></i></a>
                                <a href="#"><i class="zmdi zmdi-twitter"></i></a>
                                <a href="#"><i class="zmdi zmdi-instagram"></i></a>
                                <a href="#"><i class="zmdi zmdi-google-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection
