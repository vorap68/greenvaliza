<?php

namespace App\Http\Controllers\Admin\Adding;

use App\Http\Controllers\Controller;
use App\Models\Posts\AdvicePost;
use App\Models\Posts\GuidePost;
use App\Models\Posts\MybookPost;
use App\Models\Posts\TravelPost;
use App\Services\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;


/**
 * Контроллер для создания поста во всех  категориях кроме travel-final 
 * (для travel-final отдельный контроллер) 
 */
class PostSingleCreatorController extends Controller
{
    protected SlugService $slugService;

    /**
     * Конструктор для внедрения сервиса генерации slugов
     * @param SlugService $slugService 
     */
    public function __construct(SlugService $slugService)
    {
        $this->slugService = $slugService;
    }


    /**
     * метод для создания поста в категориях travel, guide, advice, mybook для компонента post single
     * @param  Request $request  Объект запроса, содержащий данные для создания поста
     *   заголовок, описание, категория, родительский заголовок (для таблицы) и изображение (для карточки меню)
     * @param  CardCreatorController $cardCreate  Контроллер для создания карточки меню и сохранения изображения
     * @return \Illuminate\Http\JsonResponse    
     */
    public function createPost(Request $request, CardCreatorController $cardCreate)
    {
        $validated = $request->validate([
            'title'        => 'required|string',
            'description'  => 'nullable|string',
            'category' => 'required|in:travel,guide,advice,mybook',
            'parent_title' => 'nullable|string',
            'image'        => 'required|image|max:14096',
        ]);
        $slug = $this->slugService->make($validated['title']);
        // Создаем запись в главном меню категории - пост-заставку 
        // метод createCard из CardCreatorController
        DB::beginTransaction();
        try {
            $postCard = $cardCreate->createCard(
                title: $validated['title'],
                slug: $slug,
                description: $validated['description'],
                image: $validated['image'] ?? null,
                category: $validated['category'],
                type: 'post'
            );
            // Сохряняем изображение на диске и создаем ресайзы
            // метод createImage из CardCreatorController
            // проверка наличия фото  не работает в тестах 

            $imageContent = $request->file('image');
            $imageResult = $cardCreate->createImage($imageContent, $validated['category'], $postCard);
            if (! $imageResult['success']) {
                throw new \RuntimeException(
                    'Фото или ресайзы не сохранились'
                );
            }
            // Создание поста в таблице. 
            $model = match ($validated['category']) {
                'travel'  => TravelPost::class,
                'guide'  => GuidePost::class,
                'advice' => AdvicePost::class,
                'mybook' => MybookPost::class,
            };

            $post = $model::create([
                'title'       => $validated['title'],
                'slug'        => $slug,
                'description' => $validated['description'],
                'content'     => '',
                'menu_id'     => $postCard->id ?? null,
            ]);
            DB::commit();
            return response()->json(['post_id' => $post->id,]);
        } catch (Throwable  $e) {
            // 3. В случае любой ошибки отменяем все изменения
            DB::rollBack();

            // (Опционально) Логируем ошибку или выводим сообщение пользователю
            Log::error('Ошибка транзакции: ' . $e->getMessage());

            // Возвращаем ошибку или выбрасываем исключение дальше
            throw $e;
        }

        // 'File_Location' => $imageResult['File_Location']]);
    }
}
