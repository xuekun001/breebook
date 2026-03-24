<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        //boylove 小说 首页
        $data = cache()->rememberForEver('bl_novel_index', function () {
            //最近更新
            $data['updates'] = Book::orderby('rank', 'DESC')->take(12)->get();

            //猜你喜欢
            $data['recommend'] = Book::orderby('rank', 'DESC')->skip(12)->take(12)->get();

            //排行榜
            $data['rank'] = Book::orderby('rank', 'DESC')->skip(24)->take(12)->get();
            return $data;
        });
        return view('book.index')->with('data', $data);
    }

    public function more()
    {
        $type = request('type');
        $page = request('page', 1);
        $data = cache()->rememberForEver('more_type_' . $type . '_page_' . $page, function () use ($type) {
            if ($type == 'update' || $type == 'rank' || $type == 'guess') {
                $skip       = rand(100, 500);
                $pagedItems = Book::oldest('id')->where('id', '>', $skip)->paginate(24);
            } else {
                $books        = Book::pluck('type', 'id')->toArray();
                $cartoon_type = [];
                foreach ($books as $id => $key) {
                    $key     = str_replace('｜', ',', $key);
                    $key     = str_replace('/', ',', $key);
                    $typeArr = explode(',', $key);
                    foreach ($typeArr as $key_) {
                        $cartoon_type[$key_][] = $id;
                    }
                }
                $pagedItems = Book::whereIn('id', $cartoon_type[$type] ?? [])->paginate(24);
            }
            $data['more'] = $pagedItems;

            // // 修复翻页缓存多域名会有的问题? worker里好像自动替换域名了
            // $pagedItems->setPath(url(request()->path()));

            return $data;
        });

        return view('book.more')->with('data', $data);
    }

    public function search()
    {
        $kw              = get_kw();
        $data['results'] = Book::search($kw)->paginate(24);
        return view('book.search')->with('data', $data);
    }

    public function show($id)
    {
        $book  = Book::findOrFail($id);
        $guess = Book::latest('id')->take(12)->get();
        return view('book.show')
            ->with('book', $book)
            ->with('guess', $guess);
    }

    public function chapter($id, $chapter)
    {
        $book = Book::findOrFail($id);
        //第X话从1开始
        if ($chapter <= 0) {
            $chapter = 1;
        }

        //小说正文 - 可以缓存
        $chapters        = data_get($book->data, 'chapters');
        $current_chapter = data_get($chapters, $chapter - 1);

        $cloud_path = data_get($current_chapter, 'path');
        $cloud_path = urldecode($cloud_path);

        $chapter_text = Storage::disk('b2')->get($cloud_path);
        $chapter_text = trim($chapter_text);
        if (strpos($chapter_text, '<br>') === false) {
            $chapter_text = str_replace('。”', 'zxc”<br>', $chapter_text);
            $chapter_text = str_replace('。', '。<br>', $chapter_text);
            $chapter_text = str_replace('zxc”', '。”', $chapter_text);
        }

        return view('book.chapter')
            ->with('book', $book)
            ->with('text', $chapter_text)
            ->with('chapter', $chapter);
    }
}
