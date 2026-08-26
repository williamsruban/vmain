<?php

namespace App\Http\Controllers;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Http;
use App\Models\SSLCertificateSingleContent;
use App\Models\SSLCertificateFeature;
use App\Models\Slider;
use App\Models\SliderList;

class SSLController extends Controller
{
    function index()
    {
        $sslallsubemnu = Http::post(env('MENU_API').'/api/submenu', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'menu_id' => 14,
        ]);
        $submenudata = json_decode($sslallsubemnu);
        $submenu = $submenudata->data->submenu;
        return view('admin.ssl.ssl-list', ['submenu' => $submenu]);
    }
    function edit($slug)
    {
        $single = SSLCertificateSingleContent::where('slug', $slug)->first();
        return view('admin.ssl.ssl-edit', [
            'slug' => $slug,
            'single' => $single
        ]);
    }
    function updaterDual($title, $desc,$orange_title, $request)
    {
        // $current_slug = SSLCertificateSingleContent::where('slug', request('slug'))->first();
        // if ($current_slug === null) {
        //     $current_slug = SSLCertificateSingleContent::create(['slug' => request('slug')]);
        // }
        // $get_current_id = $current_slug->id;

        // SSLCertificateSingleContent::where('id', $get_current_id)->update(array(
        //     $title => $request->title,
        //     $desc => $request->desc,
        //     $orange_title => $request->orange_title,
        // ));
        $current_slug = SSLCertificateSingleContent::where('slug', $request->slug)->first();

        if ($current_slug === null) {
            $current_slug = SSLCertificateSingleContent::create(['slug' => $request->slug]);
        }
    
        $rec = SSLCertificateSingleContent::find($current_slug->id);
    
        $rec->$title = $request->title;
        $rec->$orange_title = $request->orange_title;
        $rec->$desc = $request->desc;
    
        $rec->save();
    
        return $rec;
    }
    // Choose page
    function AddBrand(Request $request, $slug)
    {  // Validate the request data if needed
        // dd($request->all());
        $request->validate([
            'ssl_page' => 'required|in:brand,product', // Ensure ssl_page is one of 'brand' or 'product'
        ]);

        // Check and save the selected page in your database or perform other actions
        if ($request->cid == "0") {
            // Create a new record
            $rec = new SSLCertificateSingleContent();
            $rec->slug = $request->slug;
            $rec->ssl_page = $request->ssl_page;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'SSL Selected Page Add successfully!' , 'data'=> $rec]);
        }
        else {
            // Update an existing record
            // dd($request->cid);
            $rec = SSLCertificateSingleContent::find($request->cid);
            $rec->slug = $request->slug;
            $rec->ssl_page = $request->ssl_page;
            $rec->save();
            return response()->json(['success'=>true, 'message' => 'SSL Selected Page Add successfully!' , 'data'=> $rec]);
        }

        // return redirect('admin/ssl/edit/' . $slug ?? '')->with('success_message', 'Add successfully!');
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
                $rec->menu_type = 'SSL';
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
            $rec->menu_type = 'SSL';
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
    // function delete_slider($id, $slug)
    // {
    //     Slider::find($id)->delete();
    //     session()->put('success', 'Deleted');
    //     return redirect('admin/ssl/edit/' . $slug);
    // }

    function CardAdd($request, $type)
    {
        // dd($request->all());
        if ($request->cid == "0") {

            $rec = new SSLCertificateFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->keyword = $request->keyword;
            $rec->link = $request->link;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return $rec;
        } else {
            $rec = SSLCertificateFeature::find($request->cid);

            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->keyword = $request->keyword;
            $rec->link = $request->link;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return $rec;
        }
    }

    function ImageCardAdd($request, $type)
    {
        if ($request->cid == "0") {
            try {
                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/ssl/'), $filename);

                $rec = new SSLCertificateFeature();
                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->list = $request->list;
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

            $rec = SSLCertificateFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/ssl/'), $filename);

                $rec->title = $request->title;
                $rec->orange_title = $request->orange_title;
                $rec->desc = $request->desc;
                $rec->icon = $request->icon;
                $rec->list = $request->list;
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
                $rec->list = $request->list;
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

    // benefits of ssl

    function add_benefits(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'BENEFITS');
        return response()->json(['success'=>true, 'message' => 'BENEFITS card added successfully' , 'data'=> $data]);
    }

    // update benefits title
    function update_benefits_heading(Request $request)
    {
        $data = $this->updaterDual('benefits_title', 'benefits_desc','benefits_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Benefits card Updated successfully' , 'data'=> $data]);
    }

    function BenefitDelete($id , $slug)
    {
        // dd($id);
        SSLCertificateFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Benefits deleted successfully']);
    }

    // our best ssl certificate

    function add_certificate(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'CERTIFICATES');
        return response()->json(['success'=>true, 'message' => 'Certificates card added successfully' , 'data'=> $data]);
    }

    // update certificate title
    function update_certificate_heading(Request $request)
    {
        $data = $this->updaterDual('ssl_certificate_title', 'ssl_certificate_desc','ssl_certificate_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Certificates card Updated successfully' , 'data'=> $data]);
    }

    function CertificateDelete($id,$slug)
    {
        // dd($id);
        SSLCertificateFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Certificates deleted successfully']);
    }

    // DV certificate

    function add_dvcertificate(Request $request)
    {
        $data = $this->ImageCardAdd($request, 'DVCERTIFICATES');
        return response()->json(['success'=>true, 'message' => 'DV Certificates card added successfully' , 'data'=> $data]);
    }

    // update certificate title
    function update_dvcertificate_heading(Request $request)
    {
        $data = $this->updaterDual('ssl_dvcertificate_title', 'ssl_dvcertificate_desc','ssl_dvcertificate_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'DV Certificates card Updated successfully' , 'data'=> $data]);
        
    }

    function DVcertificateDelete($id,$slug)
    {
        // dd($id);
        SSLCertificateFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'DV Certificates deleted successfully']);
    }


    // SSL Installation

    function add_installation(Request $request)
    {
        // dd($request->all());
        $data = $this->ImageCardAdd($request, 'INSTALLATION');
        return response()->json(['success'=>true, 'message' => 'INSTALLATION card added successfully' , 'data'=> $data]);
    }

    function update_price_heading(Request $request)
    {
        $data = $this->updaterDual('price_title', 'price_desc','price_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Price card Updated successfully' , 'data'=> $data]);
    }

    // update installation title
    function update_installation_heading(Request $request)
    {
        $data = $this->updaterDual('ssl_installation_title', 'ssl_installation_desc','ssl_installation_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Installation card Updated successfully' , 'data'=> $data]);
    }

    function InstallationDelete($id,$slug)
    {
        // dd($id);
        SSLCertificateFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Installation deleted successfully']);
    }



    // support

    function update_support_heading(Request $request)
    {
        $data = $this->updaterDual('support_title', 'support_desc','support_orange_title', $request);
        return response()->json(['success'=>true, 'message' => 'Support card Updated successfully' , 'data'=> $data]);
    }

    function add_support_card(Request $request)
    {
        $this->CardAdd($request, 'SUPPORT');
        session()->put('success', 'ADDED ');
        return redirect('admin/ssl/edit/' . $request->slug);
    }
    function update_pricing_heading(Request $request)
    {
        $existingRecord = SSLCertificateFeature::where('feature_type', 'PRICING')->where('slug', $request->slug)->first();
        if ($existingRecord) {
            // Update existing record
            $existingRecord->desc = $request->heading;
            $existingRecord->save();
    
            return response()->json(['success'=>true, 'message' => 'Data updated successfully', 'data' => $existingRecord]);
        } else {
            // Create new record
            $rec = new SSLCertificateFeature();
            $rec->feature_type = 'PRICING';
            $rec->desc = $request->heading;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            
            return response()->json(['success'=>true, 'message' => 'New data created successfully', 'data'=>$rec]);
        }
    }

    function supportDelete($id, $slug)
    {
        // dd($id);
        SSLCertificateFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Data deleted successfully']);
    }

    function add_anytime_card(Request $request)
    {
        $data = $this->CardAdd($request, 'ANYTIME');
        return response()->json(['success'=>true, 'message' => '24*7 card added successfully' , 'data'=> $data]);
    }

    function add_seo_card(Request $request)
    {
        $data = $this->CardAdd($request, 'SEO');
        return response()->json(['success'=>true, 'message' => 'SEO card added successfully' , 'data'=> $data]);
    }

    // all section data darg and drop
    public function storesectiondataOrder(Request $request)
    {
    //   dd($request->all());
        $position = $request->data_position;
        $i = 1;
        foreach ($position as $k => $v) {
            $section = SSLCertificateFeature::where('id', $v)->first();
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
