<?php

/**
 * 生成验证码字形图集（开发工具，需使用带 FreeType 的 PHP 执行）
 *
 * 用法：php example/generate_glyphs.php
 * 产物：src/ttf/glyphs.png、src/ttf/glyphs.json
 *
 * 说明：运行时若 GD 未编译 FreeType，Image 驱动会读取该图集绘制字符，
 * 因此字符集覆盖可打印 ASCII（32~126），修改字体后需重新生成。
 */

declare(strict_types=1);

$font = __DIR__ . '/../src/ttf/en.ttf';
$outPng = __DIR__ . '/../src/ttf/glyphs.png';
$outJson = __DIR__ . '/../src/ttf/glyphs.json';

$size = 64;
$first = 32;
$last = 126;
$atlasWidth = 1024;
$padding = 4;

if (!is_file($font)) {
    throw new RuntimeException('字体文件不存在：' . $font);
}

// 测量每个字符的包围盒，记录尺寸与相对基线的偏移
$glyphs = [];
for ($code = $first; $code <= $last; $code++) {
    $char = chr($code);
    if ($char === ' ') {
        continue;
    }

    $bbox = imagettfbbox($size, 0, $font, $char);
    if ($bbox === false) {
        throw new RuntimeException('无法测量字符：' . $char);
    }

    $left = (int) min($bbox[0], $bbox[6]);
    $right = (int) max($bbox[2], $bbox[4]);
    $top = (int) min($bbox[5], $bbox[7]);
    $bottom = (int) max($bbox[1], $bbox[3]);

    $glyphs[$code] = [
        'width' => $right - $left,
        'height' => $bottom - $top,
        'offsetX' => -$left,
        'offsetY' => -$top,
    ];
}

// 货架式打包，避免单个异常字形撑大所有单元格
$x = $padding;
$y = $padding;
$rowHeight = 0;
$placed = [];
foreach ($glyphs as $code => $glyph) {
    if ($x + $glyph['width'] + $padding > $atlasWidth) {
        $x = $padding;
        $y += $rowHeight + $padding;
        $rowHeight = 0;
    }

    $placed[$code] = [$x, $y, $glyph['width'], $glyph['height'], $glyph['offsetX'], $glyph['offsetY']];
    $x += $glyph['width'] + $padding;
    $rowHeight = max($rowHeight, $glyph['height']);
}

$atlasHeight = $y + $rowHeight + $padding;

$img = imagecreatetruecolor($atlasWidth, $atlasHeight);
imagealphablending($img, false);
imagesavealpha($img, true);
$transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
imagefill($img, 0, 0, $transparent);

// 字形以黑色绘制，运行时通过 IMG_FILTER_COLORIZE 着色（白色会被叠加成纯白）
$black = imagecolorallocatealpha($img, 0, 0, 0, 0);

foreach ($placed as $code => [$gx, $gy, $width, $height, $offsetX, $offsetY]) {
    imagettftext($img, $size, 0, $gx + $offsetX, $gy + $offsetY, $black, $font, chr($code));
}

if (!imagepng($img, $outPng, 9)) {
    throw new RuntimeException('图集写入失败：' . $outPng);
}
imagedestroy($img);

$meta = [
    'fontSize' => $size,
    'atlasWidth' => $atlasWidth,
    'atlasHeight' => $atlasHeight,
    'chars' => $placed,
];

if (false === file_put_contents($outJson, json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))) {
    throw new RuntimeException('图集索引写入失败：' . $outJson);
}

echo '图集生成完成：' . $atlasWidth . 'x' . $atlasHeight . '，共 ' . count($placed) . ' 个字符' . PHP_EOL;
echo 'PNG：' . $outPng . '（' . filesize($outPng) . ' 字节）' . PHP_EOL;
echo 'JSON：' . $outJson . PHP_EOL;
