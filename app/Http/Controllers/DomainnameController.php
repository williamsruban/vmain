<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DomainnamesFeature;
use App\Models\DomainnamesSignleContent;
use App\Models\Slider;
use App\Models\SliderList;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Intervention\Image\Facades\Image;


class DomainnameController extends Controller
{
    function index()
    {
        $webHoastingAllSubmenu = Http::post(env('MENU_API') . '/api/submenu', [
            'email' => 'dev@vnetindia.in',
            'apikey' => '$2y$10$xK8UXXHWaxj7w6QxsTZSW.Foad3TQ9/3zJQ2n4L6A5peP0DZ44BKu',
            'menu_id' => 1,
        ]);

        $submenudata = json_decode($webHoastingAllSubmenu);
        $submenu = $submenudata->data->submenu;
        return view('admin.domain.domain-list', ['submenu' => $submenu]);
    }

    function CardAdd($request, $type)
    {
        // dd($request);
        // dd($request->image);
        // if ($request->cid == "0") {
        //     $rec = new DomainnamesFeature();
        //     $rec->title = $request->title;
        //     $rec->orange_title = $request->orange_title;
        //     $rec->desc = $request->desc;
        //     $rec->link = $request->link;
        //     $rec->icon = $request->icon;
        //     $rec->keyword = $request->keyword;
        //     $rec->feature_type = $type;
        //     $rec->slug = $request->slug;
        //     $rec->status = 1;
        //     $rec->pic = $request->pic;
        //     $rec->save();
        //     return $rec;
        // } else {

        //     $rec = DomainnamesFeature::find($request->cid);

        //     $rec->title = $request->title;
        //     $rec->orange_title = $request->orange_title;
        //     $rec->desc = $request->desc;
        //     $rec->link = $request->link;
        //     $rec->icon = $request->icon;
        //     $rec->keyword = $request->keyword;
        //     $rec->feature_type = $type;
        //     $rec->slug = $request->slug;
        //     $rec->status = 1;
        //     $rec->save();
        //     return $rec;
        // }
        // Handle image upload if a new image is provided
        $imagePath = null;
        $fileName = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = public_path('web/images');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move($path, $fileName);
            // $imagePath = $request->file('image')->store('images', 'public'); // Store the image
        }

        // Check if we are creating a new record or updating an existing one
        if ($request->cid == "0") {
            $rec = new DomainnamesFeature();
        } else {
            $rec = DomainnamesFeature::find($request->cid);
        }

        // Update the record's fields
        $rec->title = $request->title;
        $rec->orange_title = $request->orange_title;
        $rec->desc = $request->desc;
        $rec->link = $request->link;
        $rec->icon = $request->icon;
        $rec->keyword = $request->keyword;
        $rec->feature_type = $type; // Make sure $type is defined somewhere in your method
        $rec->slug = $request->slug;
        $rec->status = 1;
        $rec->domain_extension = $request->domainextension;
        $rec->domain_new_price = $request->domainprice;
        $rec->domain_renew_price = $request->domainrenewprice;
        $rec->domain_transfer_price = $request->transferprice;

        // Only update the pic if an image was uploaded
        if ($fileName) {
            $rec->pic = $fileName; // Store the image path in the record
        }

