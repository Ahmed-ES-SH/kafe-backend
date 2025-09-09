<?php

namespace App\Http\Services;

use App\Http\Services\ImageService;
use App\Models\Message;
use Illuminate\Support\Arr;
use Pusher\Pusher;
use Illuminate\Support\Facades\Cache;

class ChatService
{
    protected $pusher;
    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->pusher = new Pusher(
            config('broadcasting.connections.pusher.key'),
            config('broadcasting.connections.pusher.secret'),
            config('broadcasting.connections.pusher.app_id'),
            [
                'cluster' => config('broadcasting.connections.pusher.options.cluster'),
                'useTLS' => config('broadcasting.connections.pusher.options.useTLS'),
            ]
        );

        $this->imageService = $imageService;
    }

    /**
     * إرسال رسالة في المحادثة عبر Pusher
     */
    public function sendMessage(array $data)
    {
        try {
            // ✅ حفظ الرسالة في قاعدة البيانات
            $message = Message::create(Arr::except($data, ['attachment']));

            // ✅ معالجة المرفقات إن وجدت
            if (isset($data['attachment'])) {
                $this->imageService->uploadChatAttachment($data['attachment'], $message);
            }

            // ✅ إرسال الرسالة عبر Pusher
            $this->pusher->trigger(
                'conversation.' . $data['conversation_id'], // قناة المحادثة
                'MessageSent', // اسم الحدث
                [
                    'id' => $message->id,
                    'conversation_id' => $message->conversation_id,
                    'sender_id' => $message->sender_id,
                    'receiver_id' => $message->receiver_id,
                    'message' => $message->message,
                    'is_read' => false,
                    'message_type' => $message->message_type,
                    'attachment' => $message->attachment ?? null,
                    'created_at' => $message->created_at->toDateTimeString(),
                ]
            );

            $activeConversation = Cache::get("user:{$message->receiver_id}:active_conversation");

            if ($activeConversation != $message->conversation_id) {
                // ✅ حساب عدد الرسائل غير المقروءة للمستقبل
                $unreadCount = Message::where('receiver_id', $message->receiver_id)
                    ->where('is_read', false)
                    ->count();

                // ✅ إرسال إشعار إلى المستقبل لتحديث العداد
                $this->pusher->trigger(
                    'user.' . $message->receiver_id, // قناة خاصة بالمستقبل
                    'UnreadMessageUpdated', // اسم الحدث
                    [
                        'conversation_id' => $message->conversation_id,
                        'unread_count' => $unreadCount,
                        'message' => [
                            'id' => $message->id,
                            'conversation_id' => $message->conversation_id,
                            'sender_id' => $message->sender_id,
                            'message' => $message->message,
                            'is_read' => false,
                            'message_type' => $message->message_type,
                            'attachment' => $message->attachment ?? null,
                            'created_at' => $message->created_at->toDateTimeString(),
                        ]
                    ]
                );
            }

            return ['success' => true, 'message' => $message];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
