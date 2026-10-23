<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Services\CommentService;
use Illuminate\Http\Request;


/**
 * Контроллер для управления комментариями в административной панели.
 *
 * Обеспечивает получение комментариев выбранного поста, сохранение ответа
 * администратора, удаление комментариев и ответов, а также изменение
 * статуса видимости комментария.
 *
 * Использует CommentService для выполнения операций, связанных
 * с получением комментариев и изменением их статуса.
 */
class CommentController extends Controller
{
    /**
     * Возвращает все комментарии выбранного поста для административной панели.
     *
     * Определяет класс модели поста по его типу и получает все связанные
     * комментарии независимо от их статуса видимости.
     *
     * @param string $postType Тип поста: advice, guide, travel или mybook.
     * @param string $postId Идентификатор поста.
     * @param CommentService $comment Сервис для работы с комментариями.
     *
     * @return \Illuminate\Http\JsonResponse JSON-ответ со списком комментариев.
     *
     * @throws \InvalidArgumentException Если указан неизвестный тип поста.
     */
    public function index(string $postType, string $postId, CommentService $comment)
    {
        $model = $comment->getModelClass($postType);
        $commitResult = $comment->getCommentsAdmin($model, $postId);
        return response()->json(['comments' => $commitResult]);
    }


     /**
     * Сохраняет ответ администратора на комментарий.
     *
     * Проверяет текст ответа и передаёт его в CommentService
     * для сохранения в базе данных.
     *
     * @param string $commentId Идентификатор комментария.
     * @param Request $request HTTP-запрос с текстом ответа в поле text.
     * @param CommentService $comment Сервис для работы с комментариями.
     *
     * @return \Illuminate\Http\JsonResponse JSON-ответ с сохранённым ответом администратора.
     *
     * @throws \Illuminate\Validation\ValidationException Если данные не прошли валидацию.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если комментарий не найден.
     */
    public function store(string $commentId, Request $request, CommentService $comment)
    {
        $data = $request->validate([
            'text' => 'string|max:500',
        ]);
        $reply = $data['text'];
         $result = $comment->replyAdmin($commentId, $reply);
        return response()->json([
            'newReply' => $result
        ], 201);
    }


    /**
     * Удаляет комментарий по его идентификатору.
     *
     * Находит комментарий в базе данных и удаляет соответствующую запись.
     *
     * @param string $commentId Идентификатор комментария.
     *
     * @return \Illuminate\Http\JsonResponse JSON-ответ с результатом операции.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если комментарий не найден.
     */
    public function remove(string $commentId)
    {
        $comment = Comment::findOrFail($commentId);
        $comment->delete();
        return response()->json([
            'success' => true
        ]);
    }


    /**
     * Изменяет статус видимости комментария.
     *
     * Переключает статус комментария между видимым (1) и скрытым (0).
     *
     * @param string $commentId Идентификатор комментария.
     * @param CommentService $comment Сервис для работы с комментариями.
     *
     * @return \Illuminate\Http\JsonResponse JSON-ответ с новым статусом комментария.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если комментарий не найден.
     */
    public function changeStatus(string $commentId, CommentService $comment)
    {
        $result = $comment->changeStatusComment($commentId);
        return response()->json(['change' => $result]);
    }


    /**
     * Удаляет ответ администратора на комментарий.
     *
     * Устанавливает значение поля admin_reply в null и сохраняет изменения
     * в базе данных. Сам комментарий при этом остаётся.
     *
     * @param string $commentId Идентификатор комментария.
     *
     * @return \Illuminate\Http\JsonResponse JSON-ответ с результатом операции.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Если комментарий не найден.
     */
    public function replyDelete(string $commentId)
    {
        $comment = Comment::findOrFail($commentId);
        $comment->admin_reply = null;
        $comment->save();
        return response()->json([
            'success' => true
        ]);
    }
}
