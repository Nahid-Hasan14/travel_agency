@extends('backEnd.layouts.master')

@section('title', 'slider')

@section('content')
    <div class="right_col" role="main">
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12 ">
                <form action="{{ route('slider.update', $slider->id) }}" method="POST" enctype="multipart/form-data"
                    id="demo-form2" data-parsley-validate class="form-horizontal form-label-left">
                    @csrf
                <div class="dashboard_graph">
                <div class="row">
                    <div class="col-md-9 col-sm-9">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2>Edit Slider</h2>
                                <a href="{{route('slider.manage')}}" class="btn-sm pull-right btn-info text-white">Manage</a>
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                <br />

                                    <div class="item form-group">
                                        <div class="col-md-12 col-sm-12">
                                            <label class="col-form-label" for="description">Title<span class="required">*</span></label>
                                            <input type="text" value="{{$slider->title}}" name="title" id="name" placeholder="Write youre slider title" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="item form-group">
                                        <div class="col-md-12 col-sm-12 ">
                                            <label class="col-form-label" for="last-name">Description<span class="required">*</span> </label>
                                            <textarea type="text" name="description" placeholder="Write your slider description" id="description" rows="8" class="form-control" required>{{$slider->description}}</textarea>
                                        </div>
                                    </div>
                                    <div class="item form-group">
                                        <div class="col-md-12 col-sm-12 ">
                                            <label class="col-form-label" for="last-name">Image </label>
                                            <img src="{{asset('storage/' . $slider->image)}}" alt="Image" height="200px" width="400px"/>
                                        </div>
                                    </div>
                                    <div class="item form-group">
                                        <div class="col-md-12 col-sm-12 ">
                                            <label class="col-form-label">Slider Image <span class="required">*</span>
                                            </label>
                                            <input type="file" name="image" id="image" class="date-picker form-control" required>
                                        </div>
                                    </div>
                                    <div class="ln_solid"></div>
                                    <div class="item form-group">
                                        <div class="col-md-8 col-sm-8">
                                            <a href="{{route("slider.manage")}}" class="btn btn-primary text-white" type="button">Back</a>
                                            <button type="submit" class="btn btn-success text-white">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-3 bg-white">
                            <div class="x_panel">
                                <div class="x_title">
                                    <h2>Lengues</h2>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="x_content">
                                    <div class="col-md-12 col-sm-12">
                                        <select name="language" class="form-control" required>
                                            <option value="english">English</option>
                                            <option value="bangla">Bangla</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="x_panel">
                                <div class="x_title">
                                    <h2>Status</h2>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="x_content">
                                    <div class="col-md-12 col-sm-12">
                                        <label><input type="radio" name="status" value="public" required/> Public</label>
                                    </div>
                                    <div class="col-md-12 col-sm-12">
                                        <label><input type="radio" name="status" value="draft"/> Draft</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>

@endsection
