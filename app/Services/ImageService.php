<?php
namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Imagick\Driver;
use Intervention\Image\Drivers\Imagick\Encoders\JpegEncoder;
use Intervention\Image\Drivers\Imagick\Encoders\PngEncoder;
use Intervention\Image\ImageManager;


/**
 * Сервис для обработки изображений и создания их версий разных размеров.
 *
 * Использует библиотеку Intervention Image с драйвером Imagick.
 * Загружает исходные изображения, изменяет их размеры, кодирует
 * в соответствующий формат и сохраняет полученные файлы
 * в файловой системе на диске public.
 *
 * Создаёт версии изображений для разных задач отображения:
 * миниатюры, карточек, галерей и полноразмерных изображений.
 *
 * Файлы сохраняются в подкаталог resize относительно директории
 * исходного изображения, при этом исходный файл не изменяется.
 */
class ImageService
{
     /**
     * Менеджер для чтения, обработки и кодирования изображений.
     *
     * @var ImageManager
     */
    protected ImageManager $manager;
   /**
     * Имя диска Laravel для хранения обработанных изображений.
     *
     * @var string
     */
    protected string $disk = 'public';

    /**
     * Путь к изображению или директории.
     *
     * @var string|null
     */
    public $path;

    /**
     * Инициализирует менеджер обработки изображений с драйвером Imagick.
     */
    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

      /**
     * Создаёт версии исходных изображений разных размеров и сохраняет их на диске.
     *
     * Для каждого исходного изображения создаются версии шириной
     * 150, 400, 600, 768 и 1200 пикселей.
     *
     * Для размера 150 × 150 используется обрезка изображения
     * с сохранением заполнения области (cover).
     *
     * Для остальных размеров используется уменьшение изображения
     * с сохранением пропорций без увеличения меньших изображений (scaleDown).
     *
     * Исходное изображение загружается в память, после чего каждая версия
     * формируется отдельно. Перед обработкой учитывается ориентация EXIF,
     * если соответствующий метод доступен.
     *
     * Обработанные файлы сохраняются в подкаталог resize.
     * Формат кодирования определяется расширением исходного файла.
     * Для JPEG используется качество 90.
     *
     * @param array|string $filePathArray Путь к исходному изображению
     *                                    или массив путей к изображениям.
     *
     * @return bool Результат последней операции сохранения изображения.
     *
     * @throws Exception Если при обработке изображения возникает ошибка.
     */
    public function saveResizedImages($filePathArray) 
    {
        if (!is_array($filePathArray) ) {
            $filePathArray = [$filePathArray];
        }
        // пример элемента массива fileNameArray
        // /var/www/storage/app/public/images/mybook/2/original/my.jpg
        foreach ($filePathArray as $key => $source) { 
            // return response()->json(['key'=>$key,'source' => $source]);
            // Размеры: ключ => [width, height, use_as_width_for_srcset]
            $sizes = [
                '150'  => [150, 150, 'cover'],
                '400'  => [400, null, 'scaleDown'],
                '600'  => [600, null, 'scaleDown'],
                '768'  => [768, null, 'scaleDown'],
                '1200' => [1200, null, 'scaleDown'],
            ];

            // этот массив для гл страницы и всех страниц меню все фото квадраты
            //   $sizes = [
            //     '150'  => [150, 150, 'cover'],
            //     '400'  => [400, 400, 'cover'],
            //     '600'  => [600, 600, 'cover'],
            //     '768'  => [768, 768, 'cover'],
            //     '1200' => [1200, 1200, 'cover'],
            // ];

            // Получаем контент изображения / путь
            $imageData = $this->loadImageData($source);
            // Сделаем базовое имя и расширение
            $basename   = pathinfo($imageData['filename'], PATHINFO_FILENAME);
            $imageExten = pathinfo($imageData['filename'], PATHINFO_EXTENSION);
            $results = [];
            // Кодируем исход в строку, чтобы многократно делать make() без побочек
            $originalBlob = $imageData['contents'];
            $absoluteDir  = dirname($source);

            // убираем /original
            $absoluteDir = str_replace(
                DIRECTORY_SEPARATOR . 'original',
                '',
                $absoluteDir
            );
            // dump('Абсолютный путь к директории_новый', $absoluteDir);
            $relativeDir = str_replace(
                storage_path('app/public') . '/',
                '', $absoluteDir);
            //  dump('Относительный путь к директории для сохранения', $relativeDir);

            foreach ($sizes as $key => [$w, $h, $mode]) {
                $filename = "{$basename}_{$key}";
                $path     = "{$relativeDir}/resize/{$filename}.{$imageExten}";
                //return response()->json(['path', $path]);

                try {
                    // каждый раз делаем новый объект из исходных байтов
                    $img = $this->manager->read($originalBlob);

                    // учитывать ориентацию EXIF (если есть)
                    if (method_exists($img, 'orient')) {
                        $img->orient();
                    }
                    if ($mode === 'cover') {
                        $img->cover($w, $h);

                    } elseif ($mode === 'scaleDown') {
                        if ($w && ! $h) {
                            $img->scaleDown(width: $w);
                        } elseif (! $w && $h) {
                            $img->scaleDown(height: $h);
                        } else {
                            $img->scaleDown(width: $w, height: $h);
                        }

                    } elseif ($mode === 'scale') {
                        if ($w && ! $h) {
                            $img->scale(width: $w);
                        } elseif (! $w && $h) {
                            $img->scale(height: $h);
                        } else {
                            $img->scale(width: $w, height: $h);
                        }
                    }

                    // Кодируем в нужный формат
                    switch ($imageExten) {
                        case 'jpg':
                        case 'jpeg':
                            $encoded = $img->encode(new JpegEncoder(quality: 95));
                            break;
                        case 'png':
                            $encoded = $img->encode(new PngEncoder());
                            break;
                        default:
                            $encoded = $img->encode(new JpegEncoder(quality: 90));
                    }
                $success = Storage::disk('public')->put($path, (string) $encoded);
                  
                  // return response()->json(['save result', $success, $path]);

                } catch (Exception $e) {
                    // логируем или пробрасываем — зависит от политики вашего приложения
                    throw new Exception("Ошибка при обработке размера {$key}: " . $e->getMessage());
                }
            }

        }
             return $success;
    }


     /**
     * Загружает содержимое исходного изображения и определяет имя файла.
     *
     * Читает файл с помощью file_get_contents() и возвращает его содержимое
     * вместе с именем файла для последующей обработки.
     *
     * @param string $source Абсолютный путь к исходному файлу изображения.
     *
     * @return array{
     *     contents: string|false,
     *     filename: string
     * } Содержимое файла и его имя.
     */
    protected function loadImageData($source): array
    {
        $contents = null;
        // Загружаем из локального файла
        $contents = file_get_contents($source);
        $filename = basename($source);
        return [
            'contents' => $contents,
            'filename' => $filename,
        ];
    }

}
