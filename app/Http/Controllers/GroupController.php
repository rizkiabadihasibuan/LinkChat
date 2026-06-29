<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    /**
     * List grup yang diikuti user.
     */
    public function index(): JsonResponse
    {
        $me = Auth::user();

        $groups = $me->groups()->get()->map(function ($group) {
            $lastMsg = $group->messages()->latest()->first();

            return [
                'id' => $group->id,
                'name' => $group->name,
                'description' => $group->description,
                'member_count' => $group->members()->count(),
                'last_message' => $lastMsg ? ($lastMsg->sender->name . ': ' . ($lastMsg->type === 'sticker' ? '🎭 Sticker' : $lastMsg->message)) : null,
                'last_message_time' => $lastMsg?->created_at?->format('H:i'),
                'last_message_ts' => $lastMsg?->created_at?->timestamp ?? 0,
                'type' => 'group',
            ];
        })->sortByDesc('last_message_ts')->values();

        return response()->json($groups);
    }

    /**
     * Buat grup baru.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'members' => 'required|array|min:1',
            'members.*' => 'exists:users,id',
        ]);

        $me = Auth::user();

        $group = Group::create([
            'name' => $request->name,
            'description' => $request->description,
            'created_by' => $me->id,
        ]);

        // Tambah creator sebagai admin
        $group->members()->attach($me->id, ['role' => 'admin']);

        // Tambah anggota lain
        foreach ($request->members as $memberId) {
            if ($memberId != $me->id) {
                $group->members()->attach($memberId, ['role' => 'member']);
            }
        }

        return response()->json(['success' => true, 'group' => ['id' => $group->id, 'name' => $group->name]]);
    }

    /**
     * Ambil pesan grup.
     */
    public function messages(Group $group): JsonResponse
    {
        $me = Auth::user();

        // Pastikan user adalah anggota
        if (!$group->members()->where('user_id', $me->id)->exists()) {
            return response()->json(['error' => 'Bukan anggota grup'], 403);
        }

        $messages = $group->messages()->with('sender')->orderBy('created_at', 'asc')->get()
            ->map(fn($msg) => [
                'id' => $msg->id,
                'sender_id' => $msg->sender_id,
                'sender_name' => $msg->sender->name,
                'message' => $msg->message,
                'type' => $msg->type,
                'is_mine' => $msg->sender_id === $me->id,
                'time' => $msg->created_at->format('H:i'),
                'created_at' => $msg->created_at->toISOString(),
            ]);

        return response()->json($messages);
    }

    /**
     * Kirim pesan ke grup.
     */
    public function send(Request $request, Group $group): JsonResponse
    {
        $me = Auth::user();

        if (!$group->members()->where('user_id', $me->id)->exists()) {
            return response()->json(['error' => 'Bukan anggota grup'], 403);
        }

        $request->validate([
            'message' => 'required|string|max:5000',
            'type' => 'in:text,sticker',
        ]);

        $msg = GroupMessage::create([
            'group_id' => $group->id,
            'sender_id' => $me->id,
            'message' => $request->message,
            'type' => $request->type ?? 'text',
        ]);

        return response()->json([
            'id' => $msg->id,
            'sender_id' => $me->id,
            'sender_name' => $me->name,
            'message' => $msg->message,
            'type' => $msg->type,
            'is_mine' => true,
            'time' => $msg->created_at->format('H:i'),
            'created_at' => $msg->created_at->toISOString(),
        ]);
    }

    /**
     * Info & members grup.
     */
    public function info(Group $group): JsonResponse
    {
        return response()->json([
            'id' => $group->id,
            'name' => $group->name,
            'description' => $group->description,
            'members' => $group->members->map(fn($m) => [
                'id' => $m->id,
                'name' => $m->name,
                'phone' => $m->phone,
                'role' => $m->pivot->role,
            ]),
        ]);
    }
}
