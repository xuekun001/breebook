<?php

function sns_path($path)
{
    return app()->make('sns.path') . "/" . $path;
}
