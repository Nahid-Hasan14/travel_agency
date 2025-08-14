<?php

namespace App\Http\Controllers\backEnd;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
     public function manage(){
        $sliders = Slider::all();
        // dd($sliders);
        return view('backEnd.slider.manage', compact('sliders'));
    }

    public function create(){
        return view('backEnd.slider.create');
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status'=>'required | string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);


        $slider = new Slider();
        $slider->title = $request->title;
        $slider->description = $request->description;
        $slider->status = $request->status;
        //image insert in db
        if($request->hasFile('image')){
            $image = $request->file('image');
            $path = $image->storeAs('sliders', $image->getClientOriginalName(), 'public');
            $slider->image = $path;
        }
        $slider->save();

        return redirect()->route('slider.manage')->with('success', 'Slider create successfully');
    }

     public function edit($id){
        $slider = Slider::find($id);
        // dd($slider);
        return view('backEnd.slider.edit', compact('slider'));
    }


     public function update(Request $request, $id){
        $slider = Slider::find($id);

         $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status'=>'required | string',
            'image' => 'null|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $slider->title = $request->title;
        $slider->description = $request->description;
        $slider->status = $request->status;
        //image insert in db
        if($request->hasFile('image')){
            //delete old image
            if($slider->image && file_exists(storage_path('app/public/' . $slider->image))){
                unlink(storage_path('app/public/' . $slider->image));
            }
            $image = $request->file('image');
            $path = $image->storeAs('sliders', $image->getClientOriginalName(), 'public');
            $slider->image = $path;
        }
        $slider->update();
        return redirect()->route('slider.manage');
    }

     public function delete($id){
        $slider = Slider::find($id);
        $slider->delete();
        return redirect()->route('slider.manage');
    }
}
