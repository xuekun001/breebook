<?php

namespace Haxibiao\Breeze\Observers;

use Haxibiao\Breeze\BadWord;
use Haxibiao\Helpers\Facades\SensitiveFacade;

class BadWordObserver
{
    public function created(BadWord $badword)
    {
        $badword = $badword->word;
        SensitiveFacade::addWord($badword);
    }
}
