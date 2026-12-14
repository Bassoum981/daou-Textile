@php
    /*
     * Fond de la page de connexion : la photo du premier produit mis en avant, voilée de noir.
     * Sans produit photographié, simple fond noir.
     */
    $cover = app(\App\Repositories\Contracts\ProductRepository::class)->featured(1)->first()?->coverImage();
    $coverUrl = $cover ? ($cover->hasGeneratedConversion('large') ? $cover->getUrl('large') : $cover->getUrl()) : null;
@endphp

<div class="daou-login-backdrop" aria-hidden="true">
    @if ($coverUrl)
        <img src="{{ $coverUrl }}" alt="" decoding="async">
    @endif
</div>
