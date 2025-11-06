<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;

class BlogStatusController extends Controller
{
    public function status($id){
        $blogs = blog::find($id);
        $blogs->status = !$blogs->status;
        $blogs->save();


        
        return redirect()->route('blog.index')->with('success', 'Blog status updated successfully');
    }

}
