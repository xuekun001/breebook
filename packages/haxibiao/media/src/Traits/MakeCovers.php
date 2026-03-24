<?php

namespace Haxibiao\Media\Traits;

use App\Video;
use Haxibiao\Helpers\utils\FFMpegUtils;
use Illuminate\Support\Facades\Storage;

trait MakeCovers
{
    /**
     * 截图，填充视频封面，宽高
     */
    public function makeCovers()
    {
        $video     = $this;
        $videoPath = $video->getUrlAttribute();

        //1.获取宽高
        $videoInfo = $this->getVideoInfo($videoPath);
        $duration  = $this->getVideoDuration($videoInfo);
        $width     = array_get($videoInfo, 'width');
        $height    = array_get($videoInfo, 'height');

        //2.截图存在本地+上传
        $coverPath = $this->takeScreenshot($video);

        //3.修复disk属性
        if (!in_array(config('filesystems.default'), ['public', 'local'])) {
            $video->disk = $video->disk ?? config('filesystems.default');
        }

        //4.更新视频信息
        $video->timestamps = false;

        $video->status   = 1;
        $video->cover    = $coverPath;
        $video->duration = $duration;

        //5.填充视频关键信息
        $video->setJsonData('cover', $coverPath);
        $video->setJsonData('width', $width);
        $video->setJsonData('height', $height);

        $video->save();
    }

    /**
     * @param string $path
     * @return array
     */
    protected function getVideoInfo(string $filePath): array
    {
        $videoInfo = FFMpegUtils::getStreamInfo($filePath);
        return $videoInfo;
    }

    /**
     * @param array $videoInfo
     * @return int
     */
    protected function getVideoDuration(array $videoInfo): int
    {
        $duration = array_get($videoInfo, 'duration');
        $duration = $duration > 0 ? ceil($duration) : $duration;
        return $duration;
    }

    /**
     * 视频截图
     * @param Video $video
     * @param int $seconds 第几秒
     * @return string
     */
    protected function takeScreenshot(Video $video, int $seconds = 2): string
    {
        $screenshotPath = 'screenshots/' . config('app.name') . '-' . $video->id . '.jpg';
        if (!Storage::exists($screenshotPath)) {
            $videoUrl = $video->getUrlAttribute();
            $coverUrl = FFMpegUtils::saveCover($videoUrl, $seconds, $screenshotPath);
            //支持默认和cloud存储备份disk分开的(storj + b2)
            $cloud = config('filesystems.cloud');
            if ($cloud != config('filesystems.default')) {
                $cloud_disk = Storage::disk($cloud);
                //备份视频
                $videoPath = parse_url($videoUrl, PHP_URL_PATH);
                $cloud_disk->put($videoPath, @file_get_contents($videoUrl));
                //备份封面
                $cloud_disk->put($screenshotPath, @file_get_contents($coverUrl));
            }
        }
        return $screenshotPath;
    }
}
