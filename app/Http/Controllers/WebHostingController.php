<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Faq;
use App\Models\SliderList;
use App\Models\WebhostingFeature;
use App\Models\WebhostingSingleContent;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Http;
use App\Models\TechSpec;
use App\Models\TechSpecList;
use App\Models\VnetAssurance;
use App\Models\VnetAssuranceLists;
use Symfony\Component\HttpFoundation\Response;

class WebHostingController extends Controller
{
    function index()
    {
        $webHoastingAllSubmenu = Http::post(env('MENU_API').'/api/submenu', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'menu_id' => 2,
        ]);

        $submenudata = json_decode($webHoastingAllSubmenu);
        $submenu = $submenudata->data->submenu;
        $submenudata = [
            11 => [
                "menu_id" => 2,
                "slug" => 'ecommerce-web-hosting',
                "submenu" => "ecommerce web hosting",
            ],
            12 => [
                "menu_id" => 2,
                "slug" => 'business-web-hosting',
                "submenu" => "business web hosting"
            ],
            13 => [
                "menu_id" => 2,
                "slug" => 'top-10-web-hosting',
                "submenu" => "top 10 web hosting"
            ],
            14 => [
                "menu_id" => 2,
                "slug" => 'wordpress-web-hosting',
                "submenu" => "wordpress web hosting"
            ],
            15 => [
                "menu_id" => 2,
                "slug" => 'web-hosting-industry',
                "submenu" => "web hosting industry"
            ],
        ];
        
