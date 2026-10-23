<?php

namespace App\Services;

use  App\Models\Comment;
use App\Models\Posts\AdvicePost;
use App\Models\Posts\GuidePost;
use App\Models\Posts\MybookPost;
use App\Models\Posts\TravelPost;


/**
 * Сервис для работы с комментариями.
 *
 * Обеспечивает получение комментариев для фронтенда и административной панели,
 * сохранение новых комментариев, изменение их статуса и сохранение ответов администратора.
 * Также определяет класс модели поста по его типу.
 */

class CommentService
{

  /**
     * Возвращает класс модели поста по указанному типу.
     *
     * Используется для определения соответствующей модели поста
     * при работе с различными типами публикаций.
     *
     * @param string $postType Тип поста: advice, guide, travel или mybook.
     *
     * @return class-string<AdvicePost|GuidePost|TravelPost|MybookPost>
     *
     * @throws \InvalidArgumentException Если передан неизвестный тип поста.
     */
    public function getModelClass(string $postType): String
    {
        return match ($postType) {
            'advice' => AdvicePost::class,
            'guide'  => GuidePost::class,
            'travel' => TravelPost::class,
            'mybook' => MybookPost::class,
            default => throw new \InvalidArgumentException(
                "Unknown post type: {$postType}"
            ),
        };
    }


    /**
     * Возвращает опубликованные комментарии к указанному посту для фронтенда.
     *
     * Выбирает комментарии, соответствующие типу и идентификатору поста,
     * со статусом 1 (видимые).
     *
     * @param string $type Тип связанной модели поста.
     * @param string $id Идентификатор поста.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Comment>
     */
    public function getCommentsFront(string $type, string $id)

    {
        $comments = Comment::where(['commentable_type' => $type, 'commentable_id' => $id,'status' => 1])->get();
                    return $comments;
    }


    /**
     * Возвращает все комментарии к указанному посту для административной панели.
     *
     * Выбирает комментарии по типу и идентификатору поста
     * независимо от их статуса.
     *
     * @param string $type Тип связанной модели поста.
     * @param string $id Идентификатор поста.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Comment>
     */
    public function getCommentsAdmin(string $type, string $id)

    {
        $comments = Comment::where(['commentable_type' => $type, 'commentable_id' => $id])->get();
                    return $comments;
    }


     /**
     * Сохраняет новый комментарий.
     *
     * Если пользователь авторизован, связывает комментарий с его учётной записью.
     * Для неавторизованного пользователя сохраняет null в поле user_id.
     *
     * @param array{
     *     commentable_type: string,
     *     commentable_id: int|string,
     *     author_name: string,
     *     content: string
     * } $data Данные для создания комментария.
     *
     * @return Comment Созданная модель комментария.
     */
    public function storeComment(array  $data)
    {
        if (auth()->check()) {
            // пользователь авторизован
            $userId = auth()->id();
        } else {
            // гость
            $userId = null;
        };
      
        $commentOne = Comment::create(
            [
                'user_id' => $userId,
                'commentable_type' => $data['commentable_type'],
                'commentable_id' => $data['commentable_id'],
                'author_name' => $data['author_name'],
                'content' => $data['content'],
            ]
        );
        return $commentOne;
    }

    /**
     * Изменяет статус комментария на противоположный.
     *
     * Если текущий статус равен 1, устанавливает 0;
     * в противном случае устанавливает 1.
     *
     * @param string $id Идентификатор комментария.
     *
     * @return int Новый статус комментария: 0 или 1.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     *         Если комментарий с указанным идентификатором не найден.
     */
    public function changeStatusComment(string $id)
    {
        $comment = Comment::findOrFail($id);
        $comment->status = (int) $comment->status === 1 ? 0 : 1;
        $comment->save();
         return $comment->status; 
        
    }

     /**
     * Сохраняет ответ администратора на комментарий.
     *
     * @param string $id Идентификатор комментария.
     * @param string $reply Текст ответа администратора.
     *
     * @return string Сохранённый текст ответа.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     *         Если комментарий с указанным идентификатором не найден.
     */

    public function replyAdmin(string $id, string  $reply)
    {
       
        $comment = Comment::findOrFail($id);
        $comment->admin_reply =  $reply;
        $comment->save();
         return $comment->admin_reply; 
    }
}
