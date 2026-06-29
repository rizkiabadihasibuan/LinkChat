<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        Auth::user()->update(['last_seen' => now()]);
        return view('linkchat.index');
    }

    /**
     * Ambil pesan antara auth user dan user target.
     */
    public function messages(User $user): JsonResponse
    {
        $me = Auth::user();
        $me->update(['last_seen' => now()]);

        $messages = Message::where(function ($q) use ($me, $user) {
            $q->where('sender_id', $me->id)->where('receiver_id', $user->id);
        })->orWhere(function ($q) use ($me, $user) {
            $q->where('sender_id', $user->id)->where('receiver_id', $me->id);
        })->orderBy('created_at', 'asc')->get();

        // Mark as read
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $me->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json($messages->map(fn($msg) => [
            'id' => $msg->id,
            'sender_id' => $msg->sender_id,
            'message' => $msg->message,
            'type' => $msg->type ?? 'text',
            'is_mine' => $msg->sender_id === $me->id,
            'time' => $msg->created_at->format('H:i'),
            'read_at' => $msg->read_at,
            'created_at' => $msg->created_at->toISOString(),
        ]));
    }

    /**
     * Kirim pesan (text atau sticker).
     */
    public function send(Request $request): JsonResponse
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:5000',
            'type' => 'in:text,sticker',
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'type' => $request->type ?? 'text',
        ]);

        Auth::user()->update(['last_seen' => now()]);

        try {
            broadcast(new MessageSent($message))->toOthers();
        } catch (\Exception $e) {}

        return response()->json([
            'id' => $message->id,
            'sender_id' => $message->sender_id,
            'message' => $message->message,
            'type' => $message->type,
            'is_mine' => true,
            'time' => $message->created_at->format('H:i'),
            'read_at' => null,
            'created_at' => $message->created_at->toISOString(),
        ]);
    }

    public function markRead(User $user): JsonResponse
    {
        Message::where('sender_id', $user->id)
            ->where('receiver_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
        return response()->json(['ok' => true]);
    }

    public function heartbeat(): JsonResponse
    {
        Auth::user()->update(['last_seen' => now()]);
        return response()->json(['ok' => true]);
    }

    /**
     * Hapus semua chat dengan user tertentu.
     */
    public function deleteChat(User $user): JsonResponse
    {
        $me = Auth::user();
        Message::where(function ($q) use ($me, $user) {
            $q->where('sender_id', $me->id)->where('receiver_id', $user->id);
        })->orWhere(function ($q) use ($me, $user) {
            $q->where('sender_id', $user->id)->where('receiver_id', $me->id);
        })->delete();

        return response()->json(['ok' => true]);
    }

    /**
     * Lihat profil user lain.
     */
    public function userProfile(User $user): JsonResponse
    {
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'phone' => $user->phone,
            'about' => $user->about ?? 'Hey there! I am using LinkChat',
            'online' => $user->isOnline(),
            'last_seen' => $user->last_seen?->diffForHumans(),
            'joined' => $user->created_at->format('d M Y'),
        ]);
    }

    /**
     * Daftar stiker yang tersedia.
     */
    public function stickers(): JsonResponse
    {
        $stickers = [
            ['id' => 'hi', 'emoji' => '👋', 'label' => 'Hi'],
            ['id' => 'love', 'emoji' => '❤️', 'label' => 'Love'],
            ['id' => 'laugh', 'emoji' => '😂', 'label' => 'Laugh'],
            ['id' => 'sad', 'emoji' => '😢', 'label' => 'Sad'],
            ['id' => 'fire', 'emoji' => '🔥', 'label' => 'Fire'],
            ['id' => 'thumbsup', 'emoji' => '👍', 'label' => 'OK'],
            ['id' => 'clap', 'emoji' => '👏', 'label' => 'Clap'],
            ['id' => 'think', 'emoji' => '🤔', 'label' => 'Think'],
            ['id' => 'star', 'emoji' => '⭐', 'label' => 'Star'],
            ['id' => 'cool', 'emoji' => '😎', 'label' => 'Cool'],
            ['id' => 'cry', 'emoji' => '😭', 'label' => 'Cry'],
            ['id' => 'angry', 'emoji' => '😡', 'label' => 'Angry'],
            ['id' => 'party', 'emoji' => '🎉', 'label' => 'Party'],
            ['id' => 'rocket', 'emoji' => '🚀', 'label' => 'Rocket'],
            ['id' => 'heart_eyes', 'emoji' => '😍', 'label' => 'Heart Eyes'],
            ['id' => 'pray', 'emoji' => '🙏', 'label' => 'Pray'],
            ['id' => 'muscle', 'emoji' => '💪', 'label' => 'Strong'],
            ['id' => 'wave', 'emoji' => '🌊', 'label' => 'Wave'],
            ['id' => 'ghost', 'emoji' => '👻', 'label' => 'Ghost'],
            ['id' => 'skull', 'emoji' => '💀', 'label' => 'Dead'],
            ['id' => 'peace', 'emoji' => '✌️', 'label' => 'Peace'],
            ['id' => 'coffee', 'emoji' => '☕', 'label' => 'Coffee'],
            ['id' => 'sun', 'emoji' => '☀️', 'label' => 'Sun'],
            ['id' => 'moon', 'emoji' => '🌙', 'label' => 'Moon'],
        ];

        return response()->json($stickers);
    }
}
