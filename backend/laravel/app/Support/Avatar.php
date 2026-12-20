<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

final class Avatar
{
    public static function thumbnail(UploadedFile $file, bool $logo = false): string
    {
        $source = @imagecreatefromstring($file->get());
        if (! $source) {
            throw ValidationException::withMessages([$logo ? 'logo' : 'avatar' => 'Не удалось прочитать фото.']);
        }
        $size = min(imagesx($source), imagesy($source));
        $thumb = imagecreatetruecolor(192, 192);
        imagefill($thumb, 0, 0, 0xFFFFFF);
        $width = imagesx($source);
        $height = imagesy($source);
        if ($logo) {
            $scale = 192 / max($width, $height);
            $w = max(1, (int) round($width * $scale));
            $h = max(1, (int) round($height * $scale));
            imagecopyresampled($thumb, $source, intdiv(192 - $w, 2), intdiv(192 - $h, 2), 0, 0, $w, $h, $width, $height);
        } else {
            imagecopyresampled($thumb, $source, 0, 0, intdiv($width - $size, 2), intdiv($height - $size, 2), 192, 192, $size, $size);
        }
        ob_start();
        imagejpeg($thumb, null, 85);

        return 'data:image/jpeg;base64,'.base64_encode(ob_get_clean());

    }
}
