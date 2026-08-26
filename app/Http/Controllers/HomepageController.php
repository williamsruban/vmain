<?php

namespace App\Http\Controllers;

use App\Models\HomePage;
use App\Models\HomepageFeature;
use App\Models\Slider;
use App\Models\SliderList;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use App\Models\MakeMoney;
use App\Models\MakeMoneyList;
use App\Models\MigrateUs;
use App\Models\MigrateUsList;

class HomepageController extends Controller
{
    function index()
    {
        $data = HomePage::find(1);
        return view('admin.home.home-edit', ['single' => $data]);
    }
    //GLOBAL Updater
    function updater_Single($title, $request)
    {
        HomePage::where('id', 1)->update(array(
            $title => $request->desc,
        ));
    }
    function updater_Single_Title($title,$orange_title, $request)
    {
        HomePage::where('id', 1)->update(array(
            $title => $request->title,
            $orange_title => $request->orange_title,
        ));
    }

    function ImageCardAdd($request, $type, $width, $height)
    {
        //dd($request->all());
        if ($request->cid == "0") {
            try {

                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/home/'), $filename);

                $rec = new HomepageFeature();
                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->icon = $request->icon;
                $rec->pic = $filename;
                $rec->feature_type = $type;
                $rec->link = $request->weblink;
                $rec->slug = 'home';
                $rec->status = 1;
                //dd($rec);
                $rec->save();
                return $rec;
                // session()->put('success', ' Added Successfully');
                // return redirect('admin/homepage/edit');
            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
                return redirect('admin/homepage/edit');
            }
        } else {

            $rec = HomepageFeature::find($request->cid);
            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/home/'), $filename);

                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->icon = $request->icon;
                $rec->pic = $filename;
                $rec->feature_type = $type;
                $rec->link = $request->weblink;
                $rec->slug = 'home';
                $rec->status = 1;
                $rec->save();
                return $rec;
            } else {
                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->icon = $request->icon;
                $rec->pic = $request->old_pic;
                $rec->feature_type = $type;
                $rec->link = $request->weblink;
                $rec->slug = 'home';
                $rec->status = 1;
                $rec->save();
                return $rec;
            }
            // session()->put('success', 'update Successfully');
            // return redirect('admin/homepage/edit');
        }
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
                if (!empty($request->responsive_img)) {
                    $img = $request->responsive_img;
                    $newImageName = $img->getClientOriginalName();

                    //add timestamp to stop duplication
                    $filenameresponsive =  Carbon::now()->timestamp . '_' . $newImageName;
                    $filenameresponsive = preg_replace('/\s+/', '', $filenameresponsive);
                    $image_resize = Image::make($img->getRealPath());
                    $image_resize->save(public_path('web/images/slider/') . $filenameresponsive);
                }
                $rec = new Slider();
                $rec->title = ucfirst($request->title);
                $rec->subtitle = strtolower($request->subtitle);
                $rec->link = $request->link;
                $rec->pic = empty($request->pic) == true ? null :  $filename;
                $rec->slider_bg = empty($request->slider_bg) == true ? null :  $filenamebg;
                $rec->bg_color = $request->bg_color;
                $rec->menu_type = 'HOME';
                $rec->slug = 'home';
                $rec->text_position = $request->text_position;
                $rec->title_color = $request->title_color;
                $rec->sub_title_color = $request->sub_title_color;
                $rec->list_color = $request->list_color;
                $rec->column_number = $request->column_number;
                $rec->btn_clr = $request->button_color;
                $rec->btn_text_clr = $request->button_text_color;
                $rec->btn_text = $request->button_text;
                $rec->responsive_img =  empty($request->responsive_img) == true ? null :  $filenameresponsive;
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
            $rec->menu_type = 'HOME';
            $rec->slug = 'home';
            $rec->text_position = $request->text_position;
            $rec->title_color = $request->title_color;
            $rec->sub_title_color = $request->sub_title_color;
            $rec->list_color = $request->list_color;
            $rec->column_number = $request->column_number;
            $rec->btn_clr = $request->button_color;
            $rec->btn_text_clr = $request->button_text_color;
            $rec->btn_text = $request->button_text;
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
            if (!empty($request->responsive_img)) {
                $img = $request->responsive_img;
                $newImageName = $img->getClientOriginalName();
                $filenameresponsive =  Carbon::now()->timestamp . '_' . $newImageName;
                $filenameresponsive = preg_replace('/\s+/', '', $filenameresponsive);
                $image_resize = Image::make($img->getRealPath());
                $image_resize->save(public_path('web/images/slider/') . $filenameresponsive);
                $rec->responsive_img = $filenameresponsive;
            } 
            else {
                $rec->responsive_img = $request->old_slider_responsive;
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
            $rec->slug = 'home';
            $rec->save();
            // session()->put('success', 'Added');
            // return redirect('admin/homepage/edit/');
            return response()->json(['success'=>true, 'message' => 'Added successfully' , 'data'=> $rec]);
        } else {
            $rec = SliderList::find($request->cid);
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->slug = 'home';
            $rec->save();
            session()->put('success', 'Update');
            return redirect('admin/homepage/edit/');
        }
    }
    function delete_slider_list($id)
    {
        // $fetch = Slider::find($id);
        // // dd($fetch);
        // if ($fetch) {
            Slider::where('id', $id)->delete();
            session()->put('success', 'Deleted');
        // } else {
        //     session()->put('error', 'Error');
        // }
        // return redirect('admin/homepage/edit/');
        return response()->json(['success'=>true, 'message' => 'Slider deleted successfully']);
    }
    function migSlider(Request $request)
    {
        if ($request->cid == "0") {
            try {
                if ($request->title == null && $request->subtitle == null && $request->link == null) {
                    session()->put('question', 'Atleast Add Some Info to Slider');
                    return redirect('admin/homepage/edit');
                }
                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();

                //add timestamp to stop duplication
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());
                $image_resize->save(public_path('web/images/slider/') . $filename);

                $rec = new Slider();
                $rec->title = ucfirst($request->title);
                $rec->subtitle = strtolower($request->subtitle);
                $rec->link = $request->link;
                $rec->pic = $filename;
                $rec->menu_type = 'MIGRATEUS';
                $rec->slug = 'home';
                $rec->save();

                session()->put('success', 'Slider Added Successfully');
                return redirect('admin/homepage/edit');
            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
                return redirect('admin/homepage/edit');
            }
        } else {
            $rec = Slider::find($request->cid);
            if ($request->pic) {
                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();

                //add timestamp to stop duplication
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());
                $image_resize->save(public_path('web/images/slider/') . $filename);

                $rec->title = ucfirst($request->title);
                $rec->subtitle = strtolower($request->subtitle);
                $rec->link = $request->link;
                $rec->pic = $filename;
                $rec->menu_type = 'MIGRATEUS';
                $rec->slug = 'home';
                $rec->save();
            } else {
                $rec->title = ucfirst($request->title);
                $rec->subtitle = strtolower($request->subtitle);
                $rec->link = $request->link;
                $rec->pic = $request->old_pic;
                $rec->menu_type = 'MIGRATEUS';
                $rec->slug = 'home';
                $rec->save();
            }
            session()->put('success', 'Slider update Successfully');
            return redirect('admin/homepage/edit');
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
    // function delete_slider($id)
    // {
    //     $data = Slider::find($id);
    //     Slider::find($id)->delete();
    //     if ($data->pic !== null) {
    //         unlink('web/images/slider/' . $data->pic);
    //     }
    //     session()->put('success', 'Slider Deleted Successfully');
    //     return redirect('admin/homepage/edit');
    // }
    function CardAdd($request, $type)
    {
        if ($request->cid == "0") {

            $rec = new HomepageFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->keyword = $request->keyword;
            $rec->feature_type = $type;
            $rec->slug = 'home';
            $rec->status = 1;
            $rec->save();
            return $rec;
        } else {
            $rec = HomepageFeature::find($request->cid);

            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->keyword = $request->keyword;
            $rec->feature_type = $type;
            $rec->slug = 'home';
            $rec->status = 1;
            $rec->save();
            return $rec;
        }
    }
    function updaterDual($title, $desc, $orange_title, $request)
    {
        HomePage::where('id', 1)->update(array(
            $title => $request->title,
            $desc => $request->desc,
            $orange_title => $request->orange_title
        ));
    }
    function updaterDualwithLink($title, $desc,$link, $orange_title, $request)
    {
        HomePage::where('id', 1)->update(array(
            $title => $request->title,
            $desc => $request->desc,
            $link => $request->link,
            $orange_title => $request->orange_title,
        ));
    }
    function updaterFAQ($title, $pic, $orange_title, $request)
    {
        if ($request->pic) {
            $img = $request->pic;
            $newImageName = $img->getClientOriginalName();
            $filename =  Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);
            $img->move(public_path('web/images/home/'), $filename);
        }
        HomePage::where('id', 1)->update(array(
            $title => $request->title,
            $pic => $filename,
            $orange_title => $request->orange_title,
        ));
        $updatedData = HomePage::find(1);
        return $updatedData;
    }

    function FeatureDelete($id)
    {
        // dd($id);
        HomepageFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Card deleted successfully']);
    }
    function ImageFeatureDelete($id)
    {
        $data = HomepageFeature::find($id);
        // unlink('web/images/home/'.$data->pic);
        HomepageFeature::find($id)->delete();
        // session()->put('success', 'Deleted');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Card deleted successfully']);
    }
    //GLOBAL UPDATER ENDS
    function update_banner(Request $request)
    {
        $this->updater_Single('banner_desc', $request);
        session()->put('success', 'Update Done');
        return redirect('admin/homepage/edit');
    }
    function update_product_heading(Request $request)
    {
        // dd($request->all());
        $this->updaterDual('product_title', 'product_desc','product_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title updated successfully']);
    }
    function update_offer_heading(Request $request)
    {
        // dd($request->all());
        $this->updaterDual('offer_title', 'offer_desc','offer_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Offer title update successfully']);
    }
    function update_different_heading(Request $request)
    {
        $this->updaterDual('different_title', 'different_desc','different_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title update successfully']);
    }
    function update_money_heading(Request $request)
    {
        $this->updaterDualwithLink('money_title', 'money_desc','link','money_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title update successfully']);
    }
    function update_addon_heading(Request $request)
    {
        $this->updaterDual('addon_title', 'addon_desc','addon_orange_title', $request);
        // session()->put('success', 'Update Done');
        return response()->json(['success'=>true, 'message' => 'Title updated successfully']);
        // return redirect('admin/homepage/edit');
    }
    function update_backup_heading(Request $request)
    {
        $this->updaterDual('backup_title', 'backup_desc','backup_orange_title', $request);
        session()->put('success', 'Update Done');
        return redirect('admin/homepage/edit');
    }
    function update_techspec_heading(Request $request)
    {
        
        $this->updater_Single_Title('tech_spec_title','tech_spec_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title Updated Successfully']);
    }

    function update_promise_heading(Request $request)
    {
        $this->updaterDual('extra_promise_title', 'extra_promise_desc','extra_promise_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title update successfully']);
    }
    function update_anytime_heading(Request $request)
    {
        $this->updaterDual('support_title', 'support_desc', $request);
        session()->put('success', 'Update Done');
        return redirect('admin/homepage/edit');
    }
    function update_advantage_heading(Request $request)
    {
        $this->updaterDual('advantage_title', 'advantage_desc','advantage_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title update successfully']);
    }
    function update_whyus_heading(Request $request)
    {
        // dd($request->all());
        $this->updaterDual('why_us_title', 'why_us_desc','why_us_orange_title', $request);
        // session()->put('success', 'Update Done');
        return response()->json(['success'=>true, 'message' => 'Title update successfully']);
        // return redirect('admin/homepage/edit');
    }
    function update_migrateus_heading(Request $request)
    {
        $this->updaterDual('why_mig_us_title', 'why_mig_us_desc','why_mig_us_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title update successfully']);
    }
    function update_testimonial_heading(Request $request)
    {
        $this->updaterDual('testimonial_title', 'testimonial_desc','testimonial_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title update successfully']);
    }
    function update_success_heading(Request $request)
    {
        $this->updaterDual('success_title', 'success_desc','success_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title updated successfully']);
    }
    function update_generalfaq_heading(Request $request)
    {
        $data = $this->updaterFAQ('general_faq_title', 'general_faq_img','general_faq_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title update successfully','data'=>$data]);
    }
    function update_reguardfaq_heading(Request $request)
    {
        $data = $this->updaterFAQ('reguard_faq_title', 'reguard_faq_img','reguard_faq_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title update successfully','data'=>$data]);
    }
    function update_supportfaq_heading(Request $request)
    {
        $data = $this->updaterFAQ('support_faq_title', 'support_faq_img','support_faq_orange_title', $request);
        // session()->put('success', 'Update Done');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Title update successfully','data'=>$data]);
    }
    ////////////////////// CARD SECTION //////////////////////////
    function add_product(Request $request)
    {
        // dd($request->all());
        $data =  $this->ImageCardAdd($request, 'PRODUCT', '190', '190');
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Product card added successfully' , 'data'=> $data]);
    }
    function add_offer_card(Request $request)
    {
        // dd($request->all());
        $data = $this->ImageCardAdd($request, 'OFFER', '190', '190');
        session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Offer card added successfully' , 'data'=> $data]);
    }
    function add_whyus_card(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'WHYCHOOSE','190', '190');
        // session()->put('success', 'ADDED ');
        return response()->json(['success'=>true, 'message' => 'Whyus card added successfully' , 'data'=> $data]);
        // return redirect('admin/homepage/edit');
    }
    function add_different_card(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'DIFFERENT', '190', '190');
        // session()->put('success', 'ADDED ');
        return response()->json(['success'=>true, 'message' => 'Different card added successfully' , 'data'=> $data]);
        // return redirect('admin/homepage/edit');
    }
    function add_advantage_card(Request $request)
    {
        $data = $this->CardAdd($request, 'ADVANTAGE');
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Advantage card added successfully' , 'data'=> $data]);
    }
    function add_migration_card(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'MIGRATION', '190', '190');
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Migration card added successfully' , 'data'=> $data]);
    }
    function add_backup(Request $request)
    {
        $this->CardAdd($request, 'FEATURE');
        session()->put('success', 'ADDED ');
        return redirect('admin/homepage/edit');
    }
    function add_vnet_card(Request $request)
    {
        $this->CardAdd($request, 'SUPPORT');
        session()->put('success', 'ADDED ');
        return redirect('admin/homepage/edit');
    }
    function add_addon_card(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'ADDON', '100', '100');
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Card added successfully' , 'data'=> $data]);
    }
    function add_techspec_card(Request $request)
    {
        // dd($request->all());
        $data = $this->CardAdd($request, 'CPANEL');
        return response()->json(['success'=>true, 'message' => 'panel card added successfully' , 'data'=> $data]);
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
    }
    function add_promise_card(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'PROMISE', '190', '190');
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Promise card added successfully' , 'data'=> $data]);
    }
    function add_anytime_card(Request $request)
    {
        $this->CardAdd($request, 'SUPPORT');
        session()->put('success', 'ADDED ');
        return redirect('admin/homepage/edit');
    }
    function add_testimonial_card(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'TESTIM', '190', '190');
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Testimonial card added successfully' , 'data'=> $data]);
    }
    function add_success_card(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'SUCCESS', '100', '100');
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Success card added successfully' , 'data'=> $data]);
    }
    function add_global_card(Request $request)
    {
        $this->ImageCardAdd($request, 'GLOBAL', '250', '150');
        session()->put('success', 'ADDED ');
        return redirect('admin/homepage/edit');
    }
    function add_generalfaq_card(Request $request)
    {
        // dd($request->all());
        $data = $this->CardAdd($request, 'GENERALFAQ');
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Genral faq card added successfully' , 'data'=> $data]);
    }
    function add_reguardfaq_card(Request $request)
    {
        $data = $this->CardAdd($request, 'REGUARDFAQ');
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
        return response()->json(['success'=>true, 'message' => 'Regaurd faq card added successfully' , 'data'=> $data]);
    }
    function add_supportfaq_card(Request $request)
    {
        // dd($request->all());
        $data = $this->CardAdd($request, 'SUPPORTFAQ');
        // session()->put('success', 'ADDED ');
        // return redirect('admin/homepage/edit');
    return response()->json(['success'=>true, 'message' => 'Support faq card added successfully' , 'data'=> $data]);
    }
    function add_seo_card(Request $request)
    {
        $data = $this->CardAdd($request, 'SEO');
        return response()->json(['success'=>true, 'message' => 'SEO card added successfully' , 'data'=> $data]);
    }
    function add_money_card(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new MakeMoney();
            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->menu_type = 'HOME';
            $rec->save();
            // session()->put('success', 'Added');
            // return redirect('admin/homepage/edit');
            return response()->json(['success'=>true, 'message' => 'Money card added successfully' , 'data'=> $rec]);
        } else {
            $rec = MakeMoney::find($request->cid);
            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->menu_type = 'HOME';
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Money card update successfully' , 'data'=> $rec]);
            // session()->put('success', 'Update');
            // return redirect('admin/homepage/edit');
        }
    }
    function add_money_card_list(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new MakeMoneyList();
            $rec->title_id = $request->card_id;
            $rec->list = $request->list;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Added', 'data'=>$rec]);
            // session()->put('success', 'Added');
            // return redirect('admin/homepage/edit');
        } else {
            $rec = MakeMoneyList::find($request->cid);
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Update', 'data'=>$rec]);
            // session()->put('success', 'Update');
            // return redirect('admin/homepage/edit');
        }
    }
    function delete_money($id)
    {
        $fetch = MakeMoney::find($id);
        if ($fetch) {
            MakeMoneyList::where('title_id', $id)->delete();
            MakeMoney::find($id)->delete();
            return response()->json(['success'=>true, 'message' => 'Money card deleted successfully']);
            // session()->put('success', 'Deleted');
        } else {
            session()->put('error', 'Error');
        }
        return redirect('admin/homepage/edit');
    }
    function delete_money_list($id)
    {
        $fetch = MakeMoneyList::find($id);
        if ($fetch) {
            MakeMoneyList::where('id', $id)->delete();
            return response()->json(['success'=>true, 'message' => 'Deleted']);
            // session()->put('success', 'Deleted');
        } else {
            session()->put('error', 'Error');
        }
        return redirect('admin/homepage/edit');
    }
    function add_migratus_card(Request $request)
    {
        if ($request->cid == "0") {
            try {

                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/home/'), $filename);

                $rec = new MigrateUs();
                $rec->title = $request->title;
                $rec->link = $request->link;
                $rec->pic = $filename;
                $rec->menu_type = 'HOME';
                $rec->save();
                return response()->json(['success'=>true, 'message' => 'Why migrate card added successfully' , 'data'=> $rec]);
                // session()->put('success', ' Added Successfully');
                // return redirect('admin/homepage/edit');
            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
                return redirect('admin/homepage/edit');
            }
        } else {
            $rec = MigrateUs::find($request->cid);
            // dd($request->all());
            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/home/'), $filename);

                $rec->title = $request->title;
                $rec->pic = $filename;
                $rec->link = $request->link;
                $rec->menu_type = 'HOME';
                $rec->save();
            } else {
                $rec->title = $request->title;
                $rec->pic = $request->old_pic;
                $rec->link = $request->link;
                $rec->menu_type = 'HOME';
                $rec->save();
            }
            return response()->json(['success'=>true, 'message' => 'Why migrate card update successfully' , 'data'=> $rec]);
            // session()->put('success', 'update Successfully');
            // return redirect('admin/homepage/edit');

        }
    }
    function add_migratus_card_list(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new MigrateUsList();
            $rec->title_id = $request->card_id;
            $rec->list = $request->list;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Added' , 'data'=> $rec]);
            // session()->put('success', 'Added');
            // return redirect('admin/homepage/edit');
        } else {
            $rec = MigrateUsList::find($request->cid);
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'Update' , 'data'=> $rec]);
            // session()->put('success', 'Update');
            // return redirect('admin/homepage/edit');
        }
    }
    function delete_migrateus($id)
    {
        $fetch = MigrateUs::find($id);
        if ($fetch) {
            MigrateUsList::where('title_id', $id)->delete();
            MigrateUs::find($id)->delete();
            // session()->put('success', 'Deleted');
            return response()->json(['success'=>true, 'message' => 'Card deleted successfully',]);
        } else {
            session()->put('error', 'Error');
        }
        return redirect('admin/homepage/edit');
    }
    function delete_migrateus_list($id)
    {
        $fetch = MigrateUsList::find($id);
        if ($fetch) {
            MigrateUsList::where('id', $id)->delete();
            return response()->json(['success'=>true, 'message' => 'Deleted successfully',]);
            // session()->put('success', 'Deleted');
        } else {
            session()->put('error', 'Error');
        }
        return redirect('admin/homepage/edit');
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
        session()->flash('success', 'Slider Data Order Updated successfully!');
        return response()->json([
            'success' => 'Slider Data  Updated Successfully!',
            'title' => 'Slider',
            'type' => 'update',
        ]);
    }


    // all section data darg and drop
    public function storesectiondataOrder(Request $request)
    {
    //   dd($request->all());
        $position = $request->data_position;
        $i = 1;
        foreach ($position as $k => $v) {
            $section = HomepageFeature::where('id', $v)->first();
            $section->update([
                'data_position' => $i,
            ]);
            // dd($section);
            $i++;
        }
        session()->flash('success', 'Section Data Order Updated successfully!');
        return response()->json([
            'success' => 'Section Data  Updated Successfully!',
            'title' => 'Section',
            'type' => 'update',
        ]);
    }

    // Make Money data darg and drop
    public function storemoneydataOrder(Request $request)
    {
    //   dd($request->all());
        $moneyposition = $request->data_position;
        $i = 1;
        foreach ($moneyposition as $k => $moneypositions) {
            $money = MakeMoney::where('id', $moneypositions)->first();
            $money->update([
                'data_position' => $i,
            ]);
            $i++;
        }
        session()->flash('success', 'Make Money Data Order Updated successfully!');
        return response()->json([
            'success' => 'Make Money Data Updated Successfully!',
            'title' => 'Money',
            'type' => 'update',
        ]);
    }
    // assurance data darg and drop
    public function storemigratedataOrder(Request $request)
    {
    //   dd($request->all());
        $migrateusposition = $request->data_position;
        $i = 1;
        foreach ($migrateusposition as $k => $migrateuspositions) {
            $migrateus = MigrateUs::where('id', $migrateuspositions)->first();
            $migrateus->update([
                'data_position' => $i,
            ]);
            $i++;
        }
        session()->flash('success', 'Migrate US Data Order Updated successfully!');
        return response()->json([
            'success' => 'Migrate US Data Updated Successfully!',
            'title' => 'Assurance',
            'type' => 'update',
        ]);
    }
}
