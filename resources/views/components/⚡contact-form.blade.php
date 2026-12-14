<?php

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Support\ShopSettings;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Validate;
use Livewire\Component;

/**
 * Formulaire de contact (F10) : enregistré dans l'admin (B07) et envoyé par e-mail au vendeur.
 * Anti-spam : champ piège invisible + 3 envois par adresse IP toutes les 10 minutes.
 */
new class extends Component {
    public const int MAX_ATTEMPTS = 3;

    public const int DECAY_SECONDS = 600;

    #[Validate('required|string|min:2|max:100', as: 'nom')]
    public string $name = '';

    #[Validate(['required', 'string', 'max:30', 'regex:/^\+?[\d\s.-]{8,20}$/'], as: 'téléphone')]
    public string $phone = '';

    #[Validate('required|string|min:10|max:2000', as: 'message')]
    public string $message = '';

    /** Champ piège : invisible pour un humain, rempli par les robots. */
    public string $website = '';

    public bool $sent = false;

    public function send(ShopSettings $settings): void
    {
        $key = 'contact-form:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $this->addError('message', 'Trop de messages envoyés. Réessayez dans '.ceil(RateLimiter::availableIn($key) / 60).' minutes, ou écrivez-nous sur WhatsApp.');

            return;
        }

        $validated = $this->validate();
        RateLimiter::hit($key, self::DECAY_SECONDS);

        if ($this->website !== '') {
            $this->markAsSent();

            return;
        }

        $contactMessage = ContactMessage::create([
            'name' => trim($validated['name']),
            'phone' => trim($validated['phone']),
            'message' => trim($validated['message']),
        ]);

        if ($email = $settings->get('email')) {
            Mail::to($email)->queue(new ContactMessageReceived($contactMessage));
        }

        $this->markAsSent();
    }

    private function markAsSent(): void
    {
        $this->reset('name', 'phone', 'message', 'website');
        $this->sent = true;
    }
};
?>

<div>
    @if ($sent)
        <div class="border-t border-ink pt-6 dark:border-white" role="status">
            <p class="display-title display-sm">Merci, votre message est bien envoyé.</p>
            <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-400">Nous vous rappelons très vite. Pour une réponse immédiate, écrivez-nous sur WhatsApp.</p>
        </div>
    @else
        <form wire:submit="send" class="space-y-8" novalidate>
            <div class="grid gap-8 sm:grid-cols-2">
                <label class="grid gap-1">
                    <span class="field-label">Nom</span>
                    <input type="text" wire:model="name" autocomplete="name" required maxlength="100" class="field" @error('name') aria-invalid="true" aria-describedby="erreur-nom" @enderror>
                    @error('name') <span id="erreur-nom" class="text-sm text-brand-dark dark:text-brand">{{ $message }}</span> @enderror
                </label>
                <label class="grid gap-1">
                    <span class="field-label">Téléphone (WhatsApp si possible)</span>
                    <input type="tel" wire:model="phone" autocomplete="tel" inputmode="tel" required maxlength="30" class="field" @error('phone') aria-invalid="true" aria-describedby="erreur-telephone" @enderror>
                    @error('phone') <span id="erreur-telephone" class="text-sm text-brand-dark dark:text-brand">{{ $message }}</span> @enderror
                </label>
            </div>

            <label class="grid gap-1">
                <span class="field-label">Message</span>
                <textarea wire:model="message" rows="5" required maxlength="2000" class="field" @error('message') aria-invalid="true" aria-describedby="erreur-message" @enderror></textarea>
                @error('message') <span id="erreur-message" class="text-sm text-brand-dark dark:text-brand">{{ $message }}</span> @enderror
            </label>

            {{-- Piège à robots --}}
            <div class="absolute -left-[9999px]" aria-hidden="true">
                <label>Site web <input type="text" wire:model="website" tabindex="-1" autocomplete="off"></label>
            </div>

            <button type="submit" class="btn-solid w-full disabled:opacity-50 sm:w-auto" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="send">Envoyer</span>
                <span wire:loading wire:target="send">Envoi…</span>
            </button>
        </form>
    @endif
</div>
