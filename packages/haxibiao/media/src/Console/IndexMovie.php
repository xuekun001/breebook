<?php

namespace Haxibiao\Media\Console;

use Haxibiao\Media\Movie;
use Illuminate\Console\Command;
use MeiliSearch\Client;

class IndexMovie extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'index:movie';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '手动将影片数据索引到 MeiliSearch 库';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $qb       = Movie::query()->whereNotNull('name');
        $adminKey = config('scout.meilisearch.key');
        $host     = config('scout.meilisearch.host');
        if (empty($adminKey)) {
            $this->error("请先在 config/scout 更新admin api key");
            return;
        }
        if (empty($host)) {
            $this->error("请先在 config/scout 更新 'MEILISEARCH_HOST' ");
            return;
        }
        $client     = new Client($host, $adminKey);
        $index_name = 'movies';
        $this->info("索引名:" . $index_name . " 服务器:" . $host);
        $index = $client->index($index_name);
        $qb->chunkById(1000, function ($movies) use (&$index) {
            $documents = [];
            foreach ($movies as $movie) {
                $documents[] = [
                    'id'           => $movie->id,
                    'movie_key'    => $movie->id,
                    'name'         => $movie->name,
                    'cover'        => $movie->cover,
                    'producer'     => $movie->producer,
                    'actors'       => $movie->actors,
                    'introduction' => $movie->introduction,
                ];
            }
            $result  = $index->addDocuments($documents);
            $taskUid = data_get($result, 'taskUid');
            $this->line("taskUid: $taskUid movie: $movie->id $movie->name");
        });
        return 0;
    }
}
