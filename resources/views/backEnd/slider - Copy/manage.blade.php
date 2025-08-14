@extends('backEnd.layouts.master')

@section('title', 'Manage')

@section('content')
  <div class="right_col" role="main">
    <div class="col-md-12 col-sm-12  ">
        <div class="x_panel">
            <div class="x_title">
                <h2>Slider Manage</h2>
                <div class= "pull-right">
                    <a href="{{route('admin.dashboard')}}" class="btn-sm btn-dark text-white">Back</a>
                    <a href="{{route('slider.create')}}" class="btn-sm btn-info text-white">Create</a>
                </div>
                <div class="clearfix"></div>
            </div>

            <div class="x_content">

                {{-- <p>Add class <code>bulk_action</code> to table for bulk actions options on row select</p> --}}

                <div class="table-responsive">
                    <table class="table table-striped jambo_table bulk_action">
                        <thead>
                            <tr class="headings">
                                {{-- <th>
                                    <input type="checkbox" id="check-all" class="flat">
                                </th> --}}
                                <th class="column-title" >Id </th>
                                <th class="column-title" style="width: 15%;">Title</th>
                                <th class="column-title" style="width: 30%;">Description</th>
                                <th class="column-title">Status</th>
                                <th class="column-title">Image</th>
                                <th class="column-title no-link last" style="width: 20%;">Action</th>
                                {{-- <th class="bulk-actions" colspan="7">
                                    <a class="antoo" style="color:#fff; font-weight:500;">Bulk Actions ( <span
                                        class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                                    </th> --}}
                                </tr>
                            </thead>

                            @foreach ($sliders as $slider)
                        <tbody>
                            <tr class="even pointer">
                                <td class="text-center align-middle ">{{$slider->id}}</td>
                                <td class="text-center align-middle ">{{$slider->title}}</td>
                                <td class="text-center align-middle ">{{$slider->description}}</td>
                                <td class="text-center align-middle ">{{$slider->status}}</td>
                                <td class="text-center align-middle">
                                    @if ($slider->image)
                                    <img src="{{asset('storage/' . $slider->image)}}" alt="Image" height="80px" width="160px"/>
                                    @else
                                        <h2>No Image Found</h2>
                                    @endif
                                </td>
                                <td class="text-center align-middle ">
                                    <a class="btn-sm btn-dark text-white" disabled>Draft</a>
                                    <a href="{{route('slider.edit', $slider->id)}}" class="btn-sm btn-info text-white">Edit</a>
                                    <a href="{{route('slider.delete', $slider->id)}}" class="btn-sm btn-danger text-white">Delete</a>
                                </td>
                            </tr>
                        </tbody>
                        @endforeach
                    </table>
                </div>


            </div>
        </div>
     </div>
  </div>


@endsection
