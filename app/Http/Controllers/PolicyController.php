<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DomainnamesFeature;
use App\Models\PolicyContent;
use Illuminate\Http\Request;


class PolicyController extends Controller
{
    function index()
    {
        $content = PolicyContent::all();
        return view('admin.policy.policy-list', compact('content'));
    }
    function edit($slug)
    {
        $content = PolicyContent::where('slug', $slug)->first();
        return view('admin.policy.policy-edit', [
            'slug' => $slug,
            'content' => $content->contents ?? '',
            'file' => $content->file ?? '',
        ]);
    }

    public function add_page_content(Request $request)
    {
        $content = $request->content ?? '';
        $slug = $request->slug ?? '';


        $existingContent = PolicyContent::where('slug', $slug)->first();


        if ($request->hasFile('uploadpdf')) {
            $pdfFile = $request->file('uploadpdf');


            $customPath = public_path('web/pdf');

            // Ensure the directory exists
            if (!file_exists($customPath)) {
                mkdir($customPath, 0777, true);
            }


            $pdfFileNameOnly = $pdfFile->getClientOriginalName();


            $pdfFile->move($customPath, $pdfFileNameOnly);


            $fileNameToStore = $pdfFileNameOnly;
        } else {
            $fileNameToStore = $existingContent ? $existingContent->file : null;
        }

        $data = PolicyContent::updateOrCreate(
            ['slug' => $slug],
            [
                'contents' => $content,
                'file' => $fileNameToStore
            ]
        );

        return response()->json(['message' => 'Content added or updated successfully!', 'data' => $data], 200);
    }

    public function deleteFile(Request $request)
    {
        $slug = $request->input('slug');

        // Find the policy content record by slug
        $policyContent = PolicyContent::where('slug', $slug)->first();

        // Check if the policy content exists and has a file
        if ($policyContent && $policyContent->file) {
            // Construct the file path
            $filePath = public_path('web/pdf/' . $policyContent->file);

            // Delete the file if it exists on the server
            if (file_exists($filePath)) {
                unlink($filePath); // Delete the file from the server
            }

            // Update the database to set the file field to null
            $policyContent->update(['file' => null]);

            return response()->json(['success' => true, 'message' => 'File deleted successfully']);
        }

        return response()->json(['success' => false, 'message' => 'File not found or already deleted']);
    }
    public function addNewPolicy(Request $request)
    {
        $slug = $request->slug;
        $name = $request->name;
        PolicyContent::create([
            'slug' => $slug,
        ]);
        return response()->json(['success' => true, 'message' => 'Policy added successfully']);
    }
    public function updatePolicy(Request $request)
    {
        $slug = $request->slug;
        $id = $request->id;
        $policy = PolicyContent::find($id);
        $policy->slug = $slug;
        $policy->save();
        return response()->json(['success' => true, 'message' => 'Policy added successfully']);
    }
    public function deletePolicy(Request $request)
    {
        $slug = $request->slug;
        $id = $request->id;
        $policy = PolicyContent::find($id);
        $policy->delete();
        return response()->json(['success' => true, 'message' => 'Policy added successfully']);
    }
}
