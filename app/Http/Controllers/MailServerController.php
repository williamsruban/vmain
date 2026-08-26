<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Http;
use App\Models\MailserverSingleContents;
use App\Models\MailserverFeatures;
use App\Models\Slider;
use App\Models\SliderList;


class MailServerController extends Controller
{
    function index()
    {
        $cloudAllSubmenu = Http::post(env('MENU_API') . '/api/submenu', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'menu_id' => 15,
        ]);
        $submenudata = json_decode($cloudAllSubmenu);
        $submenu = $submenudata->data->submenu;
        return view('admin.mailserver.mailserver-list', ['submenu' => $submenu]);
    }
    function edit($slug)
    {
        $single = MailserverSingleContents::where('slug', $slug)->first();
        return view('admin.mailserver.mailserver-edit', [
            'slug' => $slug,
            'single' => $single
        ]);
    }
    // ---SLIDER---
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
                $rec->menu_type = 'MAILSERVER';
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
            $rec->menu_type = 'MAILSERVER';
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
            return response()->json(['success' => true, 'message' => 'Slider deleted successfully']);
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
            return response()->json(['success' => true, 'message' => 'Slider List Added successfully', 'data' => $rec]);
        } else {
            $rec = SliderList::find($request->cid);
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->slug =  $request->slug;
            $rec->save();
            return response()->json(['success' => true, 'message' => 'Slider List Updated successfully', 'data' => $rec]);
        }
    }
    function delete_slider_list($id)
    {
        $fetch = SliderList::find($id);
        if ($fetch) {
            SliderList::where('id', $id)->delete();
            return response()->json(['success' => true, 'message' => 'Slider List deleted successfully']);
        } else {
            session()->put('error', 'Error');
        }
    }
    // function delete_slider($id , $slug)
    // {
    //     $data = Slider::find($id);

    //     Slider::find($id)->delete();
    //     if ($data->pic !== null) {
    //         unlink('web/images/slider/' . $data->pic);
    //     }
    //     session()->put('success', 'Slider Deleted Successfully');
    //     return redirect('admin/mailserver/edit/' . $slug);
    // }
    // ---GLOBAL UPDATE---
    function updater_Single($title, $request)
    {
        $current_slug = MailserverSingleContents::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = MailserverSingleContents::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        MailserverSingleContents::where('id', $get_current_id)->update(array(
            $title => $request->desc,
        ));
    }
    function updater_Single_Title($title, $request)
    {
        MailserverSingleContents::where('id', 1)->update(array(
            $title => $request->title,
        ));
    }
    function updaterDual($title, $desc, $orange_title, $request)
    {
        // $current_slug = MailserverSingleContents::where('slug', request('slug'))->first();
        // if ($current_slug === null) {
        //     $current_slug = MailserverSingleContents::create(['slug' => request('slug')]);
        // }
        // $get_current_id = $current_slug->id;

        // MailserverSingleContents::where('id', $get_current_id)->update(array(
        //     $title => $request->title,
        //     $desc => $request->desc,
        //     $orange_title => $request->orange_title,
        // ));
        $current_slug = MailserverSingleContents::where('slug', $request->slug)->first();

        if ($current_slug === null) {
            $current_slug = MailserverSingleContents::create(['slug' => $request->slug]);
        }

        $rec = MailserverSingleContents::find($current_slug->id);

        $rec->$title = $request->title;
        $rec->$orange_title = $request->orange_title;
        $rec->$desc = $request->desc;

        $rec->save();

        return $rec;
    }
    function CardAdd($request, $type)
    {
        if ($request->cid == "0") {
            $filename = '';
            if ($request->file('pic')) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                $img->move(public_path('web/images/mailserver/'), $filename);
            }
            $rec = new MailserverFeatures();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->pic = $filename;
            $rec->link = $request->link;
            $rec->link_one = $request->link_one;
            $rec->icon = $request->icon;
            $rec->keyword = $request->keyword;
            $rec->list = $request->list;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;

            $rec->save();
            return $rec;
        } else {
            $filename = '';
            if ($request->file('pic')) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                $img->move(public_path('web/images/mailserver/'), $filename);
            } else {
                $filename = $request->old_pic;
            }
            $rec = MailserverFeatures::find($request->cid);

            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->pic = $filename;
            $rec->link = $request->link;
            $rec->link_one = $request->link_one;
            $rec->icon = $request->icon;
            $rec->keyword = $request->keyword;
            $rec->list = $request->list;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return $rec;
        }
    }
    function ImageAdd($request, $type)
    {
        if ($request->cid == "0") {

            try {
                $filename = '';
                if ($request->file('pic')) {
                    $img = $request->file('pic');
                    $newImageName = $img->getClientOriginalName();
                    $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                    $filename = preg_replace('/\s+/', '', $filename);

                    $image_resize = Image::make($img->getRealPath());
                    // $image_resize->resize(150, 150);
                    $img->move(public_path('web/images/mailserver/'), $filename);
                }

                $rec = new MailserverFeatures();
                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->link = $request->link;
                $rec->link_one = $request->link_one;
                $rec->pic = $filename;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();

                return $rec;
            } catch (Exception $err) {
                dd($err);
                session()->put('info', 'Error in image upload');
            }
        } else {
            $rec = MailserverFeatures::find($request->cid);
            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $img->move(public_path('web/images/mailserver/'), $filename);

                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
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
                $rec->pic = $request->old_pic;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
                return $rec;
            }
        }
    }

    function FAQImageAdd($request, $type)
    {
        if ($request->cid == "0") {
            try {
                $filename = '';
                if ($request->file('pic')) {
                    $img = $request->file('pic');
                    $newImageName = $img->getClientOriginalName();
                    $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                    $filename = preg_replace('/\s+/', '', $filename);

                    $image_resize = Image::make($img->getRealPath());
                    // $image_resize->resize(150, 150);
                    $img->move(public_path('web/images/mailserver/'), $filename);
                }

                $rec = new MailserverFeatures();
                $rec->title = '';
                $rec->pic = $filename;
                $rec->slug = $request->slug;
                $rec->feature_type = $type;
                $rec->status = 1;
                $rec->save();

                return $rec;
            } catch (Exception $err) {
                dd($err);
                session()->put('info', 'Error in image upload');
            }
        } else {
            $rec = MailserverFeatures::find($request->cid);
            if ($request->file('pic')) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $img->move(public_path('web/images/mailserver/'), $filename);
                $rec->pic = $filename;
                $rec->slug = $request->slug;
                $rec->feature_type = $type;
                $rec->status = 1;
                $rec->save();
                return $rec;
            } else {
                $rec->pic = $request->old_pic;
                $rec->slug = $request->slug;
                $rec->feature_type = $type;
                $rec->status = 1;
                $rec->save();
                return $rec;
            }
        }
    }
    // ---END GLOBAL UPDATE---
    // FAQ
    function AddFAQ(Request $request)
    {
        $data = $this->FAQImageAdd($request, 'FAQ');
        return response()->json(['success' => true, 'message' => 'FAQ added successfully', 'data' => $data]);
    }
    function DeleteFAQ($id, $slug)
    {
        MailserverFeatures::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'FAQ deleted successfully']);
    }
    // Banner
    function AddAbout(Request $request)
    {
        $data = $this->ImageAdd($request, 'ABOUT');
        return response()->json(['success' => true, 'message' => 'About card added successfully', 'data' => $data]);
    }
    // What You Get?
    function WhatYouGet(Request $request)
    {
        $data = $this->CardAdd($request, 'PRODUCT');
        return response()->json(['success' => true, 'message' => 'What You Get card added successfully', 'data' => $data]);
    }

    function DeleteWhatYouGet($id, $slug)
    {
        MailserverFeatures::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'What You Get deleted successfully']);
    }
    // WHY CHOOSE US ?
    function update_vnet_heading(Request $request)
    {
        $data = $this->updaterDual('why_vnet_title', 'why_vnet_desc', 'why_vnet_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Why Choose Section card Updated successfully', 'data' => $data]);
    }
    function AddSelectUs(Request $request)
    {
        $data = $this->ImageAdd($request, 'SUPPORT');
        return response()->json(['success' => true, 'message' => 'WHY CHOOSE US added successfully', 'data' => $data]);
    }
    // FEATURES
    function add_feature(Request $request)
    {
        $data = $this->CardAdd($request, 'FEATURE');
        return response()->json(['success' => true, 'message' => 'Feature added successfully', 'data' => $data]);
    }
    function update_feature_heading(Request $request)
    {
        $data = $this->updaterDual('feature_title', 'feature_desc', 'feature_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Feature card Updated successfully', 'data' => $data]);
    }
    function update_advantage_heading(Request $request)
    {
        $data = $this->updaterDual('advantage_title', 'advantage_desc', 'advantage_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Advantages card Updated successfully', 'data' => $data]);
    }
    function FeatureDelete($id, $slug)
    {
        MailserverFeatures::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'Data deleted successfully']);
    }
    // ADVANTAGE
    function AddAdvantage(Request $request)
    {
        $data = $this->ImageAdd($request, 'ADVANTAGES');
        return response()->json(['success' => true, 'message' => 'Advantages Card added successfully', 'data' => $data]);
    }
    function AdvantageDelete($id, $slug)
    {
        MailserverFeatures::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'Advantages Card deleted successfully']);
    }
    // CHAT WITH US
    function AddChat(Request $request)
    {
        $data = $this->CardAdd($request, 'CHAT');
        return response()->json(['success' => true, 'message' => 'Advantages Card added successfully', 'data' => $data]);
    }
    // MIGRATION
    function add_mailserver_migration(Request $request)
    {
        $data = $this->ImageAdd($request, 'MIGRATION');
        return response()->json(['success' => true, 'message' => 'Migration Card added successfully', 'data' => $data]);
    }
    function delete_mailserver_migration($id, $slug)
    {
        MailserverFeatures::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'Migration deleted successfully']);
    }
    // SUPPORT
    function AddSupport(Request $request)
    {
        $this->CardAdd($request, 'SUPPORT');
        session()->put('success', 'ADDED ');
        return redirect('admin/mailserver/edit/' . $request->slug);
    }
    function update_support_heading(Request $request)
    {
        $this->updaterDual('support_title', 'support_desc', 'support_orange_title', $request);
        session()->put('success', 'Update Done');
        return redirect('admin/mailserver/edit/' . $request->slug);
    }
    function add_seo_card(Request $request)
    {
        $data = $this->CardAdd($request, 'SEO');
        return response()->json(['success' => true, 'message' => 'SEO card added successfully', 'data' => $data]);
    }

    // all section data darg and drop
    public function storesectiondataOrder(Request $request)
    {
        //   dd($request->all());
        $position = $request->data_position;
        $i = 1;
        foreach ($position as $k => $v) {
            $section = MailserverFeatures::where('id', $v)->first();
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
}
