<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Menu;
use App\Models\MainmenuFeature;
use Exception;
use Carbon\Carbon;
use Intervention\Image\Facades\Image;
use App\Models\Slider;
use App\Models\SliderList;

class MainmenupageController extends Controller
{
    public function index()
    {
        $webHoastingAllMenu = Http::post(env('MENU_API') . '/api/allmenu', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
        ]);
        $menudata = json_decode($webHoastingAllMenu);
        return view('admin.mainmenu.mainmanu-list', ['menu' => $menudata->menu]);
    }
    function edit($slug)
    {
        $single = Menu::where('slug', $slug)->first();
        return view('admin.mainmenu.mainmanu-edit', [
            'slug' => $slug,
            'single' => $single
        ]);
    }
    // function CardAdd($request, $type)
    // {
    //     if ($request->cid == "0") {

    //         $rec = new MainmenuFeature();
    //         $rec->title = $request->title;
    //         $rec->orange_title = $request->orange_title;
    //         $rec->desc = $request->desc;
    //         $rec->icon = $request->icon;
    //         $rec->link = $request->link;
    //         $rec->keyword = $request->keyword;
    //         $rec->feature_type = $type;
    //         $rec->slug = $request->slug;
    //         $rec->status = 1;
    //         // $rec->pic = $request->pic;
    //         if ($request->hasFile('pic')) {
    //             $img = $request->file('pic');
    //             $newImageName = $img->getClientOriginalName();

    //             //add timestamp to stop duplication
    //             $filename =  Carbon::now()->timestamp . '_' . $newImageName;
    //             $filename = preg_replace('/\s+/', '', $filename);
    //             $image_resize = Image::make($img->getRealPath());

    //             // $image_resize->resize(790, 690);

    //             $image_resize->save(public_path('web/images/') . $filename);
    //             $rec->pic = $filename;
    //             $rec->save();
    //         }
    //         $rec->save();
    //         return $rec;
    //     } else {
    //         $rec = MainmenuFeature::find($request->cid);

    //         $rec->title = $request->title;
    //         $rec->orange_title = $request->orange_title;
    //         $rec->desc = $request->desc;
    //         $rec->icon = $request->icon;
    //         $rec->link = $request->link;
    //         $rec->keyword = $request->keyword;
    //         $rec->feature_type = $type;
    //         $rec->slug = $request->slug;
    //         $rec->status = 1;
    //         // $rec->pic = $request->pic;
    //         if ($request->hasFile('pic')) {
    //             $img = $request->file('pic');
    //             $newImageName = $img->getClientOriginalName();

    //             //add timestamp to stop duplication
    //             $filename =  Carbon::now()->timestamp . '_' . $newImageName;
    //             $filename = preg_replace('/\s+/', '', $filename);
    //             $image_resize = Image::make($img->getRealPath());

    //             // $image_resize->resize(790, 690);

    //             $image_resize->save(public_path('web/images/') . $filename);
    //             $rec->pic = $filename;
    //             $rec->save();
    //         }
    //         $rec->save();
    //         return $rec;
    //     }
    // }
    function CardAdd($request, $type)
    {
        if ($request->cid == "0") {

            $rec = new MainmenuFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            // $rec->pic = $request->pic;
            if ($request->hasFile('pic')) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();

                //add timestamp to stop duplication
                $filename = Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());

                // $image_resize->resize(790, 690);

                $image_resize->save(public_path('web/images/') . $filename);
                $rec->pic = $filename;
                $rec->save();

                // dd($newImageName);
            }
            $rec->save();
            return $rec;
        } else {
            $rec = MainmenuFeature::find($request->cid);

            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            // $rec->pic = $request->pic;
            if ($request->hasFile('pic')) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();

                //add timestamp to stop duplication
                $filename = Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());

                // $image_resize->resize(790, 690);

                $image_resize->save(public_path('web/images/') . $filename);
                $rec->pic = $filename;
                $rec->save();
            }
            $rec->save();
            return $rec;
        }
    }

    function ImageCardAdd($request, $type)
    {
        if ($request->cid == "0") {
            try {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename = Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/start/'), $filename);

                $rec = new MainmenuFeature();
                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->link = $request->link;
                $rec->link_one = $request->link_one;
                $rec->icon = $request->icon;
                $rec->pic = $filename;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();

                return $rec;
            } catch (Exception $err) {
                session()->put('info', 'Error in image upload');
            }
        } else {

            $rec = MainmenuFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename = Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/start/'), $filename);

                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->icon = $request->icon;
                $rec->link = $request->link;
                $rec->link_one = $request->link_one;
                $rec->pic = $filename;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
                return $rec;
            } else {
                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->link = $request->link;
                $rec->link_one = $request->link_one;
                $rec->icon = $request->icon;
                $img = $request->old_pic;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
                return $rec;
            }
        }
    }
    function add_seo_card(Request $request)
    {
        // dd($request->all());
        $data = $this->CardAdd($request, 'SEO');
        return response()->json(['success' => true, 'message' => 'SEO card added successfully', 'data' => $data]);
    }
    function FeatureDelete($id, $slug)
    {
        MainmenuFeature::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'Data deleted successfully']);
    }
    //sliders
    function addSlider(Request $request)
    {
        // dd($request->all());
        if ($request->cid == "0") {
            try {
                if ($request->title == null && $request->subtitle == null && $request->link == null) {
                    session()->put('question', 'Atleast Add Some Info to Slider');
                    // return redirect('admin/webhosting/edit/' . $request->slug);
                }
                if (!empty($request->pic)) {
                    $img = $request->pic;
                    $newImageName = $img->getClientOriginalName();

                    //add timestamp to stop duplication
                    $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                    $filename = preg_replace('/\s+/', '', $filename);
                    $image_resize = Image::make($img->getRealPath());

                    // $image_resize->resize(790, 690);

                    $image_resize->save(public_path('web/images/slider/') . $filename);
                }
                if (!empty($request->slider_bg)) {
                    $img = $request->slider_bg;
                    $newImageName = $img->getClientOriginalName();

                    //add timestamp to stop duplication
                    $filenamebg =  Carbon::now()->timestamp . '_' . $newImageName;
                    $filenamebg = preg_replace('/\s+/', '', $filenamebg);
                    $image_resize = Image::make($img->getRealPath());
                    $image_resize->save(public_path('web/images/slider/') . $filenamebg);
                }
                $rec = new Slider();
                $rec->title = ucfirst($request->title);
                $rec->subtitle = strtolower($request->subtitle);
                $rec->link = $request->link;
                $rec->pic = empty($request->pic) == true ? null :  $filename;
                $rec->slider_bg = empty($request->slider_bg) == true ? null :  $filenamebg;
                $rec->bg_color = $request->bg_color;
                $rec->menu_type = 'MAIN';
                $rec->slug = $request->slug;
                $rec->text_position = $request->text_position;
                $rec->title_color = $request->title_color;
                $rec->sub_title_color = $request->sub_title_color;
                $rec->list_color = $request->list_color;
                $rec->column_number = $request->column_number;
                $rec->btn_clr = $request->button_color;
                $rec->btn_text_clr = $request->button_text_color;
                $rec->save();
                return response()->json(['success'=>true, 'message' => 'Slider Added Successfully' , 'data'=> $rec]);
            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
                // return redirect('admin/webhosting/edit/' . $request->slug);
            }
        } else {
            $rec = Slider::find($request->cid);
            $rec->title = ucfirst($request->title);
            $rec->subtitle = strtolower($request->subtitle);
            $rec->link = $request->link;
            $rec->bg_color = $request->bg_color;
            $rec->menu_type = 'MAIN';
            $rec->slug = $request->slug;
            $rec->text_position = $request->text_position;
            $rec->title_color = $request->title_color;
            $rec->sub_title_color = $request->sub_title_color;
            $rec->list_color = $request->list_color;
            $rec->column_number = $request->column_number;
            $rec->btn_clr = $request->button_color;
            $rec->btn_text_clr = $request->button_text_color;
            if (!empty($request->pic)) {
                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());
                $image_resize->save(public_path('web/images/slider/') . $filename);
                $rec->pic = $filename;
            }
            else {
                $rec->pic = $request->old_pic;
            }
            if (!empty($request->slider_bg)) {
                $img = $request->slider_bg;
                $newImageName = $img->getClientOriginalName();
                $filenamebg =  Carbon::now()->timestamp . '_' . $newImageName;
                $filenamebg = preg_replace('/\s+/', '', $filenamebg);
                $image_resize = Image::make($img->getRealPath());
                $image_resize->save(public_path('web/images/slider/') . $filenamebg);
                $rec->slider_bg = $filenamebg;
            } 
            else {
                $rec->slider_bg = $request->old_slider_bg;
            }
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Slider update Successfully' , 'data'=> $rec]);
        }
    }
    function add_slider_card_list(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new SliderList();
            $rec->title_id = $request->card_id;
            $rec->list = $request->list;
            $rec->slug = $request->slug;
            $rec->save();
            // session()->put('success', 'Added');
            // return redirect('admin/homepage/edit/');
            return response()->json(['success' => true, 'message' => 'Added successfully', 'data' => $rec]);
        } else {
            $rec = SliderList::find($request->cid);
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->slug = $request->slug;
            $rec->save();
            session()->put('success', 'Update');
            return response()->json(['success' => true, 'message' => 'Added successfully', 'data' => $rec]);
        }
    }
    function delete_slider($id, $slug)
    {
        $data = Slider::find($id);
        if ($data) {
            SliderList::where('title_id', $id)->delete();
            Slider::find($id)->delete();
            if ($data->pic !== null) {
                unlink('web/images/slider/' . $data->pic);
            }
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success' => true, 'message' => 'Slider deleted successfully']);
    }
    function add_webhosting_card(Request $request)
    {
        $existingRecord = MainmenuFeature::where('feature_type', 'WEBHOSTING')->where('slug', $request->slug)->first();

        if ($existingRecord) {
            // Update existing record
            $existingRecord->title = $request->title;
            $existingRecord->orange_title = $request->orange_title;
            $existingRecord->desc = $request->desc;
            $existingRecord->icon = $request->icon;
            $existingRecord->link = $request->link;
            $existingRecord->keyword = $request->keyword;
            $existingRecord->status = 1;
            $existingRecord->save();

            return response()->json(['success' => true, 'message' => 'Data updated successfully']);
        } else {
            // Create new record
            $rec = new MainmenuFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->feature_type = 'WEBHOSTING';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();

            return response()->json(['success' => true, 'message' => 'New data created successfully']);
        }
    }
    function update_about_heading(Request $request)
    {
        $existingRecord = MainmenuFeature::where('feature_type', 'ABOUT')->where('slug', $request->slug)->first();

        if ($existingRecord) {
            // Update existing record
            $existingRecord->heading = $request->heading;
            $existingRecord->save();

            return response()->json(['success' => true, 'message' => 'Data updated successfully']);
        } else {
            // Create new record
            $rec = new MainmenuFeature();
            $rec->feature_type = 'ABOUT';
            $existingRecord->heading = $request->heading;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();

            return response()->json(['success' => true, 'message' => 'New data created successfully']);
        }
    }
    function update_anytime_heading(Request $request)
    {
        // $existingRecord = MainmenuFeature::where('feature_type', 'ANYTIME')->where('slug', $request->slug)->first();

        // if ($existingRecord) {
        //     // Update existing record
        //     $existingRecord->heading = $request->heading;
        //     $existingRecord->save();

        //     return response()->json(['success'=>true, 'message' => 'Data updated successfully']);
        // } else {
        //     // Create new record
        //     $rec = new MainmenuFeature();
        //     $rec->feature_type = 'ANYTIME';
        //     $existingRecord->heading = $request->heading;
        //     $rec->slug = $request->slug;
        //     $rec->status = 1;
        //     $rec->save();

        //     return response()->json(['success'=>true, 'message' => 'New data created successfully']);
        // }
        $existingRecord = MainmenuFeature::where('feature_type', 'ANYTIME')->where('slug', $request->slug)->first();
        if (!empty($request->pic)) {
            $img = $request->pic;
            $newImageName = $img->getClientOriginalName();
            //add timestamp to stop duplication
            $filename = Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);
            $image_resize = Image::make($img->getRealPath());
            // $image_resize->resize(790, 690);
            $image_resize->save(public_path('web/images/start/') . $filename);
        }
        // dd($existingRecord);
        if ($existingRecord) {
            // Update existing record
            $existingRecord->heading = $request->heading;
            $existingRecord->pic = $filename ?? $existingRecord->pic;
            $existingRecord->save();

            return response()->json(['success' => true, 'message' => 'Data updated successfully', 'data' => $existingRecord]);
        } else {
            // Create new record
            $rec = new MainmenuFeature();
            $rec->pic = $filename ?? '';
            $rec->feature_type = 'ANYTIME';
            $existingRecord->heading = $request->heading;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();

            return response()->json(['success' => true, 'message' => 'New data created successfully', 'data' => $rec]);
        }
    }
    function add_explore_card(Request $request)
    {
        // dd($request->all());
        $existingRecord = MainmenuFeature::where('feature_type', 'EXPLORE')->where('slug', $request->slug)->first();

        if ($existingRecord) {
            // Update existing record
            $existingRecord->title = $request->title;
            $existingRecord->orange_title = $request->orange_title;
            $existingRecord->desc = $request->desc;
            $existingRecord->icon = $request->icon;
            $existingRecord->link = $request->link;
            $existingRecord->keyword = $request->keyword;
            $existingRecord->status = 1;
            $existingRecord->save();

            return response()->json(['success' => true, 'message' => 'Data updated successfully']);
        } else {
            // Create new record
            $rec = new MainmenuFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->feature_type = 'EXPLORE';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();

            return response()->json(['success' => true, 'message' => 'New data created successfully']);
        }
    }
    function add_start_card(Request $request)
    {
        // dd($request->all());
        $existingRecord = MainmenuFeature::where('feature_type', 'START')->where('slug', $request->slug)->first();
        if (!empty($request->pic)) {
            $img = $request->pic;
            $newImageName = $img->getClientOriginalName();
            //add timestamp to stop duplication
            $filename = Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);
            $image_resize = Image::make($img->getRealPath());
            // $image_resize->resize(790, 690);
            $image_resize->save(public_path('web/images/start/') . $filename);
        }
        // dd($existingRecord);
        if ($existingRecord) {
            // Update existing record
            $existingRecord->title = $request->title;
            $existingRecord->orange_title = $request->orange_title;
            $existingRecord->desc = $request->desc;
            $existingRecord->icon = $request->icon;
            $existingRecord->link = $request->link;
            $existingRecord->keyword = $request->keyword;
            $existingRecord->status = 1;
            $existingRecord->pic = $filename ?? $existingRecord->pic;
            $existingRecord->save();

            return response()->json(['success' => true, 'message' => 'Data updated successfully', 'data' => $existingRecord]);
        } else {
            // Create new record
            $rec = new MainmenuFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->pic = $filename ?? '';
            $rec->feature_type = 'START';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();

            return response()->json(['success' => true, 'message' => 'New data created successfully', 'data' => $rec]);
        }
    }
    function add_about_card(Request $request)
    {
        // dd($request->all());
        if ($request->cid == "0") {
            if (!empty($request->pic)) {
                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();
                //add timestamp to stop duplication
                $filename = Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(790, 690);
                $image_resize->save(public_path('web/images/start/') . $filename);
                // Create new record
                $rec = new MainmenuFeature();
                $rec->title = $request->title;
                // $rec->heading = $request->heading;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->icon = $request->icon;
                $rec->link = $request->link;
                $rec->keyword = $request->keyword;
                $rec->pic = $filename ?? '';
                $rec->feature_type = 'ABOUT';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();

                return response()->json(['success' => true, 'message' => 'New data created successfully', 'data' => $rec]);
            }
        } else {

            $rec = MainmenuFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename = Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/start/'), $filename);

                $rec->title = $request->title;
                // $rec->heading = $request->heading;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->icon = $request->icon;
                $rec->link = $request->link;
                $rec->link_one = $request->link_one;
                $rec->pic = $filename;
                $rec->feature_type = 'ABOUT';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
                return response()->json(['success' => true, 'message' => 'New data created successfully', 'data' => $rec]);
            } else {
                $rec->title = $request->title;
                // $rec->heading = $request->heading;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->link = $request->link;
                $rec->link_one = $request->link_one;
                $rec->icon = $request->icon;
                $img = $request->old_pic;
                $rec->slug = $request->slug;
                $rec->feature_type = 'ABOUT';
                $rec->status = 1;
                $rec->save();
                return response()->json(['success' => true, 'message' => 'New data created successfully', 'data' => $rec]);
            }
        }
    }
    function add_anytime_card(Request $request)
    {
        $data = $this->CardAdd($request, 'ANYTIME');
        return response()->json(['success' => true, 'message' => 'What You Get card added successfully', 'data' => $data]);
    }
    function ImageFeatureDelete($id)
    {
        $data = MainmenuFeature::find($id);
        // unlink('web/images/home/'.$data->pic);
        MainmenuFeature::find($id)->delete();
        // session()->put('success', 'Deleted');
        // return redirect('admin/homepage/edit');
        return response()->json(['success' => true, 'message' => 'Card deleted successfully']);
    }

    function add_testimonial_card(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'TESTIM');
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
        return response()->json(['success' => true, 'message' => 'Testimonial card added successfully', 'data' => $data]);
    }

    public function storesectiondataOrder(Request $request)
    {
        //   dd($request->all());
        $position = $request->data_position;
        $i = 1;
        foreach ($position as $k => $v) {
            $section = MainmenuFeature::where('id', $v)->first();
            $section->update([
                'data_position' => $i,
            ]);
            // dd($section);
            $i++;
        }
        // session()->flash('success', 'Section Data Order Updated successfully!');
        // return response()->json([
        //     'success' => 'Section Data  Updated Successfully!',
        //     'title' => 'Section',
        //     'type' => 'update',
        // ]);
    }


    // Add Plan

    function add_plan_card(Request $request)
    {
        // dd($request->all());
        $data = $this->CardAdd($request, 'PLAN');
        return response()->json(['success' => true, 'message' => 'Plan card added successfully', 'data' => $data]);
    }

    function delete_plan($id, $slug)
    {
        MainmenuFeature::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'Plan Data deleted successfully']);
    }

    function delete_benefits($id, $slug)
    {
        MainmenuFeature::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'Plan Data deleted successfully']);
    }





    function add_benefits_card(Request $request)
    {
        // dd($request->all());
        $data = $this->CardAdd($request, 'BENEFITS');
        return response()->json(['success' => true, 'message' => 'Benefits card added successfully', 'data' => $data]);
    }


    function add_domain_list_card(Request $request)
    {
        // dd($request->all());
        $data = $this->CardAdd($request, 'DOMAIN');
        return response()->json(['success' => true, 'message' => 'Domain List card added successfully', 'data' => $data]);
    }

    function delete_domain_list_Card($id, $slug)
    {
        MainmenuFeature::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'Domain List Data deleted successfully']);
    }

    function add_vnet_card(Request $request)
    {
        // dd($request->all());
        $data = $this->CardAdd($request, 'WHYVNET');
        return response()->json(['success' => true, 'message' => 'Card added successfully', 'data' => $data]);
    }

    function delete_vnet_list_Card($id)
    {
        MainmenuFeature::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'Data deleted successfully']);
    }
}
