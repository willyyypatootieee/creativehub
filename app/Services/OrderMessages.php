<?php

namespace App\Services;

use App\Models\OrderActivity;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderMessages
{
    public function send(ServiceOrder $order, User $sender, string $body): OrderActivity
    {
        return DB::transaction(function () use ($order, $sender, $body): OrderActivity {
            $chat = ServiceOrder::query()->chatFor($sender)->lockForUpdate()->findOrFail($order->id);

            return $chat->messages()->create(['type' => 'message', 'author_id' => $sender->id, 'body' => $body])->setRelation('author', $sender);
        });
    }

    /** @return array{id: int, author_id: int, author: string, body: string, sent_at: string, time: string} */
    public function payload(OrderActivity $message): array
    {
        return [
            'id' => $message->id,
            'author_id' => $message->author_id,
            'author' => $message->author?->name ?? 'Pengguna',
            'body' => $message->body,
            'sent_at' => $message->created_at->toIso8601String(),
            'time' => $message->created_at->format('d M Y, H:i'),
        ];
    }
}
