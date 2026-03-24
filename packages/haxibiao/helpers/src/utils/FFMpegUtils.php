<?php

namespace Haxibiao\Helpers\utils;

use FFMpeg\Coordinate\TimeCode;
use FFMpeg\FFMpeg;
use FFMpeg\FFProbe;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class FFMpegUtils
{

    /**
     * @param start 00:21:24.00 21分24秒 类似这种形式
     * @param seconds 截取多少秒
     * @param path 可以是本地path 或者是url
     */
    public static function M3u8ConvertIntoMp4($path, $start, $seconds, $savePath)
    {
        $localSavePath = storage_path('app/public/' . $savePath);
        $command       = "ffmpeg -i {$path}  -acodec copy -vcodec copy -ss {$start} -t  $seconds  $localSavePath";
        exec($command);
        $fileid = VodUtils::Upload($localSavePath);
        unlink($localSavePath);
        return $fileid;
    }

    /**
     * 获取视信息
     * @param $streamPath
     * @return |null
     */
    public static function getStreamInfo($streamPath)
    {
        $ffprobe = app('ffprobe') ?? FFProbe::create([
            'ffprobe.binaries' => [
                '/usr/local/bin/ffprobe',
                '/usr/local/ffmpeg/bin/ffprobe',
                '/usr/bin/ffprobe',
            ],
        ]);
        $stream = $ffprobe->streams($streamPath)->videos()->first();
        return $stream ? $stream->all() : null;
    }

    /**
     * 截取图片 - 提取第几秒的图像
     * @param $streamPath
     * @param $fromSecond
     * @param $name
     * @return mixed
     */
    public static function saveCover($streamPath, $fromSecond, $screenshotPath)
    {
        try {
            $ffmpeg = app('ffmpeg') ?? FFMpeg::create([
                'ffmpeg.binaries'  => [
                    '/usr/local/bin/ffmpeg',
                    '/usr/local/ffmpeg/bin/ffmpeg',
                    '/usr/bin/ffmpeg',
                ],
                'ffprobe.binaries' => [
                    '/usr/local/bin/ffprobe',
                    '/usr/local/ffmpeg/bin/ffprobe',
                    '/usr/bin/ffprobe',
                ],
            ]);
            $video         = $ffmpeg->open($streamPath);
            $frame         = $video->frame(TimeCode::fromSeconds($fromSecond));
            $tmpScreenPath = sys_get_temp_dir() . "/" . time() . ".png";
            $frame->save($tmpScreenPath);
            //上传
            Storage::put($screenshotPath, file_get_contents($tmpScreenPath));
            return Storage::url($screenshotPath);
        } catch (Throwable $ex) {
            \info("视频截图出错 ===");
            \info($ex);
            return null;
        }
    }

    /**
     *  @param:path 可是本地 or url
     */
    public static function addMediaMetadata($path, $comment = null, $title = null)
    {
        $fileName = Str::random(12) . '.mp4';
        // 输出文件放系统临时文件夹，随系统自动清理
        $outputFilePath = sys_get_temp_dir() . '/' . $fileName;
        /**
         * 参数说明
         * -i 输入文件
         * -y 强制覆盖输出目录下同名文件
         * -c copy 直接复制第一个视频的音频流，不进行编码
         * -metadata 修改medata信息
         * -f 文件的输出格式
         */
        $command = "ffmpeg -i {$path} -y -c copy  -metadata ";
        if ($comment) {
            $command .= " comment={$comment}";
        }
        if ($title) {
            $command .= " title={$title}";
        }
        exec($command . ' -f  mp4 ' . $outputFilePath);
        return $outputFilePath;
    }

    /**
     *  提取视频的meta()
     *  @param:path 可是本地 or url
     */
    public static function getMediaMetadata($path)
    {
        exec('ffprobe -v quiet -show_format -show_streams -print_format json ' . $path, $info);

        $info = json_decode(implode(" ", $info), true);
        return $info;

        // // $ffprobe = FFProbe::create();
        // $ffprobe = app('ffprobe');
        // $ffprobe
        //     ->format($path) // extracts file informations
        //     ->get('duration'); // FIXME: 暂时没看到重要的应用场景,也许印象视频做视频meta标识无水印邀请码有用
    }

    /**
     * 横屏视频转竖屏视频分辨率
     */
    public static function ToPortrait($url, $width, $height)
    {
        $saveHeight = ceil($height * 3.16);
        $location   = ($saveHeight - $height) / 2;
        $extendsion = '.' . substr($url, strripos($url, ".") + 1);
        $fileName   = uniqid() . $extendsion;
        $savePath   = storage_path('app/public/videos/' . $fileName);
        $command    = "ffmpeg -i {$url} -vf 'scale={$width}:{$height},
        pad={$width}:{$saveHeight}:0:{$location}'  {$savePath}";
        exec($command);
        return $savePath;
    }
}
