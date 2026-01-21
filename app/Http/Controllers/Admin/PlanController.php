<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PlanStoreRequest;
use App\Http\Requests\Admin\PlanUpdateRequest;
use App\Models\Channel;
use App\Models\Plan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PlanController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Plan::class, 'plan');
    }

    public function index(): View
    {
        return view('admin.plans.index');
    }

    public function create(): View
    {
        $channels = Channel::orderBy('name')->pluck('name', 'id');

        return view('admin.plans.create', compact('channels'));
    }

    public function store(PlanStoreRequest $request): RedirectResponse
    {
        $plan = Plan::create($request->validated());

        // TODO: Criar plano no provedor de pagamentos (Stripe/PIX) e armazenar identificadores externos.

        return redirect()
            ->route('admin.plans.edit', $plan)
            ->with('status', 'Plano criado com sucesso.');
    }

    public function show(Plan $plan): View
    {
        return view('admin.plans.show', compact('plan'));
    }

    public function edit(Plan $plan): View
    {
        $channels = Channel::orderBy('name')->pluck('name', 'id');

        return view('admin.plans.edit', compact('plan', 'channels'));
    }

    public function update(PlanUpdateRequest $request, Plan $plan): RedirectResponse
    {
        $plan->update($request->validated());

        // TODO: Atualizar plano no provedor de pagamentos e sincronizar valores.

        return redirect()
            ->route('admin.plans.edit', $plan)
            ->with('status', 'Plano atualizado com sucesso.');
    }

    public function destroy(Plan $plan): RedirectResponse
    {
        $plan->delete();

        return redirect()
            ->route('admin.plans.index')
            ->with('status', 'Plano removido com sucesso.');
    }
}
