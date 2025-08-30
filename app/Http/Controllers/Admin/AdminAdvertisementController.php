<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\AdvertisementBanner;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;

class AdminAdvertisementController extends Controller
{

      public function __construct()
    {
        $this->middleware('auth');
    }


        public function index(){

         $title='Advertisment title';
         $data = AdvertisementBanner::all();

          return view('admin.advertisement.index',compact('data','title'));

        }

   public function create()
    {
         $title='Create Advertisment';
         $advertisement = AdvertisementBanner::all();

        return view('admin.advertisement.create', compact('advertisement','title'));
    }


public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'nullable|url',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'status' => 'required|in:0,1',
        ]);

        $advertisement = new AdvertisementBanner();
        $advertisement->name = $validated['name'];
        $advertisement->link = $validated['link'] ?? null;
        $advertisement->status = $validated['status'];

        if ($request->hasFile('img')) {
            $advertisement->img = $this->uploadImage($request->file('img'), 'banner');
        }

        $advertisement->save();

        // Clear the advertisement_banners cache
        Cache::forget('advertisement_banners');

        return response()->json(['success' => 'Advertisement created successfully.']);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Something went wrong.'], 500);
    }
}

    protected function uploadImage($image, $prefix)
    {
        $path = public_path('uploads/advertisements/');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $filename = time() . '_' . $prefix . '_' . Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME));
        $extension = $image->getClientOriginalExtension();
        $fullFilename = $filename . '.' . $extension;

        $image->move($path, $fullFilename);

        return $fullFilename; // Save only filename in DB
    }



  public function destroy($id)
   {
    try {
        // Fetch the advertisement by ID
        $advertisement = AdvertisementBanner::findOrFail($id);

        // Prepare the image path
        $imagePath = public_path('assets/images/banner/' . $advertisement->img);

        // Delete the image file if it exists
        if ($advertisement->img && File::exists($imagePath)) {
            File::delete($imagePath);
        }

        // Delete the advertisement record from DB
        $advertisement->delete();

        // Redirect with success message
        return redirect()
            ->route('admin.advertisement.index')
            ->with('success', 'Advertisement deleted successfully.');
      } catch (\Exception $e) {
        // Log the error for debugging
        Log::error('Advertisement deletion failed: ' . $e->getMessage());

        // Redirect with error message
        return redirect()
            ->route('admin.advertisement.index')
            ->with('error', 'Something went wrong while deleting the advertisement.');
    }
}






}
