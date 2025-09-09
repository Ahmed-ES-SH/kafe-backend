<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Http\Services\ImageService;
use App\Http\Traits\ApiResponse;
use App\Models\Conversation;
use App\Models\ConversationBlock;
use App\Http\Services\ChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;

class ConversationController extends Controller
{
    use ApiResponse;
    protected $chatService;
    protected $imageservice;

    public function __construct(ChatService $chatService, ImageService $imageService)
    {
        $this->chatService = $chatService;
        $this->imageservice = $imageService;
    }


    public function StoreConversation(Request $request)
    {
        try {
            // التحقق من صحة البيانات المدخلة
            $request->validate([
                'participant_one_id' => 'required|exists:users,id',
                'participant_two_id' => 'required|exists:users,id',
            ]);

            // التأكد من أن المستخدمين مختلفون
            if ($request->participant_one_id === $request->participant_two_id) {
                return $this->errorResponse('Participants must be different users.', 400);
            }

            // التحقق مما إذا كانت المحادثة موجودة مسبقًا
            $conversation = Conversation::where(function ($query) use ($request) {
                $query->where('participant_one_id', $request->participant_one_id)
                    ->where('participant_two_id', $request->participant_two_id);
            })->orWhere(function ($query) use ($request) {
                $query->where('participant_one_id', $request->participant_two_id)
                    ->where('participant_two_id', $request->participant_one_id);
            })->with(['messages', 'participantOne', 'participantTwo'])->first();

            // إذا كانت المحادثة موجودة بالفعل، نعيدها
            if ($conversation) {
                return $this->successResponse($conversation, 201, 'Conversation already exists.');
            }
            // إنشاء محادثة جديدة
            $conversation = Conversation::create([
                'participant_one_id' => $request->participant_one_id,
                'participant_two_id' => $request->participant_two_id,
            ]);

            $conversation->load(['participantOne', 'participantTwo']);


            return $this->successResponse($conversation, 201, 'Conversation created successfully.');
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function getConversation(Request $request)
    {
        // ✅ تحقق من صحة البيانات
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer|exists:users,id',
            'conversation_id' => 'required|integer|exists:conversations,id',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 422);
        }

        $userId = $request->input('user_id');
        $conversationId = $request->input('conversation_id');

        try {
            // ✅ التأكد أن المستخدم طرف في المحادثة
            $conversation = Conversation::with([
                'participantOne:id,name,image',
                'participantTwo:id,name,image',
            ])
                ->where('id', $conversationId)
                ->where(function ($query) use ($userId) {
                    $query->where('participant_one_id', $userId)
                        ->orWhere('participant_two_id', $userId);
                })
                ->first();

            if (!$conversation) {
                return $this->errorResponse("Conversation not found or access denied", 404);
            }

            $otherParticipant = $conversation->participant_one_id == $userId
                ? $conversation->participantTwo
                : $conversation->participantOne;

            return $this->successResponse([
                'id' => $conversation->id,
                'participant' => [
                    'id' => $otherParticipant->id,
                    'name' => $otherParticipant->name,
                    'image' => $otherParticipant->image,
                ],
                'messages' => $conversation->messages
            ], 200);
        } catch (\Exception $e) {
            return $this->errorResponse("Server error: " . $e->getMessage(), 500);
        }
    }


    public function setActiveConversation(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|integer|exists:conversations,id',
        ]);
        $user = $request->user();
        $userId = $user->id;
        $conversationId = $request->conversation_id;

        Cache::put("user:{$userId}:active_conversation", $conversationId, now()->addMinutes(30));

        return response()->json(['message' => 'Conversation marked as active']);
    }


    public function clearActiveConversation(Request $request)
    {
        $user = $request->user();
        $userId = $user->id;
        Cache::forget("user:{$userId}:active_conversation");

        return response()->json(['message' => 'Active conversation cleared']);
    }


    public function getUserConversations($id)
    {
        try {
            $conversations = Conversation::with([
                'participantOne:id,name,image',
                'participantTwo:id,name,image',
                'lastMessage',
                'unreadMessages'
            ])
                ->where(function ($query) use ($id) {
                    $query->where('participant_one_id', $id)
                        ->orWhere('participant_two_id', $id);
                })
                ->orderByDesc('updated_at')
                ->get();

            // معالجة المحادثات لتحديد الطرف الآخر
            $filtered = $conversations->map(function ($conversation) use ($id) {
                $otherParticipant = $conversation->participant_one_id == $id
                    ? $conversation->participantTwo
                    : $conversation->participantOne;

                $unreadCount = $conversation->unreadMessages
                    ->where('sender_id', $otherParticipant->id) // فقط إن كانت مرسلة من الطرف الآخر
                    ->count();

                return [
                    'id' => $conversation->id,
                    'participant' => [
                        'id' => $otherParticipant->id,
                        'name' => $otherParticipant->name,
                        'image' => $otherParticipant->image,
                    ],
                    'last_message' => $conversation->lastMessage ? [
                        'id' => $conversation->lastMessage->id,
                        'message' => $conversation->lastMessage->message,
                        'message_type' => $conversation->lastMessage->message_type,
                        'attachment' => $conversation->lastMessage->attachment,
                        'sender_id' => $conversation->lastMessage->sender_id,
                        'created_at' => $conversation->lastMessage->created_at,
                    ] : null,
                    'unread_count' => $unreadCount,
                ];
            });

            return $this->successResponse($filtered, 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }


    public function blockUser(Request $request)
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return $this->errorResponse('User not authenticated', 401);
            }

            $request->validate([
                'conversation_id' => 'required|exists:conversations,id',
                'blocked_user' => 'required|exists:users,id',
            ]);

            $conversationId = $request->conversation_id;
            $blockedUserId = $request->blocked_user;

            // التحقق من أن المستخدم هو أحد المشاركين في المحادثة
            $conversation = Conversation::where('id', $conversationId)
                ->where(function ($query) use ($userId) {
                    $query->where('participant_one_id', $userId)
                        ->orWhere('participant_two_id', $userId);
                })->first();

            if (!$conversation) {
                return $this->errorResponse('Conversation not found or unauthorized', 403);
            }

            // التحقق من وجود حظر سابق
            $existingBlock = ConversationBlock::where('conversation_id', $conversationId)
                ->where('blocked_by', $userId)
                ->where('blocked_user', $blockedUserId)
                ->first();

            if ($existingBlock) {
                return $this->errorResponse('User is already blocked', 400);
            }

            // إضافة الحظر إلى قاعدة البيانات
            ConversationBlock::create([
                'conversation_id' => $conversationId,
                'blocked_by' => $userId,
                'blocked_user' => $blockedUserId,
            ]);

            return $this->successResponse('User has been blocked successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function unblockUser(Request $request)
    {
        try {
            $userId = Auth::id();
            if (!$userId) {
                return $this->errorResponse('User not authenticated', 401);
            }

            $request->validate([
                'conversation_id' => 'required|exists:conversations,id',
                'blocked_user' => 'required|exists:users,id',
            ]);

            $conversationId = $request->conversation_id;
            $blockedUserId = $request->blocked_user;

            // التحقق من وجود سجل الحظر
            $block = ConversationBlock::where('conversation_id', $conversationId)
                ->where('blocked_by', $userId)
                ->where('blocked_user', $blockedUserId)
                ->first();

            if (!$block) {
                return $this->errorResponse('No block record found', 404);
            }

            // حذف سجل الحظر
            $block->delete();

            return $this->successResponse('User has been unblocked successfully', 200);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
