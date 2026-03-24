<?php

namespace App\Nova\Actions;

use App\Models\Cartoon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Nova\Actions\Action;
use Laravel\Nova\Fields\ActionFields;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Nova;

class UpdateBlNewChapter extends Action
{
    use InteractsWithQueue, Queueable;

    public $name = '更新漫画';

    public function uriKey()
    {
        return Str::slug(Nova::humanize($this));
    }

    /**
     * Perform the action on the given models.
     *
     * @param  \Laravel\Nova\Fields\ActionFields  $fields
     * @param  \Illuminate\Support\Collection  $models
     * @return mixed
     */
    public function handle(ActionFields $fields, Collection $models)
    {
        $keys = explode(',', $fields->source_key);
        foreach ($keys as $key) {
            $cartoon = Cartoon::firstOrNew([
                'source'     => 'boylove',
                'source_key' => $key,
            ]);
            if (!isset($cartoon->id)) {
                continue;
            }
            $disk     = Storage::disk('b2');
            $json     = json_decode($disk->get('boylove/json/' . $key));
            $chapters = data_get($json, 'chapter');
            foreach ($chapters as $chapter) {
                $title     = data_get($chapter, 'title');
                $images    = data_get($chapter, 'images', []);
                $pics      = [];
                $pic_index = 0;
                foreach ($images as $image) {
                    $pic_index++;
                    $pic_path = "boylove/" . "img/" . $key . "/" . urlencode(trim($title)) . "/" . urlencode("图-" . $pic_index) . ".jpg";
                    $pics[]   = $pic_path;
                }
                data_set($chapter, 'images', $pics);
            }
            $data['chapters'] = $chapters;
            $cartoon->data    = $data;
            $cartoon->save();
        }
        return Action::message('success');
    }

    /**
     * Get the fields available on the action.
     *
     * @return array
     */
    public function fields($request)
    {
        return [
            Textarea::make('source_key', 'source_key'),
        ];
    }
}
