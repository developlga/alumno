<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Livewire\WithFileUploads;


new class extends Component {
     use WithFileUploads;
    public string $name = '';
    public string $email = '';
    public string $telefono = '';
    public string $link = '';
    public $foto;
    public $fotoActual;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
        $this->telefono = Auth::user()->telefono; 
        $this->link = Auth::user()->link;
        $this->fotoActual = Auth::user()->foto;
        $this->foto = null;
        
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
            'telefono' => ['required','string','max:20'],
            'link' => ['nullable', 'string', 'max:255'],
            'foto' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        
       if ($this->foto) {
        $fotoPath = $this->foto->store('fotos', 'public');
        $validated['foto'] = $fotoPath;
    }



       
        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

       
        $this->dispatch('profile-updated'); // sin argumentos, así tu <x-action-message> escucha
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Profile')" :subheading="__('Actualizar datos personales y correo electronico.')" class="mt-6">
        <form wire:submit.prevent="updateProfileInformation" class="my-6 w-full space-y-6" enctype="multipart/form-data">
            
            <div class="flex items-center space-x-4">
                @if ($foto)
                    <img src="{{ $foto->temporaryUrl() }}" class="h-16 w-16 rounded-full object-cover">
                @elseif ($fotoActual)
                    <img src="{{ asset('storage/' . $fotoActual) }}?{{ time() }}" class="h-16 w-16 rounded-full object-cover">
                @else
                    <img src="{{ asset('images/default-avatar.png') }}" class="h-16 w-16 rounded-full object-cover">
                @endif
            </div>

            <flux:input wire:model="foto" type="file" :label="__('Nueva foto de perfil')" />

            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />

            <div>
                <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

        <flux:input
            wire:model="telefono"
            :label="__('Telefono')"
            type="number"
            required
            autocomplete="telefono"
            :placeholder="__('telefono')"
            viewable
        />

        <flux:input
            wire:model="link"
            :label="__('Enlace personal')"
            type="text"
            required
            autocomplete="URL"
            :placeholder="__('URL')"
            viewable
        />

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full">{{ __('Save') }}</flux:button>
                </div>

                <x-action-message class="me-3" on="profile-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>
