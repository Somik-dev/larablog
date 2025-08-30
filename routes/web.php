<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\Admin\AdminAboutController;
use App\Http\Controllers\Admin\AdminBlogsController;
use App\Http\Controllers\Admin\AdminTermsController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminPrivacyController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminCategoriesController;
use App\Http\Controllers\Admin\AdminAdvertisementController;
use App\Http\Controllers\Admin\AdminAuthenticationController;
use App\Http\Controllers\Admin\AdminRolesPermissionController;


Route::get('/', [WelcomeController::class, 'index'])->name('blog.home');

//blogs Route
Route::get('/blogs', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/search', [BlogController::class, 'search'])->name('search.index');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');




//subscriber
Route::post('/subscribe', [NewsletterController::class, 'subscribe'])->name('subscribe');


//Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');

Route::get('/privacy', [PrivacyController::class, 'index'])->name('privacy.index');
Route::get('/terms', [TermsController::class, 'index'])->name('terms.index');

Route::get('/about', [PagesController::class, 'about'])->name('about.index');
Route::get('/disclaimer', [PagesController::class, 'disclaimer'])->name('disclaimer.index');
Route::get('/advertisement/clicks/{id}', [PagesController::class, 'clicks'])->name('advertisement.clicks');
Route::get('/sitemap', [PagesController::class, 'sitemap'])->name('sitemap.index');
Route::get('/sitemap.xml', [PagesController::class, 'xml']);

//laravel Blade For Admin Dashboard

Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/admin/blogs', [AdminBlogsController::class, 'index'])->name('admin.blogs.index');
Route::get('/admin/blogs/create', [AdminBlogsController::class, 'create'])->name('admin.blog.create');
Route::get('/admin/blog/show/{id}', [AdminBlogsController::class, 'show'])->name('admin.blog.show');
Route::get('/admin/blog/edit/{id}', [AdminBlogsController::class, 'edit'])->name('admin.blog.edit');
Route::put('/admin/blog/update/{id}', [AdminBlogsController::class, 'update'])->name('admin.blog.update');
Route::delete('/admin/blog/delete/{id}', [AdminBlogsController::class, 'destroy'])->name('admin.blog.destroy');
Route::post('/admin/blog/store', [AdminBlogsController::class, 'store'])->name('admin.blog.store');


//authentication route
Route::get('/admin/users', [AdminAuthenticationController::class, 'index'])->name('admin.users.index');
Route::get('/admin/users/create', [AdminAuthenticationController::class, 'create'])->name('admin.users.create');
Route::post('/admin/users/store', [AdminAuthenticationController::class, 'store'])->name('admin.users.store');
Route::delete('/admin/users/delete/{id}', [AdminAuthenticationController::class, 'destroy'])->name('admin.users.destroy');
Route::put('/admin/users/update/{id}', [AdminAuthenticationController::class, 'update'])->name('admin.users.update');

//Role and permission routes
Route::get('/admin/roles', [AdminRolesPermissionController::class, 'index'])->name('admin.users.roles');
Route::post('/admin/roles/store', [AdminRolesPermissionController::class, 'store'])->name('roles.store');
Route::delete('/admin/roles/delete/{id}', [AdminRolesPermissionController::class, 'destroy'])->name('admin.roles.destroy');
Route::put('/admin/roles/update/{id}', [AdminRolesPermissionController::class, 'update'])->name('admin.roles.update');

//Advertisement
Route::get('/admin/advertisement', [AdminAdvertisementController::class, 'index'])->name('admin.advertisement.index');
Route::delete('/admin/advertisement/delete/{id}', [AdminAdvertisementController::class, 'destroy'])->name('admin.advertisement.destroy');
Route::get('/admin/advertisement/create', [AdminAdvertisementController::class, 'create'])->name('admin.advertisement.create');
Route::post('/admin/advertisements/store', [AdminAdvertisementController::class, 'store'])->name('admin.advertisement.store');

//Category
Route::get('/admin/categories', [AdminCategoriesController::class, 'index'])->name('admin.categories.index');
Route::get('/admin/categories/create', [AdminCategoriesController::class, 'create'])->name('admin.categories.create');
Route::post('/admin/categories/store', [AdminCategoriesController::class, 'store'])->name('admin.categories.store');
Route::get('/admin/categories/show/{id}', [AdminCategoriesController::class, 'show'])->name('admin.categories.show');
Route::put('/admin/categories/{id}', [AdminCategoriesController::class, 'update'])->name('admin.categories.update');
 Route::delete('/admin/categories/{id}', [AdminCategoriesController::class, 'destroy'])->name('admin.categories.destroy');

//Privacy
// Show create or edit form (with existing $policy)
Route::get('/admin/privacy', [AdminPrivacyController::class, 'index'])->name('admin.pages.privacy');
// Store new policy
Route::post('/admin/privacy-policy', [AdminPrivacyController::class, 'store'])->name('admin.privacy-policy.store');
// Update existing policy
Route::put('/admin/privacy-policy/{privacy}', [AdminPrivacyController::class, 'update'])->name('admin.privacy-policy.update');

//About
// Show create or edit form (with existing $policy)
Route::get('/admin/about', [AdminAboutController::class, 'index'])->name('admin.pages.about');
// Store new policy
Route::post('/admin/about', [AdminAboutController::class, 'store'])->name('admin.about.store');
// Update existing policy
Route::put('/admin/about/{about}', [AdminAboutController::class, 'update'])->name('admin.about.update');


//Contact
Route::get('/admin/contact', [AdminContactController::class, 'index'])->name('admin.pages.contact');
Route::delete('admin/contact/{id}', [AdminContactController::class, 'destroy'])->name('admin.contact.destroy');
Route::post('/admin/contact/send-email', [AdminContactController::class, 'sendEmail'])->name('admin.contact.sendEmail');


//Terms
Route::get('/admin/terms', [AdminTermsController::class, 'index'])->name('admin.pages.terms');
// Store new policy
Route::post('/admin/terms-policy', [AdminTermsController::class, 'store'])->name('admin.terms-policy.store');
// Update existing policy
Route::put('/admin/terms-policy/{terms}', [AdminTermsController::class, 'update'])->name('admin.terms-policy.update');


//Settings
Route::get('admin/settings', [AdminSettingsController::class, 'index'])->name('admin.settings.index');
Route::post('admin/settings', [AdminSettingsController::class, 'store'])->name('admin.settings.store');

//Profile
Route::get('/admin/profile', [AdminProfileController::class, 'index'])->name('admin.profile.index');

//Post