        $rec->save();
        // dd($rec); // Save the record
        return $rec;
    }


    function updaterDual($title, $desc, $orange_title, $request)
    {
        $current_slug = DomainnamesSignleContent::where('slug', $request->slug)->first();

        if ($current_slug === null) {
            $current_slug = DomainnamesSignleContent::create(['slug' => $request->slug]);
        }

        $rec = DomainnamesSignleContent::find($current_slug->id);

        $rec->$title = $request->title;
        $rec->$orange_title = $request->orange_title;
        $rec->$desc = $request->desc;

        $rec->save();

        return $rec;
    }

    function edit($slug)
    {
        $single = DomainnamesSignleContent::where('slug', $slug)->first();
        return view('admin.domain.domain-edit', [
            'slug' => $slug,
            'single' => $single
        ]);
    }// $rec->menu_type = '';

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
                $rec->menu_type = 'DOMAIN';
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
            $rec->menu_type = 'DOMAIN';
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
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success' => true, 'message' => 'Slider deleted successfully']);
    }

    function delete_slider_list($id)
    {
        $fetch = SliderList::find($id);
        if ($fetch) {
            SliderList::where('id', $id)->delete();
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success' => true, 'message' => 'Slider list deleted successfully']);
    }

    function add_anytime_card(Request $request)
    {
        $data = $this->CardAdd($request, 'ANYTIME');
        return response()->json(['success' => true, 'message' => 'Support card added successfully', 'data' => $data]);
    }

    function FeatureDelete($id, $slug)
    {
        DomainnamesFeature::find($id)->delete();
        return response()->json(['success' => true, 'message' => 'Data deleted successfully']);
    }

    function update_anytime_heading(Request $request)
    {
        $data = $this->updaterDual('support_title', 'support_desc', 'support_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Support card Updated successfully', 'data' => $data]);
    }

    function update_support_heading(Request $request)
    {
        $data = $this->updaterDual('why_vnet_title', 'why_vnet_desc', 'why_vnet_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Support card Updated successfully', 'data' => $data]);
    }

    function update_renewdomain_heading(Request $request)
    {
        $data = $this->updaterDual('renew_domain_title', 'renew_domain_desc', 'renew_domain_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Renew Domain Steps Card Updated successfully', 'data' => $data]);
    }
    function update_domain_heading(Request $request)
    {
        $data = $this->updaterDual('domain_title', 'domain_desc', 'domain_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Domain Card Updated successfully', 'data' => $data]);
    }

    function update_popular_domain_heading(Request $request)
    {
        $data = $this->updaterDual('price_title', 'price_desc', 'price_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Popular Domain Price Card Updated successfully', 'data' => $data]);
    }

    function update_more_domain_heading(Request $request)
    {
        $data = $this->updaterDual('more_domain_title', 'more_domain_desc', 'more_domain_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Card Updated successfully', 'data' => $data]);
    }
    function update_popular_have_a_domain_heading(Request $request)
    {
        $data = $this->updaterDual('addon_title', 'addon_desc', 'addon_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Card Updated successfully', 'data' => $data]);
    }


    function update_perfect_domain_card(Request $request)
    {
        $data = $this->updaterDual('perfect_domain_title', 'perfect_domain_desc', 'perfect_domain_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Card Updated successfully', 'data' => $data]);
    }

    function update_transfer_domain_heading(Request $request)
    {
        $data = $this->updaterDual('transfer_domain_title', 'transfer_domain_desc', 'transfer_domain_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Card Updated successfully', 'data' => $data]);
    }

    function update_cost_of_price(Request $request)
    {
        $data = $this->updaterDual('cost_of_domain_title', 'cost_of_domain_desc', 'cost_of_domain_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Card Updated successfully', 'data' => $data]);
    }
    function add_support_card(Request $request)
    {
        $data = $this->CardAdd($request, 'SUPPORT');
        return response()->json(['success' => true, 'message' => 'Support card added successfully', 'data' => $data]);
    }

    function add_renew_card(Request $request)
    {
        $data = $this->CardAdd($request, 'RENEWDOMAIN');
        return response()->json(['success' => true, 'message' => 'Renew Domain Steps Card added successfully', 'data' => $data]);
    }

    function add_domain_card(Request $request)
    {
        $data = $this->CardAdd($request, 'DOMAIN');
        return response()->json(['success' => true, 'message' => 'Domain Card added successfully', 'data' => $data]);
    }

    function add_popular_domain_card(Request $request)
    {
        $data = $this->CardAdd($request, 'POPULARDOMAIN');
        return response()->json(['success' => true, 'message' => 'Popular Domain Price Card added successfully', 'data' => $data]);
    }

    function add_more_domain_card(Request $request)
    {
        $data = $this->CardAdd($request, 'MOREDOMAIN');
        return response()->json(['success' => true, 'message' => 'Card added successfully', 'data' => $data]);
    }

    function add_have_a_domain_card(Request $request)
    {
        $data = $this->CardAdd($request, 'ABOUT');
        return response()->json(['success' => true, 'message' => 'Card added successfully', 'data' => $data]);
    }

    function add_perfect_domain_card(Request $request)
    {
        $data = $this->CardAdd($request, 'PERFECTDOMAIN');
        return response()->json(['success' => true, 'message' => 'Card added successfully', 'data' => $data]);
    }

    function add_cost_of_domain_card(Request $request)
    {
        $data = $this->CardAdd($request, 'DOMAINCOST');
        return response()->json(['success' => true, 'message' => 'Card added successfully', 'data' => $data]);
    }
    function add_transfer_domain(Request $request)
    {
        // dd($request->all());
        $data = $this->CardAdd($request, 'TRANSFERDOMAIN');
        return response()->json(['success' => true, 'message' => 'Transfer Domain Steps Card added successfully', 'data' => $data]);
    }


    function update_popular_renewal_domain_heading(Request $request)
    {
        $data = $this->updaterDual('price_title', 'price_desc', 'price_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Popular Domain Price Card Updated successfully', 'data' => $data]);
    }

    function update_more_renewal_domain_heading(Request $request)
    {
        $data = $this->updaterDual('price_title', 'price_desc', 'price_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Popular Domain Price Card Updated successfully', 'data' => $data]);
    }

    function add_popular_renewal_domain_card(Request $request)
    {
        $data = $this->CardAdd($request, 'POPULARDOMAIN');
        return response()->json(['success' => true, 'message' => 'Popular Domain Price Card added successfully', 'data' => $data]);
    }

    function add_more_renewal_domain_card(Request $request)
    {
        $data = $this->CardAdd($request, 'MOREDOMAIN');
        return response()->json(['success' => true, 'message' => 'More Domain Price Card added successfully', 'data' => $data]);
    }


    function update_popular_transfer_domain_heading(Request $request)
    {
        $data = $this->updaterDual('price_title', 'price_desc', 'price_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'Popular Domain Price Card Updated successfully', 'data' => $data]);
    }

    function update_more_transfer_domain_heading(Request $request)
    {
        $data = $this->updaterDual('more_domain_title', 'more_domain_desc', 'more_domain_orange_title', $request);
        return response()->json(['success' => true, 'message' => 'More Domain Price Card Updated successfully', 'data' => $data]);
    }


    function add_popular_transfer_domain_card(Request $request)
    {
        $data = $this->CardAdd($request, 'POPULARDOMAIN');
        return response()->json(['success' => true, 'message' => 'Popular Domain Price Card added successfully', 'data' => $data]);
    }

    function add_more_transfer_domain_card(Request $request)
    {
        $data = $this->CardAdd($request, 'MOREDOMAIN');
        return response()->json(['success' => true, 'message' => 'More Domain Price Card added successfully', 'data' => $data]);
    }
}
