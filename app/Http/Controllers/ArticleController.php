<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        // tampilkan semua artikel untuk admin
        // tampilkan artikel hanya milik user yang sedang login
        $user = auth()->user();
        if($user->role === 'admin'){
            $articles = Article::with('user')->get();
        } else {
            $articles = Article::where('user_id', $user->id)->get();
        }

        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('articles.index')->with('success', 'Artikel berhasil ditambahkan');
    }

    public function delete(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        // hanya admin atau pemilik artikel yang bisa menghapus
        if(auth()->user()->role === 'admin' || auth()->id() === $article->user_id){
            $article->delete();
            return redirect()->route('articles.index')->with('success', 'Artikel berhasil dihapus');
        }
        return redirect()->route('articles.index')->with('error', 'Anda tidak memiliki izin untuk menghapus artikel ini');
    }
}
