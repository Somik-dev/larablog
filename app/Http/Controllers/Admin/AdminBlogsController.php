<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class AdminBlogsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

  public function index(Request $request)
{
    $query = Post::query();

    // Get status from URL
    $status = $request->status;

    // Apply filtering only if status is '0' or '1'
    if ($status === '0' || $status === '1') {
        $query->where('status', $status);
    }

    $blogs = $query->orderBy('created_at', 'desc')->get();

    return view('admin.blogs.index', compact('blogs', 'status'));
}


    public function create()
    {
        $categories = Category::all();
        $users = User::all();

        return view('admin.blogs.create', compact('categories', 'users'));
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('admin.blogs.show', compact('post'));
    }

    public function edit($id)
    {
        $categories = Category::all();
        $users = User::all();
        $post = Post::findOrFail($id);
        return view('admin.blogs.edit',compact('categories', 'users','post'));
    }

    public function store(Request $request)

    {
        // Validate the request
        $request->validate([
            'title'          => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'user_id'        => 'required|exists:users,id',
            'description'    => 'required|string',
            'img'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'slug'           => 'nullable|string|max:255',
            'meta_title'     => 'nullable|string|max:255',
            'meta_desc'      => 'nullable|string',
            'meta_keywords'  => 'nullable|array',
        ]);

        try {
            $imagePath = null;

            // Handle image upload and resize
            if ($request->hasFile('img')) {
                $path = public_path('assets/images/blog/');

                // Check if the directory exists, create it if not
                if (!File::exists($path)) {
                    File::makeDirectory($path, 0755, true);
                }

                $image = $request->file('img');

                // Shorten the image name by using the title and slugging it
                $slugifiedTitle = Str::slug($request->title);
                $filename = time() . '_' . $slugifiedTitle . '.' . $image->getClientOriginalExtension();

                // Get original image dimensions
                list($originalWidth, $originalHeight) = getimagesize($image);

                // Set the desired width for SEO purposes (e.g., 1200px width)
                $newWidth = 1200;
                $newHeight = (int)($originalHeight * ($newWidth / $originalWidth)); // Maintain aspect ratio

                // Create an image resource based on the uploaded image type (JPEG in this case)
                $imageResource = imagecreatefromjpeg($image);

                // Create a new true color image with the new dimensions
                $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

                // Resize the image while maintaining the aspect ratio
                imagecopyresampled($resizedImage, $imageResource, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);

                // Save the resized image with 85% quality for SEO optimization
                $resizedImagePath = $path . $filename;
                imagejpeg($resizedImage, $resizedImagePath, 85);

                // Clean up the image resources
                imagedestroy($imageResource);
                imagedestroy($resizedImage);

                // Set the image file name to be stored in the database
                $imagePath = $filename;
            }

            // Create the post with the given data
            $post = new Post();
            $post->title         = $request->title;
            $post->category_id   = $request->category_id;
            $post->user_id       = $request->user_id;
            $post->description   = $request->description;
              if ($request->has('is_banner')) {
        Post::where('is_banner', 1)->update(['is_banner' => 0]);
        $post->is_banner = 1;
    } else {
        $post->is_banner = 0;
    }
            $post->img           = $imagePath;

            $slug = Str::slug($request->slug); // Always good to slugify the input
            $slugExists = Post::where('slug', $slug)->exists();
            if ($slugExists) {
                $uniqueSuffix = '-' . uniqid(); // or use rand(), or a counter
                $post->slug = $slug . $uniqueSuffix;
            } else {
                $post->slug = $slug;
            }

                $post->meta_title    = $request->meta_title;
                $post->meta_desc     = $request->meta_desc;
                $post->status        =  $request->status;

                if ($request->has('meta_keywords') && is_array($request->meta_keywords)) {
                   $post->meta_keywords = implode(',', array_map('trim', $request->meta_keywords));
                 }
                    $post->save();


            // Return success message
            return redirect()->route('admin.blog.create')->with('success', 'Blog post created successfully.');
        } catch (\Exception $e) {
            // Log any errors
            \Log::error('Error creating blog post: ' . $e->getMessage());

            // Return error message
            return redirect()->route('admin.blog.create')->with('error', 'An error occurred while creating the blog post. Please try again.');
        }
    }

