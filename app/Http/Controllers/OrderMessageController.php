<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use App\Services\OrderMessages;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderMessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $conversations = ServiceOrder::query()->chatFor($user)
            ->with(['buyer', 'freelancer', 'messages' => fn ($messages) => $messages->latest('id')->limit(1)])
            ->withExists('messages')->withMax('messages', 'id')->orderByDesc('messages_exists')
            ->orderByDesc('messages_max_id')->latest()->orderByDesc('id')->paginate(15)->withQueryString();

        $order = $request->filled('order')
            ? ServiceOrder::query()->chatFor($user)->with(['buyer', 'freelancer'])->findOrFail($request->integer('order'))
            : $conversations->first();

        $history = $order?->messages()->with('author')->latest('id')->cursorPaginate(40, cursorName: 'history')
            ->appends(['order' => $order->id]);

        return view('orders.messages', [
            'user' => $user,
            'conversations' => $conversations,
            'order' => $order,
            'history' => $history,
            'inbox' => $request->route()->getName(),
        ]);
    }

    public function store(Request $request, ServiceOrder $order, OrderMessages $messages): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        abort_unless(ServiceOrder::query()->chatFor($user)->whereKey($order->id)->exists(), 404);
        $fields = $request->validate(['body' => ['required', 'string', 'max:3000']]);
        $message = $messages->send($order, $user, $fields['body']);

        return $request->expectsJson()
            ? response()->json(['message' => $messages->payload($message)], 201)
            : to_route($user->hasRole('buyer') ? 'buyer.messages' : 'freelancer.messages', ['order' => $order->id]);
    }

    public function stream(Request $request, ServiceOrder $order, OrderMessages $messages): StreamedResponse
    {
        $chat = ServiceOrder::query()->chatFor($request->user())->whereKey($order->id);
        abort_unless($chat->exists(), 404);
        $after = max(0, (int) $request->header('Last-Event-ID', $request->integer('after')));

        return response()->stream(function () use ($order, $chat, $after, $messages): void {
            $batch = $order->messages()->whereIn('service_order_id', $chat->select('id'))
                ->where('id', '>', $after)->orderBy('id')->limit(100)->with('author')->get();

            echo "retry: 750\n: connected\n\n";
            foreach ($batch as $message) {
                $data = json_encode($messages->payload($message), JSON_THROW_ON_ERROR);
                echo "id: {$message->id}\nevent: chat-message\ndata: {$data}\n\n";
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'private, no-store, no-transform',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
