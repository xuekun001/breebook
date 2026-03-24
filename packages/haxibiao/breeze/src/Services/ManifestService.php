<?php

namespace Haxibiao\Breeze\Services;

class ManifestService
{
    public function generate()
    {
        //支持app群模式
        $basicManifest = [
            'name'             => get_app_name_cn() ?? config('pwa.manifest.name'),
            'short_name'       => get_app_name_cn() ?? config('pwa.manifest.short_name'),
            'start_url'        => config('pwa.manifest.start_url'),
            'display'          => config('pwa.manifest.display'),
            'theme_color'      => config('pwa.manifest.theme_color'),
            'background_color' => config('pwa.manifest.background_color'),
            'orientation'      => config('pwa.manifest.orientation'),
            'status_bar'       => config('pwa.manifest.status_bar'),
        ];

        $splash = [];
        foreach (config('pwa.manifest.splash') ?? [] as $size => $splash_path) {
            $splash[$size] = pwa_asset($splash_path);
        }
        $basicManifest['splash'] = $splash;

        foreach (config('pwa.manifest.icons') as $size => $file) {
            $fileInfo                 = pathinfo($file['path']);
            $basicManifest['icons'][] = [
                'src'     => pwa_asset($file['path']),
                'type'    => 'image/' . $fileInfo['extension'],
                'sizes'   => (isset($file['sizes'])) ? $file['sizes'] : $size,
                'purpose' => $file['purpose'],
            ];
        }

        if (config('pwa.manifest.shortcuts')) {
            foreach (config('pwa.manifest.shortcuts') as $shortcut) {

                if (array_key_exists("icons", $shortcut)) {
                    $fileInfo = pathinfo($shortcut['icons']['src']);
                    $icon     = [
                        'src'     => pwa_asset($shortcut['icons']['src']),
                        'type'    => 'image/' . $fileInfo['extension'],
                        'purpose' => $shortcut['icons']['purpose'],
                    ];
                    if (isset($shortcut['icons']['sizes'])) {
                        $icon["sizes"] = $shortcut['icons']['sizes'];
                    }
                } else {
                    $icon = [];
                }

                $basicManifest['shortcuts'][] = [
                    'name'        => trans($shortcut['name']),
                    'description' => trans($shortcut['description']),
                    'url'         => $shortcut['url'],
                    'icons'       => [
                        $icon,
                    ],
                ];
            }
        }

        foreach (config('pwa.manifest.custom') as $tag => $value) {
            $basicManifest[$tag] = $value;
        }
        return $basicManifest;
    }

}
