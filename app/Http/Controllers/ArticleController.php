<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

use function Ramsey\Uuid\v1;

class ArticleController extends Controller
{


    function show()
    {
        // $articles = DB::table('articles')->orderBy('id','DESC')->get();
        // $articles = Article::all();
        $articles = Article::all();
        // $articles=Article::orderBy('id','DESC')->get();
        return view('list')->with(compact('articles'));
    }



    function addarticle()
    {
        return view('add');
    }

    function savearticle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|max:255',
            'description' => 'required',
            'author' => 'required|max:100'
        ]);

        if ($validator->passes()) {

            $article = new Article();
            $article->title = $request->title;
            $article->description = $request->description;
            $article->author = $request->author;
            $article->save();

            $request->session()->flash('msg', 'Article Saved Successfully');
            return redirect(to: '/articles');

            // echo "Validation Passed";
            // yahan DB save logic aayega
            // return redirect()->back()->with('success', 'Article saved successfully');
        } else {

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
    }

    function deletearticle($id, Request $request)
    {

        $article = Article::where('id', $id)->first();
        if (!$article) {
            $request->session()->flash('errormsg', 'Record not found');
            return Redirect(to: 'articles');
        }
        Article::where('id', $id)->delete();
        $request->session()->flash('msg', 'Article has been deleted successfully');
        return Redirect(to: 'articles');
    }

    function editarticle($id, Request $request)
    {
        //fetch a record from DB
        $article = Article::where('id', $id)->first();
        if (!$article) {
            $request->session()->flash('errormsg', 'Record not found');
            return Redirect(to: 'articles');
        }
        return view('edit')->with(compact('article'));
    }


    function  updatearticle($id, Request $request)
    {

        $validator = Validator::make($request->all(), [
            'title' => 'required|max:255',
            'description' => 'required',
            'author' => 'required|max:100'
        ]);

        if ($validator->passes()) {

            $article = Article::find($id);
            $article->title = $request->title;
            $article->description = $request->description;
            $article->author = $request->author;
            $article->save();

            $request->session()->flash('msg', 'Article Updated Successfully');
            return redirect(to: '/articles');
        } else {

            return redirect(to: 'article/edit/'.$id)->back()->withErrors($validator)->withInput();
        }
    }
}
