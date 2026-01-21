<?php

namespace Tests\Feature;

use App\Models\Channel;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireChannelFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_admin_can_create_channel(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        Livewire::actingAs($admin)
            ->test(\App\Http\Livewire\ChannelForm::class)
            ->set('telegram_channel_id', '@canal_teste')
            ->set('name', 'Canal Teste')
            ->set('slug', 'canal-teste')
            ->set('description', 'Descrição do canal de teste.')
            ->set('status', 'active')
            ->call('save');

        $channel = Channel::where('slug', 'canal-teste')->first();

        $this->assertNotNull($channel);
        $this->assertEquals('active', $channel->status);
    }

    public function test_validation_rules_are_enforced(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        Livewire::actingAs($admin)
            ->test(\App\Http\Livewire\ChannelForm::class)
            ->set('telegram_channel_id', '')
            ->set('name', '')
            ->set('slug', '')
            ->call('save')
            ->assertHasErrors([
                'telegram_channel_id' => 'required',
                'name' => 'required',
                'slug' => 'required',
            ]);
    }
}
