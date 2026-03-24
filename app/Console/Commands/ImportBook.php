<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ImportBook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:book {--source=boylove : 资源来源}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '导入boylove 的 小说..';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $source       = $this->option('source');
        $disk         = Storage::disk('b2');
        $json_list    = $disk->allFiles($source . '/novel/json');
        $update_count = 0;
        $new_count    = 0;
        foreach ($json_list as $json_file) {
            $this->info($json_file);
            $json = $disk->get($json_file);
            $json = json_decode($json);

            $name = data_get($json, 'title');
            $this->info("name:" . $name);
            $author       = data_get($json, 'auther');
            $introduction = data_get($json, 'desc');
            $cover        = data_get($json, 'image');
            $keyword      = data_get($json, 'keyword');
            $chapters     = data_get($json, 'chapter');
            $hanman_index = data_get($json, 'index_id');

            foreach ($chapters as $chapter) {
                $title      = data_get($chapter, 'title');
                $novel_path = $source . "/" . "novel/chapter/" . $hanman_index . "/" . urlencode(trim($title)) . ".txt";
                data_set($chapter, 'path', $novel_path);
            }
            $data['chapters'] = $chapters;

            $book = Book::firstOrNew([
                'source'     => $source,
                'source_key' => $hanman_index,
            ]);

            if ($book->id) {
                $this->line("更新： $book->id $book->name ");
                $update_count++;
            } else {
                $max_id = book::max('id');
                $this->info("新增： $max_id $book->name ");
                $new_count++;
            }

            $book->name         = $name;
            $book->author       = $author;
            $book->introduction = $introduction;
            $book->cover        = $cover;
            $book->type_name    = 'LGBT';
            $book->type         = $keyword;
            $book->data         = $data;
            $book->save();
        }
        $this->line('更新 ' . $update_count . ' 条数据, 新增 ' . $new_count . ' 条数据');
    }
}
