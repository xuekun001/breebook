<?php
namespace Haxibiao\Helpers\Facades;

use Haxibiao\Helpers\utils\SensitiveUtils;
use Illuminate\Support\Facades\Facade;

/**
 * 铭感词管理
 *
 * @method static SensitiveUtils getInstance()
 * @method static SensitiveUtils setTree($sensitiveWords = [])
 * @method static bool illegal($content)
 * @method static void addWord(string $text)
 * @method static array getWords()
 *
 * @see SensitiveUtils
 */
class SensitiveFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'SensitiveUtils';
    }
}
