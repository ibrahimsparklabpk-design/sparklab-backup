<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Validator;
use File;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $blogs=blog::latest()->get();
        return view('admin.blog.index' , compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation = validator::make($request->all(), [
            'title' => 'required',
             'slug' => 'required',
             'description' => 'required',
             'category' => 'required',
             'status' => 'required|not_in:none',
        ]);

        if ($validation->fails()) {
                return redirect()->back()->withErrors($validation)->withInput();
            }else{

                   
                   $fillname= null;
                         if($request->hasFile('featured_image')){
                        $file = $request->file('featured_image'); 
                        $fillname = md5($file->getClientOriginalName())  . "_" . time()  . "." . $file->getClientOriginalExtension();
                        $file->move(public_path('admin/blog_image'), $fillname);
            }

                   
                Blog::create([
                    'title' => $request->title,
                    'slug' => $request->slug,
                    'description' => $request->description,
                    'category' => $request->category,
                    'meta_description' => $request->meta_description,
                    'meta_keyword' => $request->meta_keyword,
                    'featured_image' => $fillname,
                    'status' => $request->status,
                ]);

                return redirect()->route('blog.index')->with('success' , 'blog create successfully');     
            }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $blogs = Blog::find($id);
        return view('admin.blog.edit' , compact('blogs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $validation = validator::make($request->all(), [
            'title' => 'required',
             'slug' => 'required',
             'description' => 'required',
             'category' => 'required',
             'status' => 'required|not_in:none',
        ]);

        if($validation -> fails()){
            return redirect()->back()->withErrors($validation)->withInput();
        }else{

                $fillname = null;

                    if($request->hasFile('featured_image')){
                        $file = $request->file('featured_image');
                       $fillname = md5($file->getClientOriginalName()) . "." . time() . "." . date('y_m_d') . "." . $file->getClientOriginalExtension();
                       $file->move(public_path('admin/blog_image') , $fillname);
                    }

            $blogs = Blog::find($id);
            $currentimage = $blogs->featured_image;
            $blogs->update([
                 'title' => $request->title,
                    'slug' => $request->slug,
                    'description' => $request->description,
                    'category' => $request->category,
                    'meta_description' => $request->meta_description,
                    'meta_keyword' => $request->meta_keyword,
                    'featured_image' => $fillname ? $fillname : $currentimage,
                    'status' => $request->status,
            ]);


           if($fillname){
                File::delete(public_path('admin/blog_image/' . $currentimage));
           }

            return redirect()->route('blog.index')->with('success' , 'blog edit successfully');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       
    $blogs = Blog::find($id);
        $currentimage = $blogs->featured_image;

            if($currentimage)
                File::delete(public_path('admin/blog_image/' . $currentimage ));

    $blogs->delete();



         return redirect()->route('blog.index')->with('success', 'Blog deleted successfully!');
    }
}
