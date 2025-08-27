<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use Illuminate\Http\Request;

class CreatePostController extends Controller
{
    public function store(Request $request){
        $validate = $request -> validate([
            'blog_title'=>'required|max:55',
            'author'=>'required|max:25',
            'short_description'=>'required|max:105',
            'images'=>'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'content'=>'required'
        ]);

          $imageName = null;
        if ($request->hasFile('images')) {
            $image = $validate['images'];
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/images', $imageName);
        }

        Posts::create([
                'blog_title'=> $validate['blog_title'],
                'author'=>$validate['author'],
                'short_description'=>$validate['short_description'],
                'images'=> $imageName ? 'images/' . $imageName : null,
                'content'=>$validate['content']
            ]);

        return redirect()->route('admin.dashboard')->with('success','Succesfully created a new blog post!')->withInput();

    }
}