        return view('admin.webhosting.webhosting-list', ['submenu' => $submenu,'submenudata'=>$submenudata]);
    }
    function edit($slug)
    {
        $single = WebhostingSingleContent::where('slug', $slug)->first();
        return view('admin.webhosting.webhosting-edit', [
            'slug' => $slug,
            'single' => $single
        ]);
    }

    //GLOBAL Updater
    function updater_Single($title, $request)
    {
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        WebhostingSingleContent::where('id', $get_current_id)->update(array(
            $title => $request->desc,
        ));
    }
    function CardAdd($request, $type)
    {
        if ($request->cid == "0") {

            $rec = new WebhostingFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return $rec;
        } else {
            $rec = WebhostingFeature::find($request->cid);

            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return $rec;
        }
    }
    function updaterDual($title, $desc,$orange_title, $request)
    {
        // $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        // if ($current_slug === null) {
        //     $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        // }
        // $get_current_id = $current_slug->id;

        // WebhostingSingleContent::where('id', $get_current_id)->update(array(
        //     $title => $request->title,
        //     $orange_title => $request->orange_title,
        //     $desc => $request->desc,
        // ));
        $current_slug = WebhostingSingleContent::where('slug', $request->slug)->first();

        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => $request->slug]);
        }
    
        $rec = WebhostingSingleContent::find($current_slug->id);
    
        $rec->$title = $request->title;
        $rec->$orange_title = $request->orange_title;
        $rec->$desc = $request->desc;
    
        $rec->save();
    
        return $rec;
    }
    function updaterDualwithLink($title, $desc, $link, $orange_title, $request)
    {
        // $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        // if ($current_slug === null) {
        //     $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        // }
        // $get_current_id = $current_slug->id;
        // WebhostingSingleContent::where('id', $get_current_id)->update(array(
        //     $title => $request->title,
        //     $desc => $request->desc,
        //     $link => $request->link,
        //     $orange_title => $request->orange_title,
        // ));
        $current_slug = WebhostingSingleContent::where('slug', $request->slug)->first();

        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => $request->slug]);
        }
    
        $rec = WebhostingSingleContent::find($current_slug->id);
    
        $rec->$title = $request->title;
        $rec->$orange_title = $request->orange_title;
        $rec->$desc = $request->desc;
        $rec->$link = $request->link;
        $rec->save();
    
        return $rec;
    }
    
    function FeatureDelete($id, $slug)
    {
        WebhostingFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Data deleted successfully']);
    }
    function ImageFeatureDelete($id, $slug)
    {
        $data = WebhostingFeature::find($id);
        WebhostingFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Benefit card deleted successfully']);
    }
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
                $img->move(public_path('web/images/webhosting/'), $filename);

                $rec = new WebhostingFeature();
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
        } 
        else {

            $rec = WebhostingFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/webhosting/'), $filename);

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
    //GLOBAL UPDATER ENDS
    function AddAbout(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'ABOUT');
        return response()->json(['success'=>true, 'message' => 'About card added successfully' , 'data'=> $data]);
    }
    function update_price_heading(Request $request)
    {
        $data = $this->updaterDual('price_title', 'price_desc','price_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Price card Updated successfully' , 'data'=> $data]);
    }
    function update_tech_heading(Request $request)
    {
        $data = $this->updaterDual('tech_title', 'tech_desc','tech_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Technical card Updated successfully' , 'data'=> $data]);
    }

    function update_benifits_heading(Request $request)
    {
        $data = $this->updaterDual('benefits_title', 'benefits_desc','benefits_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Benefit card Updated successfully' , 'data'=> $data]);
    }
    function update_feature_heading(Request $request)
    {
        $data = $this->updaterDual('feature_title', 'feature_desc','feature_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Feature card Updated successfully' , 'data'=> $data]);
    }
    function update_support_heading(Request $request)
    {
        $data = $this->updaterDual('why_vnet_title', 'why_vnet_desc','why_vnet_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Support card Updated successfully' , 'data'=> $data]);
    }
    function update_server_heading(Request $request)
    {
        $data = $this->updaterDual('server_title', 'server_desc','server_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Security card Updated successfully' , 'data'=> $data]);
    }
    function update_anytime_heading(Request $request)
    {
        $data = $this->updaterDual('support_title', 'support_desc','support_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'What you get card Updated successfully' , 'data'=> $data]);
    }
    function update_assurance_heading(Request $request)
    {
        $data = $this->updaterDualwithLink('assurance_title', 'assurance_desc', 'link','assurance_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Assurance card Updated successfully' , 'data'=> $data]);
    }
    function update_assurance_link(Request $request)
    {
        $this->updaterDualLink('link', $request);
        session()->put('success', 'Update Done');
        return redirect('admin/webhosting/edit_webhosting/' . $request->slug);
    }
    function add_server_card(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'INCLUDE');
        return response()->json(['success'=>true, 'message' => 'Server card added successfully' , 'data'=> $data]);
    }
    function add_feature(Request $request)
    {
        $data = $this->CardAdd($request, 'FEATURE');
        return response()->json(['success'=>true, 'message' => 'Feature card added successfully' , 'data'=> $data]);
    }
    function add_support_card(Request $request)
    {
        $data = $this->CardAdd($request, 'SUPPORT');
        return response()->json(['success'=>true, 'message' => 'Support card added successfully' , 'data'=> $data]);
    }
    function add_anytime_card(Request $request)
    {
        $data = $this->CardAdd($request, 'ANYTIME');
        return response()->json(['success'=>true, 'message' => 'What You Get card added successfully' , 'data'=> $data]);
    }
    function add_migration_card(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'MIGRATION');
        return response()->json(['success'=>true, 'message' => 'Migration card added successfully' , 'data'=> $data]);
    }
    function add_benefits_card(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'BENEFITS');
        return response()->json(['success'=>true, 'message' => 'Benefit card added successfully' , 'data'=> $data]);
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
                $rec->menu_type = 'WEB';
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
            $rec->menu_type = 'WEB';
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
        return response()->json(['success'=>true,'message' => 'Slider deleted successfully']);
    }
    public function deleteassuranceicon(Request $request, $id)
    {
        if ($request->ajax()) {
            $assurance = VnetAssurance::find($id);

            if ($assurance) {
                $assurance->icon =  $request->icon;
                $assurance->save();
                return response()->json(['success' => 'Image deleted successfully']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    function delete_slider_list($id)
    {
        $fetch = SliderList::find($id);
        if ($fetch) {
            SliderList::where('id', $id)->delete();
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success'=>true,'message' => 'Slider list deleted successfully']);
    }
    // function delete_slider($id, $slug)
    // {
    //     Slider::find($id)->delete();
    //     session()->put('success', 'Deleted');
    //     return redirect('admin/webhosting/edit/' . $slug);
    // }
    function add_technical_card(Request $request)
    {
        if ($request->cid == "0") {
            try {

                $rec = new TechSpec();
                $rec->title = $request->title;
                $rec->slug = $request->slug;
                $rec->menu_type = 'WEB';
                $rec->save();
                return response()->json(['success'=>true,'message' => 'Technical Card Added successfully', 'data'=> $rec]);
            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
                return response()->json(['Error'=>true,'message' => 'ERROR in Upload']);
            }
        } else {
            $rec = TechSpec::find($request->cid);

            $rec->title = $request->title;
            $rec->slug = $request->slug;
            $rec->menu_type = 'WEB';
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Technical Card Updated successfully', 'data'=> $rec]);
        }
    }
    function add_technical_card_list(Request $request)
    {
        if ($request->cid == "0") {

            $rec = new TechSpecList();

            $img = $request->file('pic');
            $newImageName = $img->getClientOriginalName();
            $filename =  Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);

            $image_resize = Image::make($img->getRealPath());
            // $image_resize->resize(150, 150);
            $img->move(public_path('web/images/webhosting/'), $filename);

            $rec->title_id = $request->card_id;
            $rec->pic = $filename;
            $rec->list = $request->list;
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Technical List Added successfully', 'data'=> $rec]);
        } else {
            $rec = TechSpecList::find($request->cid);
            // dd($request->all());

            $img = $request->file('pic');
            $newImageName = $img->getClientOriginalName();
            $filename =  Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);

            $image_resize = Image::make($img->getRealPath());
            // $image_resize->resize(150, 150);
            $img->move(public_path('web/images/webhosting/'), $filename);

            $rec->title_id = $request->title_id;
            $rec->pic = $filename;
            $rec->list = $request->list;
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Technical List Updated successfully', 'data'=> $rec]);
        }
    }
    function delete_tech($id, $slug)
    {
        $fetch = TechSpec::find($id);
        if ($fetch) {
            TechSpecList::where('title_id', $id)->delete();
            TechSpec::find($id)->delete();
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success'=>true,'message' => 'Technical Feature deleted successfully']);
    }

    function delete_tech_list($id, $slug)
    {
        $fetch = TechSpecList::find($id);
        if ($fetch) {
            TechSpecList::where('id', $id)->delete();
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success'=>true,'message' => 'Technical list deleted successfully']);
    }
    function add_assurance_card(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new VnetAssurance();
            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->slug = $request->slug;
            $rec->menu_type = 'WEBHOSTING';
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Assurance Card Added successfully', 'data'=> $rec]);
        } else {
            $rec = VnetAssurance::find($request->cid);
            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->slug = $request->slug;
            $rec->menu_type = 'WEBHOSTING';
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Assurance Card Updated successfully', 'data'=> $rec]);
        }
    }
    function add_assurance_card_list(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new VnetAssuranceLists();
            $rec->title_id = $request->card_id;
            $rec->list = $request->list;
            $rec->slug = $request->slug;
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Assurance List Added successfully', 'data'=> $rec]);
        } else {
            $rec = VnetAssuranceLists::find($request->cid);
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->slug = $request->slug;
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Assurance List Updated successfully', 'data'=> $rec]);
        }
    }
    function delete_assurance($id, $slug)
    {
        $fetch = VnetAssurance::find($id);
        if ($fetch) {
            VnetAssuranceLists::where('title_id', $id)->delete();
            VnetAssurance::find($id)->delete();
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success'=>true,'message' => 'Assurance Card deleted successfully']);
    }
    function delete_assurance_list($id)
    {
        $fetch = VnetAssuranceLists::find($id);
        if ($fetch) {
            VnetAssuranceLists::where('id', $id)->delete();
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success'=>true,'message' => 'Assurance list deleted successfully']);
    }

    function delete_migration($id , $slug)
    {
        WebhostingFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Migration deleted successfully']);
    }
    function delete_benefits($id , $slug)
    {
        WebhostingFeature::find($id)->delete();
        session()->put('success', 'Deleted');
        return redirect('admin/webhosting/edit/' . $slug);
    }

    // all section data darg and drop
    public function storesectiondataOrder(Request $request)
    {
    //   dd($request->all());
        $position = $request->data_position;
        $i = 1;
        foreach ($position as $k => $v) {
            $section = WebhostingFeature::where('id', $v)->first();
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
    // assurance data darg and drop
    public function storassurancedataOrder(Request $request)
    {
    //   dd($request->all());
        $assuranceposition = $request->data_position;
        $i = 1;
        foreach ($assuranceposition as $k => $assurancepositions) {
            $assurance = VnetAssurance::where('id', $assurancepositions)->first();
            $assurance->update([
                'data_position' => $i,
            ]);
            $i++;
        }
        // session()->flash('success', 'Assurance Data Order Updated successfully!');
        // return response()->json([
        //     'success' => 'Assurance Feature Data Updated Successfully!',
        //     'title' => 'Assurance',
        //     'type' => 'update',
        // ]);
    }

}
