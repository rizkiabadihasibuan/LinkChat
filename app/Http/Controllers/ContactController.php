<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * List semua kontak yang sudah disimpan user.
     */
    public function index(): JsonResponse
    {
        $me = Auth::user();
        $me->update(['last_seen' => now()]);

        $contacts = Contact::where('user_id', $me->id)
            ->with('contactUser')
            ->get()
            ->map(function ($c) use ($me) {
                $user = $c->contactUser;
                if (!$user) return null;

                $lastMsg = \App\Models\Message::where(function ($q) use ($me, $user) {
                    $q->where('sender_id', $me->id)->where('receiver_id', $user->id);
                })->orWhere(function ($q) use ($me, $user) {
                    $q->where('sender_id', $user->id)->where('receiver_id', $me->id);
                })->latest('created_at')->first();

                $unread = \App\Models\Message::where('sender_id', $user->id)
                    ->where('receiver_id', $me->id)
                    ->whereNull('read_at')
                    ->count();

                return [
                    'id' => $user->id,
                    'name' => $c->nickname ?: $user->name,
                    'phone' => $user->phone,
                    'about' => $user->about ?? '',
                    'online' => $user->isOnline(),
                    'last_seen' => $user->last_seen?->diffForHumans(short: true),
                    'last_message' => $lastMsg?->message,
                    'last_message_type' => $lastMsg?->type ?? 'text',
                    'last_message_time' => $lastMsg?->created_at?->format('H:i'),
                    'last_message_ts' => $lastMsg?->created_at?->timestamp ?? 0,
                    'unread_count' => $unread,
                    'type' => 'contact',
                ];
            })
            ->filter()
            ->sortByDesc('last_message_ts')
            ->values();

        return response()->json($contacts);
    }

    /**
     * Tambah kontak baru berdasarkan nomor HP.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required|string|min:10|max:15',
            'nickname' => 'nullable|string|max:100',
        ]);

        $me = Auth::user();

        // Cari user berdasarkan nomor HP
        $target = User::where('phone', $request->phone)->first();

        if (!$target) {
            return response()->json(['error' => 'Nomor tidak terdaftar di LinkChat'], 404);
        }

        if ($target->id === $me->id) {
            return response()->json(['error' => 'Tidak bisa menambahkan diri sendiri'], 422);
        }

        // Cek apakah sudah ada
        $exists = Contact::where('user_id', $me->id)->where('contact_id', $target->id)->exists();
        if ($exists) {
            return response()->json(['error' => 'Kontak sudah tersimpan'], 422);
        }

        Contact::create([
            'user_id' => $me->id,
            'contact_id' => $target->id,
            'nickname' => $request->nickname,
        ]);

        return response()->json(['success' => true, 'name' => $target->name, 'phone' => $target->phone]);
    }

    /**
     * Hapus kontak.
     */
    public function destroy(User $user): JsonResponse
    {
        Contact::where('user_id', Auth::id())->where('contact_id', $user->id)->delete();
        return response()->json(['success' => true]);
    }
}
