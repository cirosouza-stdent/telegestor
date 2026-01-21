<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ChannelStoreRequest;
use App\Http\Requests\Admin\ChannelUpdateRequest;
use App\Models\Channel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ChannelController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Channel::class, 'channel');
    }

    public function index(): View
    {
        return view('admin.channels.index');
    }

    public function create(): View
    {
        return view('admin.channels.create');
    }

    public function store(ChannelStoreRequest $request): RedirectResponse
    {
        $channel = Channel::create($request->validated());

        // TODO: Integrar com API do Telegram para validar o canal informado.

        return redirect()
            ->route('admin.channels.edit', $channel)
            ->with('status', 'Canal criado com sucesso.');
    }

    public function show(Channel $channel): View
    {
        return view('admin.channels.show', compact('channel'));
    }

    public function edit(Channel $channel): View
    {
        return view('admin.channels.edit', compact('channel'));
    }

    public function update(ChannelUpdateRequest $request, Channel $channel): RedirectResponse
    {
        $channel->update($request->validated());

        // TODO: Disparar sincronização de membros no Telegram após atualizar canal.

        return redirect()
            ->route('admin.channels.edit', $channel)
            ->with('status', 'Canal atualizado com sucesso.');
    }

    public function destroy(Channel $channel): RedirectResponse
    {
        $channel->delete();

        return redirect()
            ->route('admin.channels.index')
            ->with('status', 'Canal removido com sucesso.');
    }
}
