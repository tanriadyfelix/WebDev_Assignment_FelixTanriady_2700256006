<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post; // Import Model Post
use App\Models\Category; // Import Model Category
use App\Models\Writer; // Import Model Writer

class EduFunController extends Controller
{
    public function index()
    {
        // 1. Ambil 2 artikel terbaru (sesuai layout contoh UI)
        // 2. Gunakan with(['category', 'writer']) untuk Eager Loading (optimasi performa)
        $posts = Post::latest() // Mengurutkan dari yang terbaru
                     ->take(2) // Hanya ambil 2 postingan
                     ->with(['category', 'writer']) // Ambil data relasi Category dan Writer
                     ->get();

        // Mengirimkan data 'posts' ke View
        return view('pages.home', [
            "posts" => $posts,
            "title" => "Home"
        ]);
    }  

    public function show(Post $post)
    {
        // Objek $post sudah terisi data artikel berdasarkan slug dari URL
        return view('pages.post', [
            'post' => $post,
            'title' => $post->title
        ]);
    }

    public function writers()
    {
        // Mengambil semua penulis dari database
        $writers = Writer::all(); 

        return view('pages.writers.index', [
            'writers' => $writers,
            'title' => 'Our Writers'
        ]);
    }

    public function writerDetail(Writer $writer)
    {
        // Mengambil semua post yang dimiliki oleh penulis ini (via relasi posts())
        // Menggunakan with('category') untuk Eager Loading data kategori
        $posts = $writer->posts()
                        ->with('category')
                        ->latest()
                        ->get();

        return view('pages.writers.show', [
            'writer' => $writer,
            'posts' => $posts,
            'title' => 'Articles by ' . $writer->name
        ]);
    }

    public function category(Category $category)
    {
        $posts = $category->posts()
                            ->with('writer') // Optimasi: Ambil data penulis juga
                            ->latest()
                            ->get();

        // Mengirimkan objek Category dan daftar Post ke View
        return view('pages.category', [
            'category' => $category, // Untuk menampilkan nama kategori di View
            'posts' => $posts, // Daftar artikel di kategori ini
            'title' => 'Category: ' . $category->name // Judul halaman dinamis
        ]);
    }

    public function aboutUs()
    {
        // Cukup panggil view statis untuk About Us
        return view('pages.about', [
            'title' => 'About Us'
        ]);
    }
}