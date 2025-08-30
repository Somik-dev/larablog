<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class AdminSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the settings page.
     */
    public function index()
    {
        $settings = Setting::first();
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Store or update settings.
     */
  public function store(Request $request)
{
    $this->validateRequest($request);

    $data = $request->except(['_token', 'logo', 'fav_icon']);

    // Normalize keyword fields (array to CSV)
    $keywordFields = ['meta_keywords', 'blog_meta_keywords', 'contact_meta_keywords'];
    foreach ($keywordFields as $field) {
        $data[$field] = is_array($request->input($field))
            ? implode(',', array_map('trim', $request->input($field)))
            : trim($request->input($field) ?? '');
    }

    $settings = Setting::first();

    // Handle logo upload
    if ($request->hasFile('logo')) {
        $data['logo'] = $this->uploadAndResizeImage($request->file('logo'), 'logo');
    } elseif ($settings) {
        $data['logo'] = $settings->logo;
    }

    // Handle favicon upload
    if ($request->hasFile('fav_icon')) {
        $ext = strtolower($request->file('fav_icon')->getClientOriginalExtension());

        if ($ext === 'ico') {
            $filename = time() . '_favicon.' . $ext;
            $request->file('fav_icon')->move(public_path('uploads/settings/'), $filename);
            $data['fav_icon'] = $filename;
        } else {
            $data['fav_icon'] = $this->uploadAndResizeImage($request->file('fav_icon'), 'favicon');
        }
    } elseif ($settings) {
        $data['fav_icon'] = $settings->fav_icon;
    }

     // Save or update settings
    if ($settings) {
        Cache::forget('site_settings');
        $settings->update($data);
    } else {
        Cache::forget('site_settings');
        Setting::create($data);
    }

    return response()->json(['message' => 'Settings saved successfully']);
}


    /**
     * Validate the incoming request.
     */
   protected function validateRequest(Request $request)
{
    $request->validate([
        // Basic Info
        'site_name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:50',
        'email' => 'nullable|email|max:255',
        'address' => 'nullable|string|max:500',

        // Social Links
        'fb' => 'nullable|string|max:255',
        'insta' => 'nullable|string|max:255',
        'twitter' => 'nullable|string|max:255',
        'map_url' => 'nullable|url|max:500',

        // Meta Info
        'copyright' => 'nullable|string|max:255',
        'meta_title' => 'nullable|string|max:255',
        'meta_desc' => 'nullable|string|max:500',
        'meta_keywords' => 'nullable',

        'blog_meta_title' => 'nullable|string|max:255',
        'blog_meta_description' => 'nullable|string|max:500',
        'blog_meta_keywords' => 'nullable',

        'contact_meta_title' => 'nullable|string|max:255',
        'contact_meta_description' => 'nullable|string|max:500',
        'contact_meta_keywords' => 'nullable',

        // Custom Code
        'headcss' => 'nullable|string',
        'footscript' => 'nullable|string',
        'shareplugin' => 'nullable|string',

        // Media
        'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'fav_icon' => 'nullable|image|mimes:ico,png|max:1024',
    ]);
}


    /**
     * Upload and resize an image.
     */
    protected function uploadAndResizeImage($image, $prefix)
    {
        $path = public_path('uploads/settings/');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $slugified = Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME));
        $filename = time() . "_{$prefix}_" . $slugified . '.' . $image->getClientOriginalExtension();

        // Move uploaded file to a temp location to use with GD functions
        $tempPath = sys_get_temp_dir() . '/' . uniqid('upload_', true) . '.' . $image->getClientOriginalExtension();
        $image->move(dirname($tempPath), basename($tempPath));

        // Get original image size safely
        $imgInfo = @getimagesize($tempPath);
        if (!$imgInfo) {
            // If getimagesize failed, just move the original file and return
            rename($tempPath, $path . $filename);
            return $filename;
        }

        [$origWidth, $origHeight] = $imgInfo;

        $newWidth = 300;
        $newHeight = intval($origHeight * ($newWidth / $origWidth));

        $ext = strtolower($image->getClientOriginalExtension());

        // Create image resource from temp file
        switch ($ext) {
            case 'jpeg':
            case 'jpg':
                $imageResource = imagecreatefromjpeg($tempPath);
                break;
            case 'png':
                $imageResource = imagecreatefrompng($tempPath);
                break;
            case 'gif':
                $imageResource = imagecreatefromgif($tempPath);
                break;
            default:
                // Unsupported format, move the file and cleanup temp
                rename($tempPath, $path . $filename);
                return $filename;
        }

        if (!$imageResource) {
            rename($tempPath, $path . $filename);
            return $filename;
        }

        $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve transparency for PNG and GIF
        if (in_array($ext, ['png', 'gif'])) {
            imagecolortransparent($resizedImage, imagecolorallocatealpha($resizedImage, 0, 0, 0, 127));
            imagealphablending($resizedImage, false);
            imagesavealpha($resizedImage, true);
        }

        imagecopyresampled($resizedImage, $imageResource, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

        $savePath = $path . $filename;

        switch ($ext) {
            case 'jpeg':
            case 'jpg':
                imagejpeg($resizedImage, $savePath, 85);
                break;
            case 'png':
                imagepng($resizedImage, $savePath);
                break;
            case 'gif':
                imagegif($resizedImage, $savePath);
                break;
        }

        imagedestroy($imageResource);
        imagedestroy($resizedImage);

        // Delete temp file
        if (file_exists($tempPath)) {
            unlink($tempPath);
        }

        return $filename;
    }
}

