<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SubscriptionStoreRequest;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class SubscriptionController extends Controller
{
    public function store(SubscriptionStoreRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $plan = Plan::with('channel')->findOrFail($validated['plan_id']);

        $subscription = DB::transaction(function () use ($validated, $plan) {
            $subscription = Subscription::create([
                'user_id' => $validated['user_id'],
                'channel_id' => $plan->channel_id,
                'plan_id' => $plan->id,
                'status' => 'pending',
                'metadata' => $validated['metadata'] ?? [],
            ]);

            Payment::create([
                'subscription_id' => $subscription->id,
                'amount_cents' => $plan->price_cents,
                'currency' => $plan->currency,
                'provider' => $validated['payment_provider'],
                'status' => 'pending',
            ]);

            // TODO: Criar cobrança no provedor de pagamentos (Stripe/PIX) e retornar instruções ao usuário.

            return $subscription;
        });

        return response()->json([
            'subscription_id' => $subscription->id,
            'status' => $subscription->status,
        ], Response::HTTP_CREATED);
    }

    public function show(Subscription $subscription): JsonResponse
    {
        $subscription->load(['plan', 'channel', 'payments']);

        return response()->json($subscription);
    }
}
