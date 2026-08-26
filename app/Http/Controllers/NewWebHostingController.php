<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Faq;
use App\Models\SliderList;
use App\Models\WebhostingFeature;
use App\Models\WebhostingSingleContent;
use Carbon\Carbon;
use Exception;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Http;
use App\Models\TechSpec;
use App\Models\TechSpecList;
use App\Models\VnetAssurance;
use App\Models\VnetAssuranceLists;
use Symfony\Component\HttpFoundation\Response;

class NewWebHostingController extends Controller
{
    function edit_webhosting($slug)
    {
        $single = WebhostingSingleContent::where('slug', $slug)->first();
        return view('admin.webhosting.webhosting-new-edit', [
            'slug' => $slug,
            'single' => $single
        ]);
    }
    function ImageAdd($request, $type)
    {
        $rec = WebhostingFeature::find($request->cid);

        if ($request->pic) {
            $img = $request->file('pic');
            $newImageName = $img->getClientOriginalName();
            $filename =  Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);

            $image_resize = Image::make($img->getRealPath());
            // $image_resize->resize(150, 150);
            $img->move(public_path('web/images/webhosting/'), $filename);

            $rec->pic = $filename;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        } else {
            $img = $request->old_pic;
            $rec->feature_type = $type;
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        }
    }
    function NormaltitleCardAdd($request, $type)
    {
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
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            } else {
                $rec->title = $request->title;
                $img = $request->old_pic;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            }

            session()->put('success', ' Update Successfully');
            return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function OrangetitleCardAdd($request, $type)
    {
        $rec = WebhostingFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/webhosting/'), $filename);
                $rec->orange_title = $request->orange_title;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            } else {
                $rec->orange_title = $request->orange_title;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            }

            session()->put('success', ' Update Successfully');
            return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function DescriptionCardAdd($request, $type)
    {
        $rec = WebhostingFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/webhosting/'), $filename);
                $rec->desc = $request->desc;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            } else {
                $rec->desc = $request->desc;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            }

            session()->put('success', ' Update Successfully');
            return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function LinkCardAdd($request, $type)
    {
        $rec = WebhostingFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/webhosting/'), $filename);
                $rec->link = $request->link;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            } else {
                $rec->link = $request->link;
                $rec->feature_type = $type;
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            }

            session()->put('success', ' Update Successfully');
            return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function updaterDualTitle($title, $request)
    {
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        WebhostingSingleContent::where('id', $get_current_id)->update(array(
            $title => $request->title,
        ));
    }
    function updaterDualSubTitle($orange_title, $request)
    {
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        WebhostingSingleContent::where('id', $get_current_id)->update(array(
            $orange_title => $request->orange_title,
        ));
    }
    function updaterDualDesc($desc, $request)
    {
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        WebhostingSingleContent::where('id', $get_current_id)->update(array(
            $desc => $request->desc,
        ));
    }
    function updaterDualLink($link, $request)
    {
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        WebhostingSingleContent::where('id', $get_current_id)->update(array(
            $link => $request->link,
        ));
    }

    // add slider
    function addwebSlider(Request $request)
    {

        if ($request->cid == "0") {
            try {
                if ($request->title == null && $request->subtitle == null && $request->link == null) {
                    session()->put('question', 'Atleast Add Some Info to Slider');
                    return redirect('admin/webhosting/edit/' . $request->slug);
                }

                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();

                //add timestamp to stop duplication
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());

                // $image_resize->resize(790, 690);

                $image_resize->save(public_path('web/images/slider/') . $filename);

                $rec = new Slider();
                $rec->title = ucfirst($request->title);
                $rec->subtitle = strtolower($request->subtitle);
                $rec->link = $request->link;
                $rec->pic = $filename;
                $rec->bg_color = $request->bg_color;
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();

                return response()->json(['success'=>true,'message' => 'Slider Add Successfully', 'data'=> $rec]);
                // return redirect('admin/webhosting/edit/' . $request->slug);
            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
            }
        }
    }
    function addSlidertitle(Request $request)
    {

        if ($request->cid == "0") {
            try {
                if ($request->title == null && $request->subtitle == null && $request->link == null) {
                    session()->put('question', 'Atleast Add Some Info to Slider');
                    return redirect('admin/webhosting/edit/' . $request->slug);
                }

                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();

                //add timestamp to stop duplication
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());

                // $image_resize->resize(790, 690);

                $image_resize->save(public_path('web/images/slider/') . $filename);

                $rec = new Slider();
                $rec->title = ucfirst($request->title);
                $rec->pic = $filename;
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();

                return response()->json(['success'=>true,'message' => 'Slider Title Add Successfully', 'data'=> $rec]);
            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
                return response()->json(['error'=>true,'message' => 'Error in upload']);
            }
        } else {
            $rec = Slider::find($request->cid);

            if ($request->pic) {
                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(790, 690);
                $image_resize->save(public_path('web/images/slider/') . $filename);

                $rec->title = ucfirst($request->title);
                $rec->pic = $filename;
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();
            } else {

                $img = $request->old_pic;
                $rec->title = ucfirst($request->title);
                $rec->pic = $img;
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();
            }
            return response()->json(['success'=>true,'message' => 'Slider Title update Successfully', 'data'=> $rec]);
            // session()->put('success', 'Slider update Successfully');
            // return redirect('admin/webhosting/edit_webhosting/' . $request->slug);
      
        }
    }
    function addSlidersubtitle(Request $request)
    {

        if ($request->cid == "0") {
            try {
                if ($request->title == null && $request->subtitle == null && $request->link == null) {
                    session()->put('question', 'Atleast Add Some Info to Slider');
                    return redirect('admin/webhosting/edit/' . $request->slug);
                }

                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();

                //add timestamp to stop duplication
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());

                // $image_resize->resize(790, 690);

                $image_resize->save(public_path('web/images/slider/') . $filename);

                $rec = new Slider();
                $rec->subtitle = strtolower($request->subtitle);
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();

                return response()->json(['success'=>true,'message' => 'Slider Sub title Add Successfully', 'data'=> $rec]);
            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
            }
        } else {
            $rec = Slider::find($request->cid);

            if ($request->pic) {
                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(790, 690);
                $image_resize->save(public_path('web/images/slider/') . $filename);

                $rec->subtitle = strtolower($request->subtitle);
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();
            } else {

                $img = $request->old_pic;
                $rec->subtitle = strtolower($request->subtitle);
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();
            }
            return response()->json(['success'=>true,'message' => 'Slider Sub title update Successfully', 'data'=> $rec]);
        }
    }
    function addSliderlink(Request $request)
    {

        if ($request->cid == "0") {
            try {
                if ($request->title == null && $request->subtitle == null && $request->link == null) {
                    session()->put('question', 'Atleast Add Some Info to Slider');
                    return redirect('admin/webhosting/edit/' . $request->slug);
                }

                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();

                //add timestamp to stop duplication
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());

                // $image_resize->resize(790, 690);

                $image_resize->save(public_path('web/images/slider/') . $filename);

                $rec = new Slider();
                $rec->link = $request->link;
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();

                return response()->json(['success'=>true,'message' => 'Slider Link Add Successfully', 'data'=> $rec]);

            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
            }
        } else {
            $rec = Slider::find($request->cid);

            if ($request->pic) {
                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(790, 690);
                $image_resize->save(public_path('web/images/slider/') . $filename);

                $rec->link = $request->link;
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();
            } else {

                $img = $request->old_pic;
                $rec->link = $request->link;
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();
            }

            return response()->json(['success'=>true,'message' => 'Slider Link update Successfully', 'data'=> $rec]);

        }
    }
    function addSliderimg(Request $request)
    {

        if ($request->cid == "0") {
            try {
                if ($request->title == null && $request->subtitle == null && $request->link == null) {
                    session()->put('question', 'Atleast Add Some Info to Slider');
                    return redirect('admin/webhosting/edit/' . $request->slug);
                }

                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();

                //add timestamp to stop duplication
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());

                // $image_resize->resize(790, 690);

                $image_resize->save(public_path('web/images/slider/') . $filename);

                $rec = new Slider();
                $rec->pic = $filename;
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();

                return response()->json(['success'=>true,'message' => 'Slider Image Add Successfully', 'data'=> $rec]);

            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
            }
        } else {
            $rec = Slider::find($request->cid);

            if ($request->pic) {
                $img = $request->pic;
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);
                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(790, 690);
                $image_resize->save(public_path('web/images/slider/') . $filename);
                $rec->pic = $filename;
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();
            } else {
                $img = $request->old_pic;
                $rec->pic = $img;
                $rec->menu_type = 'WEB';
                $rec->slug = $request->slug;
                $rec->save();
            }

            return response()->json(['success'=>true,'message' => 'Slider Image update Successfully', 'data'=> $rec]);
        }
    }

    // Add Slider List
    function add_web_slider_card_list(Request $request)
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

    // Delete slider
    function delete_web_slider_list(Request $request)
    {
        $fetch = SliderList::find($request->id);
        if ($fetch) {
            SliderList::where('id', $request->id)->delete();
            session()->put('success', 'Deleted');
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success'=>true,'message' => 'Slider List deleted successfully!']);
    }
    function delete_web_slider(Request $request)
    {
        $data = Slider::find($request->id);
        if ($data) {
            SliderList::where('title_id', $request->id)->delete();
            Slider::find($request->id)->delete();
            if ($data->pic !== null) {
                unlink('web/images/slider/' . $data->pic);
            }
            return response()->json(['success'=>true,'message' => 'Slider deleted successfully!']);
        } else {
            session()->put('error', 'Error');
        }
        // return redirect('admin/webhosting/edit/' . $slug);
       
    }
    public function deletesliderTitle(Request $request, $id)
    {
        if ($request->ajax()) {
            $slide = Slider::find($id);

            if ($slide) {
                // Update the title to null
                $slide->title = ucfirst($request->title);
                $slide->save();
                return response()->json(['success'=>true,'message' => 'Slider Title deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }

        abort(403, 'Unauthorized action.');
    }
    public function deleteslidersubTitle(Request $request, $id)
    {
        if ($request->ajax()) {
            $slide = Slider::find($id);

            if ($slide) {
                // Update the title to null
                $slide->subtitle = strtolower($request->subtitle);
                $slide->save();
                return response()->json(['success'=>true,'message' => 'Slider Sub Title deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }

        abort(403, 'Unauthorized action.');
    }
    public function deletesliderLink(Request $request, $id)
    {
        if ($request->ajax()) {
            $slide = Slider::find($id);

            if ($slide) {
                // Update the title to null
                $slide->link =$request->link;
                $slide->save();
                return response()->json(['success'=>true,'message' => 'Slider Link deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletesliderImage(Request $request, $id)
    {
        if ($request->ajax()) {
            $slide = Slider::find($id);

            if ($slide) {
                $slide->pic =  $request->pic;
                $slide->save();
                return response()->json(['success'=>true,'message' => 'Slider Image deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    // Add About
    function AddwebAbout(Request $request)
    {
        // $this->ImageCardAdd($request, 'ABOUT');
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
                $rec->pic = $filename;
                $rec->feature_type = 'ABOUT';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
                return response()->json(['success'=>true,'message' => 'About data Add Successfully', 'data'=> $rec]);
            } catch (Exception $err) {
                session()->put('info', 'Error in image upload');
            }
        }
    }
    // Edit About
    function EditTitle(Request $request)
    {
        // $this->NormaltitleCardAdd($request, 'ABOUT');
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
            $rec->feature_type = 'ABOUT';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        } else {
            $rec->title = $request->title;
            $img = $request->old_pic;
            $rec->feature_type = 'ABOUT';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        }

        return response()->json(['success'=>true,'message' => 'About Title Update Successfully', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function EditOrangeTitle(Request $request)
    {
        // $this->OrangetitleCardAdd($request, 'ABOUT');
        $rec = WebhostingFeature::find($request->cid);

        if ($request->pic) {
            $img = $request->file('pic');
            $newImageName = $img->getClientOriginalName();
            $filename =  Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);

            $image_resize = Image::make($img->getRealPath());
            // $image_resize->resize(150, 150);
            $img->move(public_path('web/images/webhosting/'), $filename);
            $rec->orange_title = $request->orange_title;
            $rec->feature_type = 'ABOUT';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        } else {
            $rec->orange_title = $request->orange_title;
            $rec->feature_type = 'ABOUT';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        }
        return response()->json(['success'=>true,'message' => 'About SubTitle Update Successfully', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function EditImage(Request $request)
    {
        // $this->ImageAdd($request, 'ABOUT');
        $rec = WebhostingFeature::find($request->cid);

        if ($request->pic) {
            $img = $request->file('pic');
            $newImageName = $img->getClientOriginalName();
            $filename =  Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);

            $image_resize = Image::make($img->getRealPath());
            // $image_resize->resize(150, 150);
            $img->move(public_path('web/images/webhosting/'), $filename);

            $rec->pic = $filename;
            $rec->feature_type = 'ABOUT';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        } else {
            $img = $request->old_pic;
            $rec->feature_type = 'ABOUT';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        }
        return response()->json(['success'=>true,'message' => 'About Image Update Successfully', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit_webhosting/' . $request->slug);
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function EditDesc(Request $request)
    {
        // $this->DescriptionCardAdd($request, 'ABOUT');
        $rec = WebhostingFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/webhosting/'), $filename);
                $rec->desc = $request->desc;
                $rec->feature_type = 'ABOUT';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            } else {
                $rec->desc = $request->desc;
                $rec->feature_type = 'ABOUT';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            }
            return response()->json(['success'=>true,'message' => 'About Description Update Successfully', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    // Delete Ablout
    public function deleteaboutImage(Request $request, $id)
    {
        if ($request->ajax()) {
            $about = WebhostingFeature::find($id);

            if ($about) {
                $about->pic =  $request->pic;
                $about->save();
                return response()->json(['success'=>true,'message' => 'About Image deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deleteabouttitle(Request $request, $id)
    {
        if ($request->ajax()) {
            $about = WebhostingFeature::find($id);

            if ($about) {
                $about->title =  $request->title;
                $about->save();
                return response()->json(['success'=>true,'message' => 'About Title deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deleteaboutorangetitle(Request $request, $id)
    {
        if ($request->ajax()) {
            $about = WebhostingFeature::find($id);

            if ($about) {
                $about->orange_title =  $request->orange_title;
                $about->save();
                return response()->json(['success'=>true,'message' => 'About SubTitle deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deleteaboutdesc(Request $request, $id)
    {
        if ($request->ajax()) {
            $about = WebhostingFeature::find($id);

            if ($about) {
                $about->desc =  $request->desc;
                $about->save();
                return response()->json(['success'=>true,'message' => 'About Description deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    // Price
    function update_price_title(Request $request)
    {
        // $this->updaterDualTitle('price_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->price_title =  $request->title;
        $rec->save();
        session()->put('success', 'Update Done');
        return response()->json(['success'=>true,'message' => 'Price Title Updated successfully!', 'data'=> $rec]);
    }
    function update_price_subtitle(Request $request)
    {
        // $this->updaterDualSubTitle('price_orange_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->price_orange_title =  $request->orange_title;
        $rec->save();
        session()->put('success', 'Update Done');
        return response()->json(['success'=>true,'message' => 'Price subtitle Updated successfully!', 'data'=> $rec]);
    }
    function update_price_desc(Request $request)
    {
        // $this->updaterDualDesc('price_desc', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->price_desc =  $request->desc;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Price Desc Updated successfully!', 'data'=> $rec]);
    }
    // Why Vnet 
    function update_whyvnet_title(Request $request)
    {
        // $this->updaterDualTitle('why_vnet_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->why_vnet_title =  $request->title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Support Title Updated successfully!', 'data'=> $rec]);
    }
    function update_whyvnet_subtitle(Request $request)
    {
        // $this->updaterDualSubTitle('why_vnet_orange_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->why_vnet_orange_title =  $request->orange_title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Support subtitle Updated successfully!', 'data'=> $rec]);
    }
    function update_whyvnet_desc(Request $request)
    {
        // $this->updaterDualDesc('why_vnet_desc', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->why_vnet_desc =  $request->desc;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Support Desc Updated successfully!', 'data'=> $rec]);
    }
    function add_web_support_card(Request $request)
    {
        // $this->CardAdd($request, 'SUPPORT');
        if ($request->cid == "0") {

            $rec = new WebhostingFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->feature_type = 'SUPPORT';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        }
		else{
            $rec = WebhostingFeature::find($request->cid);

            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->feature_type = 'SUPPORT';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
		}
        return response()->json(['success'=>true,'message' => 'Support Add successfully!', 'data'=> $rec]);
    }
    function add_support_card_icon(Request $request)
    {
        $rec = WebhostingFeature::find($request->cid);
        $rec->icon = $request->icon;
        $rec->slug = $request->slug;
		$rec->feature_type = 'SUPPORT';
        $rec->save();
		dd($rec);
        return response()->json(['success'=>true,'message' => 'Support Icon Add successfully!', 'data'=> $rec]);
    }
    function add_support_card_title(Request $request)
    {
        $rec = WebhostingFeature::find($request->cid);
        $rec->title = $request->title;
        $rec->slug = $request->slug;
		$rec->feature_type = 'SUPPORT';
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Support Title Add successfully!', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit_webhosting/' . $request->slug);
    }
    function add_support_card_desc(Request $request)
    {
        $rec = WebhostingFeature::find($request->cid);
        $rec->desc = $request->desc;
        $rec->slug = $request->slug;
		$rec->feature_type = 'SUPPORT';
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Support Title Updated successfully!', 'data'=> $rec]);
    }
    // Delete support
    public function deletesupporticon(Request $request, $id)
    {
        if ($request->ajax()) {
            $support = WebhostingFeature::find($id);

            if ($support) {
                $support->icon =  $request->icon;
                $support->save();
                return response()->json(['success'=>true,'message' => 'Support Icon deleted successfully']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletesupporttitle(Request $request, $id)
    {
        if ($request->ajax()) {
            $support = WebhostingFeature::find($id);

            if ($support) {
                $support->title =  $request->title;
                $support->save();
                return response()->json(['success'=>true,'message' => 'Support Title deleted successfully']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletesupportdesc(Request $request, $id)
    {
        if ($request->ajax()) {
            $support = WebhostingFeature::find($id);

            if ($support) {
                $support->desc =  $request->desc;
                $support->save();
                return response()->json(['success'=>true,'message' => 'Support Description deleted successfully']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    // Feature
    function update_feature_title(Request $request)
    {
        // $this->updaterDualTitle('feature_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->feature_title =  $request->title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Feature Title Updated successfully!', 'data'=> $rec]);
    }
    function update_feature_subtitle(Request $request)
    {
        // $this->updaterDualSubTitle('feature_orange_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->feature_orange_title =  $request->orange_title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Feature subtitle Updated successfully!', 'data'=> $rec]);
    }
    function update_feature_desc(Request $request)
    {
        // $this->updaterDualDesc('feature_desc', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->feature_desc =  $request->desc;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Feature Desc Updated successfully!', 'data'=> $rec]);
    }
    function ImageFeatureDelete(Request $request)
    {
        $data = WebhostingFeature::find($request->id);
        WebhostingFeature::find($request->id)->delete();
        session()->put('success', 'Deleted');
        // return redirect('admin/webhosting/edit/' . $slug);
        return response()->json(['success'=>true,'message' => 'Feature Image Deleted successfully!']);
    }
    function FeatureDelete(Request $request)
    {
        WebhostingFeature::find($request->id)->delete();
        session()->put('success', 'Deleted');
        return response()->json(['success'=>true,'message' => 'Data deleted successfully!']);
    }
    function add_web_feature(Request $request)
    {
        // $this->CardAdd($request, 'FEATURE');
        if ($request->cid == "0") {

            $rec = new WebhostingFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->feature_type = 'FEATURE';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        }
        return response()->json(['success'=>true,'message' => 'Feature Add successfully!', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function add_feature_card_icon(Request $request)
    {
        $rec = WebhostingFeature::find($request->cid);
        $rec->icon = $request->icon;
        $rec->slug = $request->slug;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Feature Icon Updated successfully!', 'data'=> $rec]);
    }
    function add_feature_card_title(Request $request)
    {
        // dd($request->all());
        $rec = WebhostingFeature::find($request->cid);
        $rec->title = $request->title;
        $rec->slug = $request->slug;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Feature Title Updated successfully!', 'data'=> $rec]);
    }
    function add_feature_card_desc(Request $request)
    {
        $rec = WebhostingFeature::find($request->cid);
        $rec->desc = $request->desc;
        $rec->slug = $request->slug;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Feature Description Updated successfully!', 'data'=> $rec]);
    }
    public function deletefeatureicon(Request $request, $id)
    {
        if ($request->ajax()) {
            $feature = WebhostingFeature::find($id);

            if ($feature) {
                $feature->icon =  $request->icon;
                $feature->save();
                return response()->json(['success'=>true,'message' => 'Feature Icon Deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletefeaturetitle(Request $request, $id)
    {
        if ($request->ajax()) {
            $feature = WebhostingFeature::find($id);

            if ($feature) {
                $feature->title =  $request->title;
                $feature->save();
                return response()->json(['success'=>true,'message' => 'Feature Title Deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletefeaturedesc(Request $request, $id)
    {
        if ($request->ajax()) {
            $feature = WebhostingFeature::find($id);

            if ($feature) {
                $feature->desc =  $request->desc;
                $feature->save();
                return response()->json(['success'=>true,'message' => 'Feature Description Deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    // Data Center
    function update_server_title(Request $request)
    {
        // $this->updaterDualTitle('server_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->server_title =  $request->title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Server Title Updated successfully!', 'data'=> $rec]);
    }
    function update_server_subtitle(Request $request)
    {
        // $this->updaterDualSubTitle('server_orange_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->server_orange_title =  $request->orange_title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Server subtitle Updated successfully!', 'data'=> $rec]);
    }
    function update_server_desc(Request $request)
    {
        // $this->updaterDualDesc('server_desc', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->server_desc =  $request->desc;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Server Desc Updated successfully!', 'data'=> $rec]);
    }
    function add_web_server_card(Request $request)
    {
        // $this->ImageCardAdd($request, 'INCLUDE');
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
                $rec->pic = $filename;
                $rec->feature_type = 'INCLUDE';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
                return response()->json(['success'=>true,'message' => 'Server Add successfully!', 'data'=> $rec]);
            } catch (Exception $err) {
                session()->put('info', 'Error in image upload');
                return redirect('admin/webhosting/edit/' . $request->slug);
            }
        } 
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function EditserverImage(Request $request)
    {
        // $this->ImageAdd($request, 'INCLUDE');
        $rec = WebhostingFeature::find($request->cid);

        if ($request->pic) {
            $img = $request->file('pic');
            $newImageName = $img->getClientOriginalName();
            $filename =  Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);

            $image_resize = Image::make($img->getRealPath());
            // $image_resize->resize(150, 150);
            $img->move(public_path('web/images/webhosting/'), $filename);

            $rec->pic = $filename;
            $rec->feature_type = 'INCLUDE';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        } else {
            $img = $request->old_pic;
            $rec->feature_type = 'INCLUDE';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        }
        return response()->json(['success'=>true,'message' => 'Server Image Updated  successfully!', 'data'=> $rec]);
    }
    function add_server_card_title(Request $request)
    {
        $rec = WebhostingFeature::find($request->cid);
        $rec->title = $request->title;
        $rec->slug = $request->slug;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Server Title Updated  successfully!', 'data'=> $rec]);
    }
    function add_server_card_desc(Request $request)
    {
        $rec = WebhostingFeature::find($request->cid);
        $rec->desc = $request->desc;
        $rec->slug = $request->slug;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Server Desc Updated  successfully!', 'data'=> $rec]);
    }
    // Delete Data center
    public function deleteservericon(Request $request, $id)
    {
        if ($request->ajax()) {
            $server = WebhostingFeature::find($id);

            if ($server) {
                $server->pic =  $request->pic;
                $server->save();
                return response()->json(['success'=>true,'message' => 'Server Icon Deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deleteservertitle(Request $request, $id)
    {
        if ($request->ajax()) {
            $server = WebhostingFeature::find($id);

            if ($server) {
                $server->title =  $request->title;
                $server->save();
                return response()->json(['success'=>true,'message' => 'Server Title Deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deleteserverdesc(Request $request, $id)
    {
        if ($request->ajax()) {
            $server = WebhostingFeature::find($id);

            if ($server) {
                $server->desc =  $request->desc;
                $server->save();
                return response()->json(['success'=>true,'message' => 'Server Description Deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    // Technical
    function update_tech_title(Request $request)
    {
        // $this->updaterDualTitle('tech_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->tech_title =  $request->title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Technical Title Updated  successfully!', 'data'=> $rec]);
    }
    function update_tech_subtitle(Request $request)
    {
        // $this->updaterDualSubTitle('tech_orange_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->tech_orange_title =  $request->orange_title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Technical subtitle Updated  successfully!', 'data'=> $rec]);
    }
    function update_tech_desc(Request $request)
    {
        // $this->updaterDualDesc('tech_desc', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->tech_desc =  $request->desc;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Technical Desc Updated  successfully!', 'data'=> $rec]);
    }
    function add_web_technical_card(Request $request)
    {
        if ($request->cid == "0") {
            try {

                $rec = new TechSpec();
                $rec->title = $request->title;
                $rec->slug = $request->slug;
                $rec->menu_type = 'WEB';
                $rec->save();
                return response()->json(['success'=>true,'message' => 'Technical Add successfully!', 'data'=> $rec]);
            } catch (Exception $err) {
                session()->put('info', 'ERROR in Upload ');
                return redirect('admin/webhosting/edit/' . $request->slug);
            }
        } else {
            $rec = TechSpec::find($request->cid);

            $rec->title = $request->title;
            $rec->slug = $request->slug;
            $rec->menu_type = 'WEB';
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Technical Updated successfully!', 'data'=> $rec]);
        }
    }
    function add_web_technical_card_list(Request $request)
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
            return response()->json(['success'=>true,'message' => 'Technical List Add successfully!', 'data'=> $rec]);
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
            return response()->json(['success'=>true,'message' => 'Technical List Updated successfully!', 'data'=> $rec]);
            session()->put('success', 'Update');
            return redirect('admin/webhosting/edit/' . $request->slug);
        }
    }
    function add_tech_card_title(Request $request)
    {
        $rec = TechSpec::find($request->cid);
        $rec->title = $request->title;
        $rec->slug = $request->slug;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Technical title Updated successfully!', 'data'=> $rec]);
    }
    function add_tech_card_list(Request $request)
    {
        $rec = TechSpecList::find($request->cid);
        $rec->title_id = $request->title_id;
        $rec->list = $request->list;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Technical lsit Updated successfully!', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit_webhosting/' . $request->slug);
    }
    function add_tech_card_list_img(Request $request)
    {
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
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Technical lsit image Updated successfully!', 'data'=> $rec]);
    }
    // Delete Technical 
    function delete_tech(Request $request)
    {
        $fetch = TechSpec::find($request->id);
        if ($fetch) {
            TechSpecList::where('title_id', $request->id)->delete();
            TechSpec::find($request->id)->delete();
            session()->put('success', 'Deleted');
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success'=>true,'message' => 'Technical deleted successfully!']);
    }
    function delete_tech_list(Request $request)
    {
        $fetch = TechSpecList::find($request->id);
        if ($fetch) {
            TechSpecList::where('id', $request->id)->delete();
            session()->put('success', 'Deleted');
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success'=>true,'message' => 'Technical List deleted successfully!']);
    }
    public function deletetechimg(Request $request, $id)
    {
        if ($request->ajax()) {
            $tech = TechSpecList::find($id);

            if ($tech) {
                $tech->pic =  $request->pic;
                $tech->save();
                return response()->json(['success'=>true,'message' => 'Technical Image deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletetechlist(Request $request, $id)
    {
        if ($request->ajax()) {
            $tech = TechSpecList::find($id);

            if ($tech) {
                $tech->list =  $request->list;
                $tech->save();
                return response()->json(['success'=>true,'message' => 'Technical List deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletetechtitle(Request $request, $id)
    {
        if ($request->ajax()) {
            $tech = TechSpec::find($id);

            if ($tech) {
                $tech->title =  $request->title;
                $tech->save();
                return response()->json(['success'=>true,'message' => 'Technical Title deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    // Benefits
    function update_benifits_title(Request $request)
    {
        // $this->updaterDualTitle('benefits_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->benefits_title =  $request->title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Benefit Title Updated successfully!', 'data'=> $rec]);  
    }
    function update_benifits_subtitle(Request $request)
    {
        // $this->updaterDualSubTitle('benefits_orange_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->benefits_orange_title =  $request->orange_title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Benefit subtitle Updated successfully!', 'data'=> $rec]);
    }
    function update_benifits_desc(Request $request)
    {
        // $this->updaterDualDesc('benefits_desc', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->benefits_desc =  $request->desc;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Benefit Desc Updated successfully!', 'data'=> $rec]);
    }
    function add_web_benefits_card(Request $request)
    {
        // $this->ImageCardAdd($request, 'BENEFITS');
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
                $rec->feature_type = 'BENEFITS';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
                return response()->json(['success'=>true,'message' => 'Benefit Add successfully!', 'data'=> $rec]);
            } catch (Exception $err) {
                session()->put('info', 'Error in image upload');
                return redirect('admin/webhosting/edit/' . $request->slug);
            }
        } 
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function add_benefits_card_img(Request $request)
    {
        $rec = WebhostingFeature::find($request->cid);

        if ($request->pic) {
            $img = $request->file('pic');
            $newImageName = $img->getClientOriginalName();
            $filename =  Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);

            $image_resize = Image::make($img->getRealPath());
            // $image_resize->resize(150, 150);
            $img->move(public_path('web/images/webhosting/'), $filename);

            $rec->pic = $filename;
            $rec->feature_type = 'BENEFITS';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Benefit Image Updated successfully!', 'data'=> $rec]);
        } else {
            $img = $request->old_pic;
            $rec->feature_type = 'BENEFITS';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Benefit Image Updated successfully!', 'data'=> $rec]);
        }
       
    }
    function add_benefits_card_desc(Request $request)
    {
        $rec = WebhostingFeature::find($request->cid);
        $rec->desc = $request->desc;
        $rec->slug = $request->slug;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Benefit Description Updated successfully!', 'data'=> $rec]);
    }
    // Delete Benefits
    function delete_benefits($id , $slug)
    {
        WebhostingFeature::find($id)->delete();
        return response()->json(['success'=>true,'message' => 'Benefit Deleted successfully!']);
    }
    public function deletebenefitsimg(Request $request, $id)
    {
        if ($request->ajax()) {
            $benefits = WebhostingFeature::find($id);

            if ($benefits) {
                $benefits->pic =  $request->pic;
                $benefits->save();
                return response()->json(['success'=>true,'message' => 'Benefit Image Deleted successfully!', 'data'=> $benefits]);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletebenefitsdesc(Request $request, $id)
    {
        if ($request->ajax()) {
            $benefits = WebhostingFeature::find($id);

            if ($benefits) {
                $benefits->desc =  $request->desc;
                $benefits->save();
                return response()->json(['success'=>true,'message' => 'Benefit Description Deleted successfully!', 'data'=> $benefits]);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    // Migration
    function add_web_migration_card(Request $request)
    {
        // $this->ImageCardAdd($request, 'MIGRATION', '190', '190');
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
                $rec->pic = $filename;
                $rec->link = $request->link;
                $rec->feature_type = 'MIGRATION';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
                return response()->json(['success'=>true,'message' => 'MIGRATION Add successfully!', 'data'=> $rec]);
            } catch (Exception $err) {
                session()->put('info', 'Error in image upload');
                return redirect('admin/webhosting/edit/' . $request->slug);
            }
        } 
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function EditMigTitle(Request $request)
    {
        // $this->NormaltitleCardAdd($request, '');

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
                $rec->feature_type = 'MIGRATION';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            } else {
                $rec->title = $request->title;
                $img = $request->old_pic;
                $rec->feature_type = 'MIGRATION';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            }
            return response()->json(['success'=>true,'message' => 'MIGRATION Title Updated successfully!', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function EditMigOrangeTitle(Request $request)
    {
        // $this->OrangetitleCardAdd($request, 'MIGRATION');
        $rec = WebhostingFeature::find($request->cid);

        if ($request->pic) {
            $img = $request->file('pic');
            $newImageName = $img->getClientOriginalName();
            $filename =  Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);

            $image_resize = Image::make($img->getRealPath());
            // $image_resize->resize(150, 150);
            $img->move(public_path('web/images/webhosting/'), $filename);
            $rec->orange_title = $request->orange_title;
            $rec->feature_type = 'MIGRATION';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        } else {
            $rec->orange_title = $request->orange_title;
            $rec->feature_type = 'MIGRATION';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        }
        return response()->json(['success'=>true,'message' => 'MIGRATION SubTitle Updated successfully!', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function EditMigImage(Request $request)
    {
        // $this->ImageAdd($request, 'MIGRATION');
        $rec = WebhostingFeature::find($request->cid);

        if ($request->pic) {
            $img = $request->file('pic');
            $newImageName = $img->getClientOriginalName();
            $filename =  Carbon::now()->timestamp . '_' . $newImageName;
            $filename = preg_replace('/\s+/', '', $filename);

            $image_resize = Image::make($img->getRealPath());
            // $image_resize->resize(150, 150);
            $img->move(public_path('web/images/webhosting/'), $filename);

            $rec->pic = $filename;
            $rec->feature_type = 'MIGRATION';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        } else {
            $img = $request->old_pic;
            $rec->feature_type = 'MIGRATION';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
        }
        return response()->json(['success'=>true,'message' => 'MIGRATION Image Updated successfully!', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function EditMigDesc(Request $request)
    {
        // $this->DescriptionCardAdd($request, 'MIGRATION');
        $rec = WebhostingFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/webhosting/'), $filename);
                $rec->desc = $request->desc;
                $rec->feature_type = 'MIGRATION';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            } else {
                $rec->desc = $request->desc;
                $rec->feature_type = 'MIGRATION';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            }
            return response()->json(['success'=>true,'message' => 'MIGRATION Desc Updated successfully!', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function EditMigLink(Request $request)
    {
        // $this->LinkCardAdd($request, 'MIGRATION');
        $rec = WebhostingFeature::find($request->cid);

            if ($request->pic) {
                $img = $request->file('pic');
                $newImageName = $img->getClientOriginalName();
                $filename =  Carbon::now()->timestamp . '_' . $newImageName;
                $filename = preg_replace('/\s+/', '', $filename);

                $image_resize = Image::make($img->getRealPath());
                // $image_resize->resize(150, 150);
                $img->move(public_path('web/images/webhosting/'), $filename);
                $rec->link = $request->link;
                $rec->feature_type = 'MIGRATION';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            } else {
                $rec->link = $request->link;
                $rec->feature_type = 'MIGRATION';
                $rec->slug = $request->slug;
                $rec->status = 1;
                $rec->save();
            }
            return response()->json(['success'=>true,'message' => 'MIGRATION Link Updated successfully!', 'data'=> $rec]);
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    // Delete Migration
    function delete_migration(Request $request)
    {
        WebhostingFeature::find($request->id)->delete();
        session()->put('success', 'Deleted');
        // return redirect('admin/webhosting/edit/' . $slug);
        return response()->json(['success'=>true,'message' => 'MIGRATION deleted successfully!']);
    }
    public function deletemigimage(Request $request, $id)
    {
        if ($request->ajax()) {
            $mig = WebhostingFeature::find($id);

            if ($mig) {
                $mig->pic =  $request->pic;
                $mig->save();
                return response()->json(['success'=>true,'message' => 'MIGRATION Image deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletemigtitle(Request $request, $id)
    {
        if ($request->ajax()) {
            $mig = WebhostingFeature::find($id);

            if ($mig) {
                $mig->title =  $request->title;
                $mig->save();
                return response()->json(['success'=>true,'message' => 'MIGRATION Title deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletemigorangetitle(Request $request, $id)
    {
        if ($request->ajax()) {
            $mig = WebhostingFeature::find($id);

            if ($mig) {
                $mig->orange_title =  $request->orange_title;
                $mig->save();
                return response()->json(['success'=>true,'message' => 'MIGRATION SubTitle deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletemigdesc(Request $request, $id)
    {
        if ($request->ajax()) {
            $mig = WebhostingFeature::find($id);

            if ($mig) {
                $mig->desc =  $request->desc;
                $mig->save();
                return response()->json(['success'=>true,'message' => 'MIGRATION Description deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletemiglink(Request $request, $id)
    {
        if ($request->ajax()) {
            $mig = WebhostingFeature::find($id);

            if ($mig) {
                $mig->link =  $request->link;
                $mig->save();
                return response()->json(['success'=>true,'message' => 'MIGRATION Link deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    // What You Get
    function update_anytime_title(Request $request)
    {
        // $this->updaterDualTitle('support_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->support_title =  $request->title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Support Title Updated successfully!', 'data'=> $rec]);
    }
    function update_anytime_subtitle(Request $request)
    {
        // $this->updaterDualSubTitle('support_orange_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->support_orange_title =  $request->orange_title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Support subtitle Updated successfully!', 'data'=> $rec]);
    }
    function update_anytime_desc(Request $request)
    {
        // $this->updaterDualDesc('support_desc', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->support_desc =  $request->desc;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Support Desc Updated successfully!', 'data'=> $rec]);
    }
    function add_web_anytime_card(Request $request)
    {
        // $this->CardAdd($request, 'ANYTIME');
        if ($request->cid == "0") {

            $rec = new WebhostingFeature();
            $rec->title = $request->title;
            $rec->orange_title = $request->orange_title;
            $rec->desc = $request->desc;
            $rec->icon = $request->icon;
            $rec->link = $request->link;
            $rec->keyword = $request->keyword;
            $rec->feature_type = 'ANYTIME';
            $rec->slug = $request->slug;
            $rec->status = 1;
            $rec->save();
            return response()->json(['success'=>true,'message' => 'ANYTIME Add successfully!', 'data'=> $rec]);
        }
        // return redirect('admin/webhosting/edit/' . $request->slug);
    }
    function add_anytime_card_icon(Request $request)
    {
        $rec = WebhostingFeature::find($request->cid);
        $rec->icon = $request->icon;
        $rec->slug = $request->slug;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'ANYTIME Icon Updated successfully!', 'data'=> $rec]);
    }
    function add_anytime_card_title(Request $request)
    {
        $rec = WebhostingFeature::find($request->cid);
        $rec->title = $request->title;
        $rec->slug = $request->slug;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'ANYTIME Title Updated successfully!', 'data'=> $rec]);
    }
    // Delete What you get
    public function deleteanytimeicon(Request $request, $id)
    {
        if ($request->ajax()) {
            $anytime = WebhostingFeature::find($id);

            if ($anytime) {
                $anytime->icon =  $request->icon;
                $anytime->save();
                return response()->json(['success'=>true,'message' => 'ANYTIME Icon Deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deleteanytimetitle(Request $request, $id)
    {
        if ($request->ajax()) {
            $anytime = WebhostingFeature::find($id);

            if ($anytime) {
                $anytime->title =  $request->title;
                $anytime->save();
                return response()->json(['success'=>true,'message' => 'ANYTIME Title Deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    //Vnet Assurance
    function update_assurance_title(Request $request)
    {
        // $this->updaterDualTitle('assurance_title', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->assurance_title =  $request->title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Assurance Title Updated successfully!', 'data'=> $rec]);
     
    }
    function update_assurance_subtitle(Request $request)
    {
        // $this->updaterDualSubTitle('assurance_orange_title', $request);

        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;

        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->assurance_orange_title =  $request->orange_title;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Assurance subtitle Updated successfully!', 'data'=> $rec]);
    }
    function update_assurance_desc(Request $request)
    {
        // $this->updaterDualDesc('assurance_desc', $request);
        $current_slug = WebhostingSingleContent::where('slug', request('slug'))->first();
        if ($current_slug === null) {
            $current_slug = WebhostingSingleContent::create(['slug' => request('slug')]);
        }
        $get_current_id = $current_slug->id;
        $rec = WebhostingSingleContent::find($get_current_id);
        $rec->assurance_desc =  $request->desc;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Assurance Desc Updated successfully!', 'data'=> $rec]);
    }
    function add_web_assurance_card(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new VnetAssurance();
            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->slug = $request->slug;
            $rec->menu_type = 'WEBHOSTING';
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Assurance Add successfully!', 'data'=> $rec]);
        } else {
            $rec = VnetAssurance::find($request->cid);
            $rec->title = $request->title;
            $rec->icon = $request->icon;
            $rec->slug = $request->slug;
            $rec->menu_type = 'WEBHOSTING';
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Assurance Updated successfully!', 'data'=> $rec]);
        }
    }
    function add_assurance_card_icon(Request $request)
    {
        $rec = VnetAssurance::find($request->cid);
        $rec->icon = $request->icon;
        $rec->slug = $request->slug;
        $rec->menu_type = 'WEBHOSTING';
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Assurance Icon Updated successfully!', 'data'=> $rec]);
    }
    function add_assurance_card_title(Request $request)
    {
        $rec = VnetAssurance::find($request->cid);
        $rec->title = $request->title;
        $rec->slug = $request->slug;
        $rec->menu_type = 'WEBHOSTING';
        $rec->save();
        return response()->json(['success'=>true,'message' => 'Assurance Title Updated successfully!', 'data'=> $rec]);
    }
    function add_web_assurance_card_list(Request $request)
    {
        if ($request->cid == "0") {
            $rec = new VnetAssuranceLists();
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->slug = $request->slug;
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Assurance List Add successfully!', 'data'=> $rec]);
        } else {
            $rec = VnetAssuranceLists::find($request->cid);
            $rec->title_id = $request->title_id;
            $rec->list = $request->list;
            $rec->slug = $request->slug;
            $rec->save();
            return response()->json(['success'=>true,'message' => 'Assurance List Updated successfully!', 'data'=> $rec]);
        }
    }
    // Delete Assurance
    function delete_assurance(Request $request)
    {
        $fetch = VnetAssurance::find($request->id);
        if ($fetch) {
            VnetAssuranceLists::where('title_id', $request->id)->delete();
            VnetAssurance::find($request->id)->delete();
			 return response()->json(['success'=>true,'message' => 'Assurance Deleted successfully!']);
   
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success'=>true,'message' => 'Assurance deleted successfully!']);
    }
    function delete_assurance_list(Request $request)
    {
        $fetch = VnetAssuranceLists::find($request->id);
        if ($fetch) {
            VnetAssuranceLists::where('id', $request->id)->delete();
            session()->put('success', 'Deleted');
        } else {
            session()->put('error', 'Error');
        }
        return response()->json(['success'=>true,'message' => 'Assurance List deleted successfully!']);
    }
    // FAQ
    function addwebFaq(Request $request)
    {
        $rec = new Faq();        
        $rec->question = $request->question;
        $rec->answer = $request->answer;        
        $rec->slug = $request->slug;        
        $rec->status = 1;
        $rec->save();    
        return response()->json(['success'=>true,'message' => 'FAQ Add successfully!', 'data'=> $rec]);    
    }
    function editquestionFaq(Request $request){
        $rec = Faq::find($request->input('faq_id'));

        $rec->question = $request->input('question');
        $rec->slug = $request->input('slug');
        $rec->save();
        return response()->json(['success'=>true,'message' => 'FAQ Question Updated successfully!', 'data'=> $rec]);
    }
    function editanswerFaq(Request $request){
        $rec = Faq::find($request->faq_id);

        $rec->answer = $request->answer;
        $rec->slug = $request->slug;
        $rec->save();
        return response()->json(['success'=>true,'message' => 'FAQ Answer Updated successfully!', 'data'=> $rec]);
    }
    // Delete FAQ
    function deleteFaq(Request $request)
    {
        Faq::find($request->id)->delete();
        return response()->json(['success'=>true,'message' => 'FAQ deleted successfully!']);
    }
    public function deletefaqquestion(Request $request, $id)
    {
        if ($request->ajax()) {
            $faq = Faq::find($id);

            if ($faq) {
                $faq->question =  $request->question;
                $faq->save();
                return response()->json(['success'=>true,'message' => 'FAQ Question deleted successfully!']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
    public function deletefaqanswer(Request $request, $id)
    {
        if ($request->ajax()) {
            $faq = Faq::find($id);

            if ($faq) {
                $faq->answer =  $request->answer;
                $faq->save();
                return response()->json(['success' => 'Answer deleted successfully']);
            } else {
                return response()->json(['error' => 'Slide not found'], 404);
            }
        }
        abort(403, 'Unauthorized action.');
    }
}
