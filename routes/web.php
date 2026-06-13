<?php

use App\Http\Controllers\HomeController;
use App\Models\Artikel;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

// Class Artikel{
//     public static function all(){
//         return [
//         [
//             'id' => '1',
//             'slug' => 'berita-terbaru',
//             'judul' => 'Berita Terbaru',
//             'penulis' => 'Saiful NB',
//             'isi_postingan' => 'Ini contoh data berita terbaru dari routing /blog'
//         ],
//         [
//             'id' => '2',
//             'slug' => 'berita-sebelumnya',
//             'judul' => 'Berita Sebelumnya',
//             'penulis' => 'Admin',
//             'isi_postingan' => 'Ini contoh data yang ditulis admin pada berita lama dari routing /blog'
//         ]
//         ];
//     }
// }

Route::get('/home', [HomeController::class, 'index']);

Route::get('/blog', function(){
    return view('blog.blog', [
        'title' => 'Blog',
        'postingan' => Artikel::all(),
    ]);
    // return view('blog.blog',['title'=>'Blog',  'postingan' => [
    //     [
    //         'id' => '1',
    //         'slug' => 'berita-terbaru',
    //         'judul' => 'Berita Terbaru',
    //         'penulis' => 'Saiful NB',
    //         'isi_postingan' => 'Ini contoh data berita terbaru dari routing /blog'
    //     ],
    //     [
    //         'id' => '2',
    //         'slug' => 'berita-sebelumnya',
    //         'judul' => 'Berita Sebelumnya',
    //         'penulis' => 'Admin',
    //         'isi_postingan' => 'Ini contoh data yang ditulis admin pada berita lama dari routing /blog'
    //     ]
    // ]]);
});

Route::get('/blog/{slug}', function($slug){
    // $post = Arr::first(Artikel::all(), function($post) use ($slug){
    //     return $post['slug'] = $slug;
    // });
    // $postingan = [
    //     [
    //         'id' => '1',
    //         'slug' => 'berita-terbaru',
    //         'judul' => 'Berita Terbaru',
    //         'penulis' => 'Saiful NB',
    //         'isi_postingan' => 'Ini contoh data berita terbaru dari routing /blog'
    //     ],
    //     [
    //         'id' => '2',
    //         'slug' => 'berita-sebelumnya',
    //         'judul' => 'Berita Sebelumnya',
    //         'penulis' => 'Admin',
    //         'isi_postingan' => 'Ini contoh data yang ditulis admin pada berita lama dari routing /blog'
    //     ]
    // ];
    // $post = Arr::first($postingan, function($post) use ($slug){
    //     return $post['slug'] === $slug;
    // });

    // dd($post);

    $post = Artikel::find($slug);

    return view ('blog.post', ['title'=>'Post', 'post'=> $post]);
});

Route::get('/home', function(){
    return view('home', ['title' => 'Home Page']);
});

Route::get('/about',function(){
    return view('about', [
        'nama' => 'Shella Alrantisi',
        'nim' => '24104410060',
        'matakuliah' => 'Pemrograman Web Lanjut',
        'framework' => 'Laravel 13',
        'title' => 'about'
    ]);
});

// Route::get('/about', function(){
//     return view('about');
// });

// Route::get('/home', [HomeController::class, 'index']);
// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/home', function(){
//     return 'ini adalah halaman home';
// });

// Route::get('/home/product/{id}', [HomeController::class, 'product']);