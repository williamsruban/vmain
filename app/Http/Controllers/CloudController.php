<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\Slider;
use App\Models\TechSpec;
use App\Models\CloudFeature;
use App\Models\TechSpecList;
use Illuminate\Http\Request;
use App\Models\CloudSingleContent;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Http;
use App\Models\SliderList;

class CloudController extends Controller
{
    function index()
    {
        $cloudAllSubmenu = Http::post(env('MENU_API').'/api/submenu', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'menu_id' => 7,
        ]);

        $submenudata = json_decode($cloudAllSubmenu);
        $submenu = $submenudata->data->submenu;
        return view('admin.cloud.cloud-list', ['submenu' => $submenu]);
    }
    function edit($slug)
    {
        $single = CloudSingleContent::where('slug', $slug)->first();
        return view('admin.cloud.cloud-edit', [
            'slug' => $slug,
            'single' => $single
        ]);
    }
    //GLOBAL Updater
    function updater_Single($title, $request)
    {
        $current_slug = CloudSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = CloudSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        CloudSingleContent::where('id', $get_current_id)->update(array(
            $title => $request->desc,
        ));
    }
    function updater_Single_Title($title, $request)
    {

        CloudSingleContent::where('id', 1)->update(array(
            $title => $request->title,
        ));
    }
    function ImageCardAdd($request, $type, $width, $height)
    {
        if ($request->cid == "0") {
            try {
                if ($request->file('pic')) {
                    $img = $request->file('pic');
                    $newImageName = $img->getClientOriginalName();
                    $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                    $filename = preg_replace('/\s+/', '', $filename);

                    $image_resize = Image::make($img->getRealPath());
                    // $image_resize->resize(150, 150);
                    $img->move(public_path('web/images/cloud/'), $filename);
                }
                $rec = new CloudFeature();
                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->link = $request->link;
                $rec->icon = $request->icon;
                $rec->pic = $filename;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
                return $rec;
            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
            }
        } else {
            $rec = CloudFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/cloud/'), $filename);

                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->link = $request->link;
                $rec->icon = $request->icon;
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
                $rec->icon = $request->icon;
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
            $rec = new CloudFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->link = $request->link;
            $rec->icon = $request->icon;
            $rec->keyword = $request->keyword;
            $rec->list = $request->list;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return $rec;
        } else {
            $rec = CloudFeature::find($request->cid);

            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->link = $request->link;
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
    function updaterDual($title, $desc,$orange_title, $request)
    {
        // $current_slug = CloudSingleContent::where('slug', request('slug'))->first();
        // if ($current_slug === null) {
        //     $current_slug = CloudSingleContent::create(['slug' => request('slug')]);
        // }
        // $get_current_id = $current_slug->id;

        // CloudSingleContent::where('id', 1)->update(array(
        //     $title => $request->title,
        //     $desc => $request->desc,
        //     $orange_title => $request->orange_title,
        // ));
        $current_slug = CloudSingleContent::where('slug', $request->slug)->first();

        if ($current_slug === null) {
            $current_slug = CloudSingleContent::create(['slug' => $request->slug]);
        }
    
        $rec = CloudSingleContent::find($current_slug->id);
    
        $rec->$title = $request->title;
        $rec->$orange_title = $request->orange_title;
        $rec->$desc = $request->desc;
    
        $rec->save();
    
        return $rec;
    }
    function FeatureDelete($id , $slug)
    {
        CloudFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Data deleted successfully']);
    }
    function ImageFeatureDelete($id , $slug)
    {
        $data = CloudFeature::find($id);
        unlink('web/images/cloud/' . $data->pic);
        CloudFeature::find($id)->delete();
        session()->put('success', 'Deleted');
        return redirect('admin/cloud/edit/' . $slug);
    }
    //GLOBAL UPDATER ENDS
    function AddAbout(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'ABOUT', 100, 100);
        return response()->json(['success'=>true, 'message' => 'About card added successfully' , 'data'=> $data]);
    }
    function update_product_heading(Request $request)
    {
        $data = $this->updaterDual('product_title', 'product_desc', 'product_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Product card Updated successfully' , 'data'=> $data]);
    }
    function update_vnet_heading(Request $request)
    {
        $this->updaterDual('why_vnet_title', 'why_vnet_desc','why_vnet_orange_title', $request);
        session()->put('success', 'Update Done');
        return redirect('admin/cloud/edit/' . $request->slug);
    }
    function update_different_heading(Request $request)
    {
        $data = $this->updaterDual('different_title', 'different_desc','different_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Differance card Updated successfully' , 'data'=> $data]);
    }
    function update_allinone_heading(Request $request)
    {
        $data = $this->updaterDual('allinone_title', 'allinone_desc','allinone_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'All In One card Updated successfully' , 'data'=> $data]);
    }
    function update_os_heading(Request $request)
    {
        $data = $this->updaterDual('os_title', 'os_desc','os_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'OS card Updated successfully' , 'data'=> $data]);
    }
    function update_popular_heading(Request $request)
    {
        $data = $this->updaterDual('popular_title', 'popular_desc','popular_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Popular Apps card Updated successfully' , 'data'=> $data]);
    }
    function update_addon_heading(Request $request)
    {
        $this->updaterDual('addon_title', 'addon_desc', 'addon_orange_title',$request);
        session()->put('success', 'Update Done');
        return redirect('admin/cloud/edit');
    }
    function update_feature_heading(Request $request)
    {
        $data = $this->updaterDual('feature_title', 'feature_desc','feature_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Feature card Updated successfully' , 'data'=> $data]);
    }
    function update_techspec_heading(Request $request)
    {
        $this->updater_Single_Title('tech_spec_title', $request);
        session()->put('success', 'Update Done');
        return redirect('admin/cloud/edit');
    }
    function update_promise_heading(Request $request)
    {
        $this->updaterDual('extra_promise_title', 'extra_promise_desc','extra_promise_orange_title', $request);
        session()->put('success', 'Update Done');
        return redirect('admin/cloud/edit/' . $request->slug);
    }
    function update_anytime_heading(Request $request)
    {
        $data = $this->updaterDual('support_title', 'support_desc','support_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Feature card Updated successfully' , 'data'=> $data]);
    }
    function update_testimonial_heading(Request $request)
    {
        $this->updaterDual('testimonial_title', 'testimonial_desc','testimonial_orange_title', $request);
        session()->put('success', 'Update Done');
        return redirect('admin/cloud/edit/' . $request->slug);
    }
    function update_success_heading(Request $request)
    {
        $this->updaterDual('success_title', 'success_desc','success_orange_title', $request);
        session()->put('success', 'Update Done');
        return redirect('admin/cloud/edit/' . $request->slug);
    }
    ////CARD SECTION //////////////////////////
    // difference
    function add_difference(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'PRODUCT', 100, 100);
        return response()->json(['success'=>true, 'message' => 'Differance card added successfully' , 'data'=> $data]);
    }
    function DeleteDifference($id , $slug)
    {
        CloudFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Data deleted successfully']);
    }
    // OS
    function add_cloud_OS(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'OS', 100, 100);
        return response()->json(['success'=>true, 'message' => 'OS card added successfully' , 'data'=> $data]);
    }
    function DeleteCloudOs($id , $slug)
    {
        CloudFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'OS Card deleted successfully']);
    }
    // ALL IN ONE
    function add_cloud_AIO(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'AIO', 100, 100);
        return response()->json(['success'=>true, 'message' => 'All In One card added successfully' , 'data'=> $data]);
    }
    function Delete_cloud_AIO($id , $slug)
    {
        CloudFeature::find($id)->delete();
        session()->put('success', 'Deleted');
        return redirect('admin/cloud/edit/' . $slug);
    }
    // SERVICES
    function add_cloud_service(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'SERVICE', 100, 100);
        return response()->json(['success'=>true, 'message' => 'Live chat card added successfully' , 'data'=> $data]);
    }
    function Delete_cloud_service($id , $slug)
    {
        CloudFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Live chat deleted successfully']);
    }
    // POPULAR
    function add_cloud_popular(Request $request)
    {
        $data = $this->CardAdd($request, 'POPULAR');
        return response()->json(['success'=>true, 'message' => 'Popular card added successfully' , 'data'=> $data]);
    }
    function Delete_cloud_popular($id , $slug)
    {
        CloudFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Popular deleted successfully']);
    }
    function add_feature(Request $request)
    {
        $data = $this->CardAdd($request, 'FEATURE');
        return response()->json(['success'=>true, 'message' => 'Feature card added successfully' , 'data'=> $data]);
    }
    function add_vnet_card(Request $request)
    {
        $this->CardAdd($request, 'SUPPORT');
        session()->put('success', 'ADDED ');
        return redirect('admin/cloud/edit/' . $request->slug);
    }
    function add_addon_card(Request $request)
    {
        $this->CardAdd($request, 'ADDON');
        session()->put('success', 'ADDED ');
        return redirect('admin/cloud/edit');
    }
    function add_techspec_card(Request $request)
    {
        $this->CardAdd($request, 'CPANEL');
        session()->put('success', 'ADDED ');
        return redirect('admin/cloud/edit');
    }
    function add_promise_card(Request $request)
    {
        $this->CardAdd($request, 'PROMISE');
        session()->put('success', 'ADDED ');
        return redirect('admin/cloud/edit/' . $request->slug);
    }
    function add_anytime_card(Request $request)
    {
        $data = $this->CardAdd($request, 'SUPPORT');
        return response()->json(['success'=>true, 'message' => 'Feature card added successfully' , 'data'=> $data]);
    }
    function add_testimonial_card(Request $request)
    {
        $this->ImageCardAdd($request, 'TESTIM', 100, 100);
        session()->put('success', 'ADDED ');
        return redirect('admin/cloud/edit/' . $request->slug);
    }
    function add_success_card(Request $request)
    {
        $this->ImageCardAdd($request, 'SUCCESS', 100, 100);
        session()->put('success', 'ADDED ');
        return redirect('admin/cloud/edit/' . $request->slug);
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
                $rec->menu_type = 'CLOUD';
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
            $rec->menu_type = 'CLOUD';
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
    //     return redirect('admin/cloud/edit/' . $slug);
    // }
    function update_price_heading(Request $request)
    {
        $data = $this->updaterDual('price_title', 'price_desc','price_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Price card Updated successfully' , 'data'=> $data]);
    }
    function add_technical_card(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new TechSpec();
            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->menu_type = 'CLOUD';
            $rec->slug = $request->slug;
            $rec->save();

            session()->put('success', 'Added');
            return redirect('admin/cloud/edit/' . $request->slug);
        } else {
            $rec = TechSpec::find($request->cid);

            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->menu_type = 'CLOUD';
            $rec->slug = $request->slug;
            $rec->save();

            session()->put('success', 'Update Successfully');
            return redirect('admin/cloud/edit/' . $request->slug);
        }
    }
    function add_technical_card_list(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new TechSpecList();
            $rec->title_id = $request->card_id;
            $rec->list = $request->list;
            $rec->save();
            session()->put('success', 'Added');
            return redirect('admin/cloud/edit/' . $request->slug);
        } else {
            $rec = TechSpecList::find($request->cid);

            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->save();

            session()->put('success', 'Update Successfully');
            return redirect('admin/cloud/edit/' . $request->slug);
        }
    }
    function delete_tech($id , $slug)
    {
        $fetch = TechSpec::find($id);
        if ($fetch) {
            TechSpecList::where('title_id', $id)->delete();
            TechSpec::find($id)->delete();
            session()->put('success', 'Deleted');
        } else {
            session()->put('error', 'Error');
        }
        return redirect('admin/cloud/edit/' . $slug);
    }
    function delete_tech_list($id , $slug)
    {
        $fetch = TechSpecList::find($id);
        if ($fetch) {
            TechSpecList::where('id', $id)->delete();
            session()->put('success', 'Deleted');
        } else {
            session()->put('error', 'Error');
        }
        return redirect('admin/cloud/edit/' . $slug);
    }

    // all section data darg and drop
    public function storesectiondataOrder(Request $request)
    {
    //   dd($request->all());
        $position = $request->data_position;
        $i = 1;
        foreach ($position as $k => $v) {
            $section = CloudFeature::where('id', $v)->first();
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
