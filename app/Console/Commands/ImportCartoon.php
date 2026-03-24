<?php

namespace App\Console\Commands;

use App\Models\Cartoon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ImportCartoon extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:cartoon {--source=hanman : 资源来源 比如 mfhm,boylove}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '导入抓取的韩漫资源(hanaman:开心看|boylove|mfhm:免费韩漫)到数据库';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->import();

        return Command::SUCCESS;
    }

    public function import()
    {
        $source    = $this->option('source');
        $disk      = Storage::disk('b2');
        $json_list = $disk->allFiles($source . '/json');
        foreach ($json_list as $json_file) {

            $this->info($json_file);
            $json = $disk->get($json_file);
            $json = json_decode($json);

            $name = data_get($json, 'title');
            $this->info("name:" . $name);

            $producer = data_get($json, 'auther');
            $this->info("producer:" . $producer);

            $introduction = data_get($json, 'desc');
            $this->info("introduction:" . $introduction);

            $cover = data_get($json, 'image');

            $chapters     = data_get($json, 'chapter');
            $hanman_index = data_get($json, 'index_id');
            $finished_str = data_get($json, 'status', null);

            $status = 0;

            if ($source == 'mfhm') {
                $chapters_new = [];
                $chapters     = data_get($json, 'chapter');
                foreach ($chapters as $index => $chapter) {
                    $images                         = data_get($chapter, 'pics', []);
                    $chapters_new[$index]['index']  = data_get($chapter, 'index');
                    $chapters_new[$index]['title']  = data_get($chapter, 'title');
                    $chapters_new[$index]['source'] = data_get($chapter, 'source');
                    if (count($images)) {
                        $chapters_new[$index]['images'] = $images;
                        $status                         = 1;
                    }
                }
                $chapters = $chapters_new;
            } else {
                foreach ($chapters as $chapter) {
                    $title     = data_get($chapter, 'title');
                    $images    = data_get($chapter, 'images', []);
                    $pics      = [];
                    $pic_index = 0;
                    foreach ($images as $image) {
                        $pic_index++;
                        $pic_path = $source . "/" . "img/" . $hanman_index . "/" . urlencode(trim($title)) . "/" . urlencode("图-" . $pic_index) . ".jpg";
                        $pics[]   = $pic_path;
                    }

                    //有章节包含有效图片的才算正常漫画
                    if (count($images)) {
                        data_set($chapter, 'images', $pics);
                        $status = 1;
                    }
                }
            }

            $data['chapters'] = $chapters;

            $cartoon = Cartoon::firstOrNew([
                'source'     => $source,
                'source_key' => $hanman_index,
            ]);

            if ($cartoon->id) {
                $this->line("更新： $cartoon->id $cartoon->name ");
            } else {
                $max_id = Cartoon::max('id');
                $this->info("新增： $max_id $cartoon->name ");
            }

            if ($source == 'boylove') {
                $type_name     = '腐漫';
                $cartoon->type = data_get($json, 'keyword');
            }

            if ($source == 'mfhm' || $source == 'hanman') {
                $type_name = '韩漫';
            }
            if ($finished_str) {
                $cartoon->finished = 0;
            }
            $cartoon->name         = $name;
            $cartoon->author       = $producer;
            $cartoon->introduction = $introduction;
            $cartoon->cover        = $cover;
            $cartoon->type_name    = $type_name;
            $cartoon->status       = $status;
            $cartoon->data         = $data;
            $cartoon->save();
        }
    }
}
