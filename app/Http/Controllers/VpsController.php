<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\Slider;
use App\Models\TechSpec;
use App\Models\cpanellist;
use App\Models\cPanel;
use App\Models\VpsFeature;
use App\Models\TechSpecList;
use Illuminate\Http\Request;
use App\Models\VpsSingleContent;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Http;
use App\Models\SliderList;

class VpsController extends Controller
{
    function index()
    {
        $vpsAllSubmenu = Http::post(env('MENU_API').'/api/submenu', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'menu_id' => 5,
        ]);

        $submenudata = json_decode($vpsAllSubmenu);
        $submenu = $submenudata->data->submenu;
        return view('admin.vps.vps-list', ['submenu' => $submenu]);
    }
    function edit($slug)
    {
        $single = VpsSingleContent::where('slug', $slug)->first();
        return view('admin.vps.vps-edit', [
            'slug' => $slug,
            'single' => $single
        ]);
    }
    //GLOBAL Updater
    function vpsUpdaterSingle($title, $request)
    {

        $current_slug = VpsSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = VpsSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        VpsSingleContent::where('id', $get_current_id)->update(array(
            $title => $request->desc,
        ));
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
                $rec->menu_type = 'VPS';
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
            $rec->menu_type = 'VPS';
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
    //     return redirect('admin/vps/edit/' . $slug);
    // }
    function ImageCardAdd($request, $type)
    {
        if ($request->cid == "0") {
            try {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/vps/'), $filename);

                $rec = new VpsFeature();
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
                session()->put('info', 'Error in image upload');
            }
        } else {

            $rec = VpsFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/vps/'), $filename);

                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->icon = $request->icon;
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
    function ImageFeatureDelete($id , $slug)
    {
        $data = VpsFeature::find($id);
        VpsFeature::find($id)->delete();
        session()->put('success', 'Deleted');
        return redirect('admin/vps/edit/' . $slug);
    }
    function OsSliderAdd($request, $type)
    {
        if ($request->cid == "0") {
            try {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/VPS/'), $filename);

                $rec = new VpsFeature();
                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->link = $request->link;
                $rec->pic = $filename;
                $rec->feature_type = $type;
                $rec->status = 1;
                $rec->slug = $request->slug;
                $rec->save();

                return $rec;
            } catch (Exception $err) {
                session()->put('info', 'Error in image upload');
            }
        } else {
            $rec = VpsFeature::find($request->cid);
            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/VPS/'), $filename);

                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->link = $request->link;
                $rec->pic = $filename;
                $rec->feature_type = $type;
                $rec->status = 1;
                $rec->slug = $request->slug;
                $rec->save();
                return $rec;
            } else {
                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->link = $request->link;
                $rec->pic = $request->old_pic;
                $rec->feature_type = $type;
                $rec->status = 1;
                $rec->slug = $request->slug;
                $rec->save();
                return $rec;
            }
        }
    }
    function vpsCardAdd($request, $type)
    {
        if ($request->cid == "0") {
            $rec = new VpsFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->keyword = $request->keyword;
            $rec->link = $request->link;
            $rec->icon = $request->icon;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return $rec;
        } else {
            $rec = VpsFeature::find($request->cid);
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->keyword = $request->keyword;
            $rec->link = $request->link;
            $rec->icon = $request->icon;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return $rec;
        }
    }
    function vpsUpdaterDual($title, $desc, $orange_title, $request)
    {
        // $current_slug = VpsSingleContent::where('slug', request('slug'))->first();
        // if ($current_slug === null) {
        //     $current_slug = VpsSingleContent::create(['slug' => request('slug')]);
        // }
        // $get_current_id = $current_slug->id;

        // VpsSingleContent::where('id', $get_current_id)->update(array(
        //     $title => $request->title,
        //     $desc => $request->desc,
        //     $orange_title => $request->orange_title,
        // ));
        $current_slug = VpsSingleContent::where('slug', $request->slug)->first();

        if ($current_slug === null) {
            $current_slug = VpsSingleContent::create(['slug' => $request->slug]);
        }
    
        $rec = VpsSingleContent::find($current_slug->id);
    
        $rec->$title = $request->title;
        $rec->$orange_title = $request->orange_title;
        $rec->$desc = $request->desc;
    
        $rec->save();
    
        return $rec;
    }
    function vpsFeatureDelete($id , $slug)
    {
        VpsFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Data deleted successfully']);
    }
    //GLOBAL UPDATER ENDS
    function AddAbout(Request $request)
    {
        $data = $this->OsSliderAdd($request, 'ABOUT');
        return response()->json(['success'=>true, 'message' => 'About card added successfully' , 'data'=> $data]);
    }
    function update_price_heading(Request $request)
    {
        $data = $this->vpsUpdaterDual('price_title', 'price_desc','price_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Price card Updated successfully' , 'data'=> $data]);
    }
    function update_cpanel_heading(Request $request)
    {
        $data = $this->vpsUpdaterDual('cpanel_title', 'cpanel_desc','cpanel_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Control Panel card Updated successfully' , 'data'=> $data]);
    }
    function update_os_heading(Request $request)
    {
        $data = $this->vpsUpdaterDual('os_title', 'os_desc','os_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Operating System card Updated successfully' , 'data'=> $data]);
    }
    function update_database_heading(Request $request)
    {
        $data = $this->vpsUpdaterDual('database_title', 'database_desc','database_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Database card Updated successfully' , 'data'=> $data]);
    }
    function update_migration_heading(Request $request)
    {
        $data = $this->vpsUpdaterDual('migration_title', 'migration_desc','migration_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Migration card Updated successfully' , 'data'=> $data]);
    }
    function update_feature_heading(Request $request)
    {
        $data = $this->vpsUpdaterDual('feature_title', 'feature_desc','feature_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Feature  card Updated successfully' , 'data'=> $data]);
    }
    function update_support_heading(Request $request)
    {
        $data = $this->vpsUpdaterDual('support_title', 'support_desc','support_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Support card Updated successfully' , 'data'=> $data]);
    }
    function update_addon_heading(Request $request)
    {
        $data = $this->vpsUpdaterDual('addon_title', 'addon_desc','addon_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Addon card Updated successfully' , 'data'=> $data]);
    }
    function update_technical_heading(Request $request)
    {
        $this->vpsUpdaterDual('technical_title', 'technical_desc','technical_orange_title', $request);
        session()->put('success', 'Update Done');
        return redirect('admin/vps/edit/' . $request->slug);
    }
    function add_vps_feature(Request $request)
    {
        $data = $this->vpsCardAdd($request, 'FEATURE');
        return response()->json(['success'=>true, 'message' => 'Feature card added successfully' , 'data'=> $data]);
    }
    // OS
    function add_vps_OS(Request $request)
    {
        $data = $this->OsSliderAdd($request, 'OS');
        return response()->json(['success'=>true, 'message' => 'Operating System card added successfully' , 'data'=> $data]);
    }
    function vpsOSDelete($id , $slug)
    {
        VpsFeature::find($id)->delete();
        return response()->json(['success'=>true, 'message' =>  'Operating System deleted successfully']);
    }
    function add_seo_card(Request $request)
    {
        $data = $this->vpsCardAdd($request, 'SEO');
        return response()->json(['success'=>true, 'message' => 'SEO card added successfully' , 'data'=> $data]);
    }
    // cPanel
    function add_cpanel_card(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new cPanel();
            $rec->title = $request->title;
            $rec->menu_type = 'PANEL';
            $rec->slug = $request->slug;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Cpanel card Added successfully' , 'data'=> $rec]);
        } else {
            $rec = cPanel::find($request->cid);
            $rec->title = $request->title;
            $rec->menu_type = 'PANEL';
            $rec->slug = $request->slug;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Cpanel card Updated successfully' , 'data'=> $rec]);
        }
    }
    function add_cpanel_card_list(Request $request)
    {
        //dd($request->all());
        if ($request->cid == "0") {
            $rec = new cpanellist();
            $rec->title_id = $request->card_id;
            $rec->list = $request->list;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Cpanel List Added successfully' , 'data'=> $rec]);
        } else {
            $rec = cpanellist::find($request->cid);
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Cpanel List Updated successfully' , 'data'=> $rec]);
        }
    }
    function delete_cpanel($id , $slug)
    {
        $fetch = cpanel::find($id);
        if ($fetch) {
            cpanellist::where('title_id', $id)->delete();
            cPanel::find($id)->delete();
            return response()->json(['success'=>true, 'message' =>  'Cpanel Deleted successfully']);
        } else {
            session()->put('error', 'Error');
        }
    }
    function delete_cpanel_list($id , $slug)
    {
        $fetch = cpanellist::find($id);
        if ($fetch) {
            cpanellist::where('id', $id)->delete();
            return response()->json(['success'=>true, 'message' =>  'Cpanel List Deleted successfully']);
        } else {
            session()->put('error', 'Error');
        }
    }
    // Addons
    function add_vps_addons(Request $request)
    {
        $data = $this->OsSliderAdd($request, 'ADDONS');
        return response()->json(['success'=>true, 'message' => 'Database card added successfully' , 'data'=> $data]);
    }
    function delete_vps_addons($id , $slug)
    {
        VpsFeature::find($id)->delete();
        return response()->json(['success'=>true, 'message' =>  'Addon Deleted successfully']);
    }
    // Database
    function add_vps_database(Request $request)
    {
        $data = $this->OsSliderAdd($request, 'DATABASE');
        return response()->json(['success'=>true, 'message' => 'Database card added successfully' , 'data'=> $data]);
    }
    function delete_vps_database($id , $slug)
    {
        VpsFeature::find($id)->delete();
        return response()->json(['success'=>true, 'message' =>  'Database card Deleted successfully']);
    }
    // Migration
    function add_vps_migration(Request $request)
    {
        $data = $this->OsSliderAdd($request, 'MIGRATION');
        return response()->json(['success'=>true, 'message' => 'Migration card added successfully' , 'data'=> $data]);
    }
    function delete_vps_migration($id , $slug)
    {
        VpsFeature::find($id)->delete();
        return response()->json(['success'=>true, 'message' =>  'Migration card Deleted successfully']);
    }

    function add_vps_support_card(Request $request)
    {
        $data = $this->vpsCardAdd($request, 'SUPPORT');
        return response()->json(['success'=>true, 'message' => 'Support card added successfully' , 'data'=> $data]);
    }
    function add_tech_spec_card(Request $request)
    {
        $this->vpsCardAdd($request, 'INCLUDE');
        session()->put('success', 'ADDED ');
        return redirect('admin/vps/edit');
    }
    function add_vps_anytime_card(Request $request)
    {
        $data = $this->vpsCardAdd($request, 'ANYTIME');
        return response()->json(['success'=>true, 'message' => '24*7 card added successfully' , 'data'=> $data]);
    }
    function add_technical_card(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new TechSpec();
            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->menu_type = 'VPS';
            $rec->slug = $request->slug;
            $rec->save();
            session()->put('success', 'Added');
            return redirect('admin/vps/edit/' . $request->slug);
        } else {
            $rec = TechSpec::find($request->cid);
            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->menu_type = 'VPS';
            $rec->slug = $request->slug;
            $rec->save();
            session()->put('success', 'Update');
            return redirect('admin/vps/edit/' . $request->slug);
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
            return redirect('admin/vps/edit/' . $request->slug);
        } else {
            $rec = TechSpecList::find($request->cid);
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->save();
            session()->put('success', 'Update');
            return redirect('admin/vps/edit/' . $request->slug);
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
        return redirect('admin/vps/edit/' . $slug);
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
        return redirect('admin/vps/edit/' . $slug);
    }

    // all section data darg and drop
    public function storesectiondataOrder(Request $request)
    {
    //   dd($request->all());
        $position = $request->data_position;
        $i = 1;
        foreach ($position as $k => $v) {
            $section = VpsFeature::where('id', $v)->first();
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
    // cpanel data darg and drop
    public function storcpaneldataOrder(Request $request)
    {
    //   dd($request->all());
        $cpanelposition = $request->data_position;
        $i = 1;
        foreach ($cpanelposition as $k => $cpanelpositions) {
            $cpanel = Cpanel::where('id', $cpanelpositions)->first();
            $cpanel->update([
                'data_position' => $i,
            ]);
            $i++;
        }
        // session()->flash('success', 'Cpanel Data Order Updated successfully!');
        // return response()->json([
        //     'success' => 'Cpanel Data Updated Successfully!',
        //     'title' => 'Cpanel',
        //     'type' => 'update',
        // ]);
    }

}
