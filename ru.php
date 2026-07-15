<?php

$ru = '#EXTM3U' . PHP_EOL;

$source = file_get_contents(__DIR__ . '/ALL.m3u8');
$source = explode('#EXTINF', $source);
foreach ($source as $item) {
    if(preg_match_all('/([а-я]+|\.ru|\sru\s|\srus)/Uuims', $item, $m)) {
        $ru .= '#EXTINF' . $item . PHP_EOL;
    }
}

file_put_contents(__DIR__ . '/RU.m3u8', $ru);