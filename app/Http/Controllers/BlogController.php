<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
class BlogController extends Controller
{
    public function index()
    {
        $title='Blog';
        
        return view('admin.blog.index',compact('title'));
    }
    
    function add_blog_categories()
    {
        $title='Blog Categories';
        
        return view('admin.blog.add_category',compact('title'));
    }
    
}
