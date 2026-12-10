<?php

namespace Tests\Feature;

use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_both_participants_can_send_messages_and_resume_the_order_stream(): void
    {
        $seller = User::factory()->create(['role' => 'freelancer']);
        $order = ServiceOrder::factory()->paid()->create(['freelancer_id' => $seller->id]);
        $other = ServiceOrder::factory()->paid()->create(['buyer_id' => $order->buyer_id, 'freelancer_id' => $seller->id]);

        $this->actingAs($order->buyer)->postJson(route('orders.messages.store', $order), ['body' => 'Buyer brief'])->assertCreated();
        $first = $order->messages()->sole();
        $this->postJson(route('orders.messages.store', $other), ['body' => 'Separate conversation'])->assertCreated();
        $reply = $this->actingAs($seller)->postJson(route('orders.messages.store', $order), ['body' => 'Seller reply'])->assertCreated();
        $last = $order->messages()->latest('id')->firstOrFail();
        $reply->assertJsonPath('message.id', $last->id)->assertJsonPath('message.body', 'Seller reply');

        $this->get(route('freelancer.messages', ['order' => $order->id]))->assertOk()
            ->assertSeeTextInOrder(['Buyer brief', 'Seller reply']);

        $content = $this->withHeader('Last-Event-ID', (string) $first->id)
            ->get(route('orders.messages.stream', ['order' => $order, 'after' => 0]))
            ->assertOk()->assertHeader('Content-Type', 'text/event-stream; charset=utf-8')->streamedContent();
        $this->assertStringContainsString("id: {$last->id}\nevent: chat-message", $content);
        $this->assertStringContainsString('Seller reply', $content);
        $this->assertStringNotContainsString('Buyer brief', $content);
        $this->assertStringNotContainsString('Separate conversation', $content);
    }

    public function test_inbox_and_stream_reject_outsiders_and_orders_that_are_not_paid(): void
    {
        $seller = User::factory()->create(['role' => 'freelancer']);
        $order = ServiceOrder::factory()->paid()->create(['freelancer_id' => $seller->id]);
        $this->actingAs(User::factory()->create(['role' => 'buyer']))
            ->get(route('buyer.messages'))->assertOk()->assertSeeText('Belum ada percakapan');
        $this->get(route('buyer.messages', ['order' => $order->id]))->assertNotFound();
        $this->get(route('orders.messages.stream', $order))->assertNotFound();
        $this->postJson(route('orders.messages.store', $order), ['body' => 'Outsider'])->assertNotFound();

        $this->actingAs($order->buyer)->postJson(route('orders.messages.store', $order), ['body' => '    '])->assertUnprocessable();
        $order->update(['payment_status' => 'refunded']);
        $this->get(route('orders.messages.stream', $order))->assertNotFound();
        $this->postJson(route('orders.messages.store', $order), ['body' => 'Refunded'])->assertNotFound();
        $this->assertDatabaseCount('order_activities', 0);
    }
}