public function update(Request $request, $id)
{
    try {
        // Fetch the post
        $post = Post::findOrFail($id);

        // Validate input
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'description' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_desc' => 'nullable|string',
            'meta_keywords' => 'nullable|array',
            'meta_keywords.*' => 'nullable|string|max:255',
            'img' => 'nullable|mimes:jpeg,jpg,png,svg|max:2048',
        ]);

        // Assign form data
        $post->title = $request->title;
        $post->category_id = $request->category_id;
        $post->user_id = $request->user_id;
        $post->description = $request->description;
        $post->meta_title = $request->meta_title;
        $post->meta_desc = $request->meta_desc;
        $post->status        =  $request->status;
           if ($request->has('is_banner')) {
              Post::where('is_banner', 1)->update(['is_banner' => 0]);
              $post->is_banner = 1;
             } else {
            $post->is_banner = 0;
             }
        $post->meta_keywords = $request->meta_keywords ? implode(',', $request->meta_keywords) : null;

        // Handle image upload
        if ($request->hasFile('img')) {
            $image = $request->file('img');
            $extension = strtolower($image->getClientOriginalExtension());
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'svg'];

            if (!in_array($extension, $allowedExtensions)) {
                return back()->withErrors(['img' => 'Unsupported image type.']);
            }

            $path = public_path('assets/images/blog/');
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }

            $slugifiedTitle = Str::slug($request->title);
            $filename = time() . '_' . $slugifiedTitle . '.' . $extension;
            $destination = $path . $filename;

            if ($extension === 'svg') {
                $image->move($path, $filename);
            } else {
                list($originalWidth, $originalHeight) = getimagesize($image);
                $newWidth = 1200;
                $newHeight = (int)($originalHeight * ($newWidth / $originalWidth));

                if ($extension === 'jpeg' || $extension === 'jpg') {
                    $imageResource = imagecreatefromjpeg($image);
                } elseif ($extension === 'png') {
                    $imageResource = imagecreatefrompng($image);
                }

                $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

                if ($extension === 'png') {
                    imagealphablending($resizedImage, false);
                    imagesavealpha($resizedImage, true);
                }

                imagecopyresampled(
                    $resizedImage,
                    $imageResource,
                    0, 0, 0, 0,
                    $newWidth, $newHeight,
                    $originalWidth, $originalHeight
                );

                if ($extension === 'png') {
                    imagepng($resizedImage, $destination, 6);
                } else {
                    imagejpeg($resizedImage, $destination, 85);
                }

                imagedestroy($imageResource);
                imagedestroy($resizedImage);
            }

            // Delete old image
            if ($post->img && File::exists($path . $post->img)) {
                File::delete($path . $post->img);
            }

            $post->img = $filename;
        }

        $post->save();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Post updated successfully.');

    } catch (\Exception $e) {
        \Log::error('Post update failed: ' . $e->getMessage());

        return redirect()->back()
            ->withInput()
            ->with('error', 'An error occurred while updating the post. Please try again.');
    }
}


public function destroy($id)
{
    try {
        $post = Post::findOrFail($id);

        // Delete blog image if it exists
        $imagePath = public_path('assets/images/blog/' . $post->img);
        if ($post->img && File::exists($imagePath)) {
            File::delete($imagePath);
        }

        // Delete the post
        $post->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Post deleted successfully.');
    } catch (\Exception $e) {
        // Optional: log the error
        \Log::error('Failed to delete post: ' . $e->getMessage());

        return redirect()
            ->route('admin.blogs.index')
            ->with('error', 'Something went wrong while deleting the post.');
    }
}



}
