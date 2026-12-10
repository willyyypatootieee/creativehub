<?php

namespace App\Http\Controllers;

use App\Models\OrderActivity;
use App\Models\ServiceOrder;
use App\Services\OrderMessages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $orders = ServiceOrder::query()->with(['buyer', 'freelancer'])->latest();

        if ($user->hasRole('freelancer')) {
            $orders->where('freelancer_id', $user->id)->whereNotIn('payment_status', ['pending', 'failed']);
        } else {
            $orders->where('buyer_id', $user->id);
        }

        return view('orders.index', ['orders' => $orders->paginate(20), 'user' => $user]);
    }

    public function show(Request $request, ServiceOrder $order): View
    {
        $this->authorizeOrder($request, $order);

        return view('orders.show', [
            'order' => $order->load(['buyer', 'freelancer', 'activities.author', 'review']),
            'isBuyer' => $request->user()->id === $order->buyer_id,
            'isSeller' => $request->user()->id === $order->freelancer_id,
            'isAdmin' => $request->user()->hasRole('admin'),
        ]);
    }

    public function update(Request $request, ServiceOrder $order, string $action, OrderMessages $messages): RedirectResponse
    {
        $this->authorizeOrder($request, $order);
        $user = $request->user();
        if ($action === 'message') {
            abort_unless(ServiceOrder::query()->chatFor($user)->whereKey($order->id)->exists(), 403);
            $fields = $request->validate(['body' => ['required', 'string', 'max:3000']]);
            $messages->send($order, $user, $fields['body']);

            return to_route('orders.show', $order)->with('success', 'Pesan terkirim.');
        }

        $isBuyer = $user->id === $order->buyer_id;
        $isSeller = $user->id === $order->freelancer_id;
        $isAdmin = $user->hasRole('admin');
        $filePath = null;

        try {
            DB::transaction(function () use ($request, $order, $action, $user, $isBuyer, $isSeller, $isAdmin, &$filePath): void {
                $order->refreshForUpdate();
                $paid = $order->payment_status === 'paid';
                $workStatus = $order->work_status;

                $nextStatus = match ($action) {
                    'deliver' => $paid && $isSeller && in_array($workStatus, ['in_progress', 'revision_requested'], true) ? 'delivered' : null,
                    'revise' => $paid && $isBuyer && $workStatus === 'delivered' ? 'revision_requested' : null,
                    'accept' => $paid && $isBuyer && $workStatus === 'delivered' ? 'completed' : null,
                    'review' => $paid && $isBuyer && $workStatus === 'completed' && $order->listing_id && ! $order->review()->exists() ? $workStatus : null,
                    'dispute' => $paid && $isBuyer && $order->freelancer_id && in_array($workStatus, ['in_progress', 'delivered', 'revision_requested'], true) ? 'disputed' : null,
                    'resume' => $paid && $isAdmin && $workStatus === 'disputed' ? 'in_progress' : null,
                    'refund' => $paid && $isAdmin && $workStatus === 'disputed' ? 'cancelled' : null,
                    'payout' => $paid && $isAdmin && $order->freelancer_id && $workStatus === 'completed' && $order->payout_status === 'held' ? $workStatus : null,
                    default => null,
                };
                abort_if($nextStatus === null, 403);

                $fields = $request->validate([
                    'body' => [in_array($action, ['revise', 'review', 'dispute', 'resume', 'refund', 'payout'], true) ? 'required' : 'nullable', 'string', 'max:3000'],
                    'delivery' => $action === 'deliver' ? ['required', 'file', 'mimes:zip,pdf,jpg,jpeg,png,webp,mp4', 'max:20480'] : ['exclude'],
                ]);

                if ($action === 'review') {
                    $rating = $request->validate(['rating' => ['required', 'integer', 'between:1,5']]);
                    $order->review()->create([...$rating, 'body' => $fields['body'], 'listing_id' => $order->listing_id]);

                    return;
                }

                $activity = ['type' => $action, 'author_id' => $user->id, 'body' => $fields['body'] ?? null];

                if ($action === 'deliver') {
                    $filePath = $fields['delivery']->store('deliveries', 'local');
                    abort_unless($filePath, 500, 'File gagal disimpan.');
                    $activity['file_path'] = $filePath;
                    $activity['file_name'] = $fields['delivery']->getClientOriginalName();
                }

                $order->update([
                    'work_status' => $nextStatus,
                    'payment_status' => $action === 'refund' ? 'refunded' : $order->payment_status,
                    'payout_status' => match ($action) {
                        'refund' => 'cancelled',
                        'payout' => 'recorded',
                        default => $order->payout_status,
                    },
                    'cancelled_at' => $action === 'refund' ? now() : $order->cancelled_at,
                ]);
                $order->activities()->create($activity);
            });
        } catch (Throwable $exception) {
            if ($filePath) {
                Storage::disk('local')->delete($filePath);
            }

            throw $exception;
        }

        return to_route('orders.show', $order)->with('success', 'Pesanan diperbarui.');
    }

    public function download(Request $request, ServiceOrder $order, OrderActivity $activity): StreamedResponse
    {
        $this->authorizeOrder($request, $order);
        abort_unless($activity->service_order_id === $order->id && $activity->file_path && Storage::disk('local')->exists($activity->file_path), 404);

        return Storage::disk('local')->download($activity->file_path, $activity->file_name);
    }

    private function authorizeOrder(Request $request, ServiceOrder $order): void
    {
        $user = $request->user();

        abort_unless($user->hasRole('admin') || $user->id === $order->buyer_id
            || ($user->id === $order->freelancer_id && ! in_array($order->payment_status, ['pending', 'failed'], true)), 404);
    }
}
