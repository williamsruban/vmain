<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\Slider;
use App\Models\TechSpec;
use App\Models\TechSpecList;
use Illuminate\Http\Request;
use App\Models\DedicatedFeature;
use Intervention\Image\Facades\Image;
use App\Models\DedicatedSingleContent;
use Illuminate\Support\Facades\Http;
use App\Models\SliderList;

class DedicatedController extends Controller
{
    function index()
    {
        $dedicatedAllSubmenu = Http::post(env('MENU_API').'/api/submenu', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'menu_id' => 6,
        ]);

        $submenudata = json_decode($dedicatedAllSubmenu);
        $submenu = $submenudata->data->submenu;
        return view('admin.dedicated.dedicated-list', ['submenu' => $submenu]);
    }
    function edit($slug)
    {
        $single = DedicatedSingleContent::where('slug', $slug)->first();
        return view('admin.dedicated.dedicated-edit', [
            'slug' => $slug,
            'single' => $single
        ]);
    }
    //GLOBAL Updater
    function updater_Single($title, $request)
    {
        $current_slug = DedicatedSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = DedicatedSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        DedicatedSingleContent::where('id', $get_current_id)->update(array(
            $title => $request->desc,
        ));
    }
    function updater_Single_Title($title, $request)
    {
        $current_slug = DedicatedSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = DedicatedSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        DedicatedSingleContent::where('id', $get_current_id)->update(array(
            $title => $request->title,
        ));
    }
    function ImageAdd($request, $type)
    {
        if ($request->cid == "0") {
            try {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/dedicated/'), $filename);

                $rec = new DedicatedFeature();
                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->link = $request->link;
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
            $rec = DedicatedFeature::find($request->cid);
            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/dedicated/'), $filename);

                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->link = $request->link;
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
                $rec->pic = $request->old_pic;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
                return $rec;
            }
        }
    }
    function CardAdd($request, $type)
    {
        if ($request->cid == "0") {
            $rec = new DedicatedFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->icon = $request->icon;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return $rec;
        } else {
            $rec = DedicatedFeature::find($request->cid);
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->icon = $request->icon;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return $rec;
        }
    }
    function updaterDual($title, $desc,$orange_title, $request)
    {
        // $current_slug = DedicatedSingleContent::where('slug', request('slug'))->first();
        // if ($current_slug === null) {
        //     $current_slug = DedicatedSingleContent::create(['slug' => request('slug')]);
        // }
        // $get_current_id = $current_slug->id;

        // DedicatedSingleContent::where('id', $get_current_id)->update(array(
        //     $title => $request->title,
        //     $desc => $request->desc,
        //     $orange_title => $request->orange_title,
        // ));
        $current_slug = DedicatedSingleContent::where('slug', $request->slug)->first();

        if ($current_slug === null) {
            $current_slug = DedicatedSingleContent::create(['slug' => $request->slug]);
        }
    
        $rec = DedicatedSingleContent::find($current_slug->id);
    
        $rec->$title = $request->title;
        $rec->$orange_title = $request->orange_title;
        $rec->$desc = $request->desc;
    
        $rec->save();
    
        return $rec;
    }
    function FeatureDelete($id , $slug)
    {
        DedicatedFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Data deleted successfully']);
    }
    //GLOBAL UPDATER ENDS
    function AddAbout(Request $request)
    {
        $data = $this->ImageAdd($request, 'ABOUT');
        return response()->json(['success'=>true, 'message' => 'About card added successfully' , 'data'=> $data]);
    }
    function update_price_heading(Request $request)
    {
        $data = $this->updaterDual('price_title', 'price_desc','price_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Price card Updated successfully' , 'data'=> $data]);
    }
    function update_advfeature_heading(Request $request)
    {
        $data = $this->updaterDual('adv_feature_title', 'adv_feature_desc','adv_feature_orange_title',$request);
        return response()->json(['success'=>true, 'message' => 'Advance Feature card Updated successfully' , 'data'=> $data]);
    }
    function update_feature_heading(Request $request)
    {
        $data = $this->updaterDual('feature_title', 'feature_desc','feature_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Feature card Updated successfully' , 'data'=> $data]);
    }
    function update_vnet_heading(Request $request)
    {
        $data = $this->updaterDual('why_vnet_title', 'why_vnet_desc','why_vnet_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Use case card Updated successfully' , 'data'=> $data]);
    }
    function update_addon_heading(Request $request)
    {
        $data = $this->updaterDual('addon_title', 'addon_desc','addon_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Data Security card Updated successfully' , 'data'=> $data]);
    }
    function update_techspec_heading(Request $request)
    {
        $data = $this->updaterDual('tech_spec_title','tech_spec_desc','tech_spec_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Technology Behind card Updated successfully' , 'data'=> $data]);
    }
    function update_anytime_heading(Request $request)
    {
        $data = $this->updaterDual('support_title', 'support_desc','support_orange_title', $request);
        return response()->json(['success'=>true, 'message' => '24*7 card Updated successfully' , 'data'=> $data]);  
    }
    function add_advfeature(Request $request)
    {
        $data = $this->CardAdd($request, 'ADVANCE');
        return response()->json(['success'=>true, 'message' => 'Advance Feature card added successfully' , 'data'=> $data]);
    }
    function add_feature(Request $request)
    {
        $data = $this->CardAdd($request, 'FEATURE');
        return response()->json(['success'=>true, 'message' => 'Feature card added successfully' , 'data'=> $data]);
    }
    function add_vnet_card(Request $request)
    {
        $data = $this->CardAdd($request, 'SUPPORT');
        return response()->json(['success'=>true, 'message' => 'Use Case card added successfully' , 'data'=> $data]);
    }
    function add_addon_card(Request $request)
    {
        $data = $this->CardAdd($request, 'ADDON');
        return response()->json(['success'=>true, 'message' => 'Data Security card added successfully' , 'data'=> $data]);
    }
    function add_techspec_card(Request $request)
    {
        $this->CardAdd($request, 'INCLUDE');
        session()->put('success', 'ADDED ');
        return redirect('admin/dedicated/edit');
    }
    function add_anytime_card(Request $request)
    {
        $data = $this->CardAdd($request, 'ANYTIME');
        return response()->json(['success'=>true, 'message' => '24*7 card added successfully' , 'data'=> $data]);
    }
    // Migration
    function add_dedicated_migration(Request $request)
    {
        $data = $this->ImageAdd($request, 'MIGRATION');
        return response()->json(['success'=>true, 'message' => 'Migration card added successfully' , 'data'=> $data]);
    }
    function delete_dedicated_migration($id , $slug)
    {
        DedicatedFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Migration deleted successfully']);
    }
    function add_seo_card(Request $request)
    {
        $data = $this->CardAdd($request, 'SEO');
        return response()->json(['success'=>true, 'message' => 'SEO card added successfully' , 'data'=> $data]);
    }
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
                $rec->menu_type = 'DEDICATED';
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
            $rec->menu_type = 'DEDICATED';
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
    function delete_slider($id, $slug)
    {
        $data = Slider::find($id);
        if ($data) {
            SliderList::where('title_id', $id)->delete();
            Slider::find($id)->delete();
            if ($data->pic !== null) {
                unlink('web/images/slider/' . $data->pic);
            }
            return response()->json(['success'=>true,'message' => 'Slider deleted successfully']);
        } else {
            session()->put('error', 'Error');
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
            return response()->json(['success'=>true,'message' => 'Slider List Added successfully', 'data'=> $rec]);
        } else {
            $rec = SliderList::find($request->cid);
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->slug =  $request->slug;
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Slider List Updated successfully', 'data'=> $rec]);
        }
    }
    function delete_slider_list($id)
    {
        $fetch = SliderList::find($id);
        if ($fetch) {
            SliderList::where('id', $id)->delete();
            return response()->json(['success' =>true, 'message' => 'Slider List deleted successfully']);
        } else {
            session()->put('error', 'Error');
        }
    }
    // function delete_slider($id , $slug)
    // {
    //     Slider::find($id)->delete();
    //     session()->put('success', 'Deleted');
    //     return redirect('admin/dedicated/edit/' . $slug);
    // }
    function add_technical_card(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new TechSpec();
            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->menu_type = 'DEDICATED';
            $rec->slug = $request->slug;
            $rec->save();

            return response()->json(['success'=>true, 'message' => 'Technology Behind data Added Successfully' , 'data'=> $rec]);
        } else {
            $rec = TechSpec::find($request->cid);
            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->menu_type = 'DEDICATED';
            $rec->slug = $request->slug;
            $rec->save();

            return response()->json(['success'=>true, 'message' => 'Technology Behind data Updated Successfully' , 'data'=> $rec]);
        }
    }
    function add_technical_card_list(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new TechSpecList();
            $rec->title_id = $request->card_id;
            $rec->list = $request->list;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Technology Behind List Added Successfully' , 'data'=> $rec]);
        } else {
            $rec = TechSpecList::find($request->cid);
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Technology Behind List Updated Successfully' , 'data'=> $rec]);
        }
    }
    function delete_tech($id, $slug)
    {
        $fetch = TechSpec::find($id);
        if ($fetch) {
            TechSpecList::where('title_id', $id)->delete();
            TechSpec::find($id)->delete();
            return response()->json(['success' =>true, 'message' => 'Technology Behind data deleted successfully']);
        } else {
            session()->put('error', 'Error');
        }
    }
    function delete_tech_list($id , $slug)
    {
        $fetch = TechSpecList::find($id);
        if ($fetch) {
            TechSpecList::where('id', $id)->delete();
            return response()->json(['success' =>true, 'message' => 'Technology Behind List deleted successfully']);
        } else {
            session()->put('error', 'Error');
        }
    }

    // all section data darg and drop
    public function storesectiondataOrder(Request $request)
    {
    //   dd($request->all());
        $position = $request->data_position;
        $i = 1;
        foreach ($position as $k => $v) {
            $section = DedicatedFeature::where('id', $v)->first();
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

    // slider data darg and drop
    public function storesliderdataOrder(Request $request)
    {
    //   dd($request->all());
        $sliderposition = $request->data_position;
        $i = 1;
        foreach ($sliderposition as $k => $sliderpositions) {
            $slider = Slider::where('id', $sliderpositions)->first();
            $slider->update([
                'data_position' => $i,
            ]);
            $i++;
        }
        // session()->flash('success', 'Slider Data Order Updated successfully!');
        // return response()->json([
        //     'success' => 'Slider Data  Updated Successfully!',
        //     'title' => 'Slider',
        //     'type' => 'update',
        // ]);
    }

    // technical data darg and drop
    public function stortechspecdataOrder(Request $request)
    {
    //   dd($request->all());
        $techposition = $request->data_position;
        $i = 1;
        foreach ($techposition as $k => $techpositions) {
            $techspec = TechSpec::where('id', $techpositions)->first();
            $techspec->update([
                'data_position' => $i,
            ]);
            $i++;
        }
        // session()->flash('success', 'Technical Feature Data Order Updated successfully!');
        // return response()->json([
        //     'success' => 'Technical Feature Data Updated Successfully!',
        //     'title' => 'Technical',
        //     'type' => 'update',
        // ]);
    }
}
