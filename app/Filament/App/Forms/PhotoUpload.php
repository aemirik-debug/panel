<?php

namespace App\Filament\App\Forms;

use Filament\Forms\Components\FileUpload;

final class PhotoUpload
{
    /** Use the same frame in the preview, the upload fallback and the optional edit action. */
    public static function framed(string $name, int $width, int $height, bool $fit = false, bool $product = false): FileUpload
    {
        $field = FileUpload::make($name)->image()
            ->imageEditor()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->automaticallyResizeImagesMode($fit ? 'contain' : 'cover')
            ->automaticallyResizeImagesToWidth((string) $width)
            ->automaticallyResizeImagesToHeight((string) $height)
            ->extraAttributes([
                'data-mp-frame' => "{$width}x{$height}",
                'data-mp-mode' => $fit ? 'fit' : ($product ? 'product' : 'cover'),
            ], merge: true);

        if (! $fit) {
            $field->imageAspectRatio("{$width}:{$height}")->automaticallyCropImagesToAspectRatio();
        }

        return $field->helperText($fit
            ? "Logonun tamamı {$width} × {$height} piksele sığdırılır. İsterseniz kadrajı değiştirebilirsiniz."
            : "Fotoğrafınız {$width} × {$height} piksele uyarlanır. Önerilen kadrajı yüklemeden önce değiştirebilirsiniz.");
    }
}
