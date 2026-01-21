<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\Item;
use App\Helpers\helper;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;

class SliderController extends Controller
{
    public function index()
    {
        $getslider = Slider::orderBy('reorder_id')->get();
        return view('admin.slider.slider', compact('getslider'));
    }
    public function list()
    {
        $getslider = Slider::orderBy('reorder_id')->get();
        return view('admin.slider.slidertable', compact('getslider'));
    }
    public function add()
    {
        $getitem = Item::where('item_status', '1')->where('is_deleted', '2')->orderBy('reorder_id')->get();
        $getcategory = Category::where('is_available', '1')->where('is_deleted', '2')->orderBy('reorder_id')->get();
        return view('admin.slider.add', compact('getitem', 'getcategory'));
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'image|max:' . helper::imagesize() . '|' . helper::imageext(),
        ], [
            'image.max' => trans('messages.image_size_message'),
        ]);
        if ($validator->fails()) {
            return redirect()->back()->with('error', trans('messages.image_size_message') . ' ' . helper::appdata('')->image_size . ' ' . 'MB');
        } else {

            $image = 'slider-' . uniqid() . '.' . $request->image->getClientOriginalExtension();
            $request->image->move(env('ASSETSPATHURL') . 'admin-assets/images/slider', $image);
            $slider = new Slider;
            $slider->image = $image;
            $slider->title = $request->title;
            $slider->link_text = $request->link_text;
            $slider->description = $request->description;
            if ($request->type == "1") {
                $slider->type = $request->type;
                $slider->item_id = 0;
                $slider->cat_id = $request->cat_id;
                $slider->custom_link = "";
            } else if ($request->type == "2") {
                $slider->type = $request->type;
                $slider->cat_id = 0;
                $slider->item_id = $request->item_id;
                $slider->custom_link = "";
            } else if ($request->type == "3") {
                $slider->cat_id = 0;
                $slider->item_id = 0;
                $slider->type = $request->type;
                $slider->custom_link = $request->custom_link;
            } else {
                $slider->cat_id = 0;
                $slider->item_id = 0;
                $slider->type = "";
                $slider->custom_link = "";
            }
            $slider->is_available = 1;
            $slider->save();
            return redirect('admin/slider')->with('success', trans('messages.success'));
        }
    }
    public function show(Request $request)
    {
        $getslider = Slider::find($request->id);
        $getitem = Item::where('item_status', '1')->where('is_deleted', '2')->orderBy('reorder_id')->get();
        $getcategory = Category::where('is_available', '1')->where('is_deleted', '2')->orderBy('reorder_id')->get();
        return view('admin.slider.edit', compact('getslider', 'getitem', 'getcategory'));
    }
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'image|max:' . helper::imagesize() . '|' . helper::imageext(),
        ], [
            'image.max' => trans('messages.image_size_message'),
        ]);
        if ($validator->fails()) {
            return redirect()->back()->with('error', trans('messages.image_size_message') . ' ' . helper::appdata('')->image_size . ' ' . 'MB');
        } else {
            $slider = Slider::find($request->id);
            if ($request->file('image') != "") {
                $validator = Validator::make(
                    $request->all(),
                    ['image' => 'image|mimes:jpeg,png,jpg',],
                    [
                        "image.image" => trans('messages.enter_image_file'),
                        "image.mimes" => trans('messages.valid_image'),
                    ]
                );
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput();
                } else {
                    $image = 'slider-' . uniqid() . '.' . $request->image->getClientOriginalExtension();
                    $request->image->move(env('ASSETSPATHURL') . 'admin-assets/images/slider', $image);
                    $slider->image = $image;
                    $slider->save();
                }
            }
            $slider->title = $request->title;
            $slider->link_text = $request->link_text;
            $slider->description = $request->description;
            if ($request->type == "1") {
                $slider->type = $request->type;
                $slider->item_id = 0;
                $slider->cat_id = $request->cat_id;
                $slider->custom_link = "";
            } else if ($request->type == "2") {
                $slider->type = $request->type;
                $slider->cat_id = 0;
                $slider->item_id = $request->item_id;
                $slider->custom_link = "";
            } else if ($request->type == "3") {
                $slider->cat_id = 0;
                $slider->item_id = 0;
                $slider->type = $request->type;
                $slider->custom_link = $request->custom_link;
            } else {
                $slider->cat_id = 0;
                $slider->item_id = 0;
                $slider->type = "";
                $slider->custom_link = "";
            }
            $slider->save();
            return redirect('admin/slider')->with('success', trans('messages.success'));
        }
    }
    public function status(Request $request)
    {
        $checkslider = Slider::where('id', $request->id)->update(['is_available' => $request->status]);
        if ($checkslider) {
            return 1;
        } else {
            return 0;
        }
    }
    public function destroy(Request $request)
    {
        $checkslider = Slider::where('id', $request->id)->first();
        $deleteslider = Slider::where('id', $request->id)->delete();
        if ($deleteslider) {
            if (file_exists(env('ASSETSPATHURL') . 'admin-assets/images/slider/' . $checkslider->image)) {
                unlink(env('ASSETSPATHURL') . 'admin-assets/images/slider/' . $checkslider->image);
            }
            return 1;
        } else {
            return 0;
        }
    }
    public function reorder_slider(Request $request)
    {

        $getcategory = Slider::all();

        foreach ($getcategory as $slider) {
            foreach ($request->order as $order) {

                $ct = Slider::where('id', $order['id'])->first();
                $ct->reorder_id = $order['position'];
                $ct->save();
            }
        }
        return response()->json(['status' => 1, 'msg' => 'Update Successfully!!'], 200);
    }
}
