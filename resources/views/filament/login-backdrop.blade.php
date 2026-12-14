{{-- Fond de la page de connexion : la couverture texturée du kit de marque (comme l'accueil du site). --}}
<div class="daou-login-backdrop" aria-hidden="true">
    <picture>
        <source type="image/webp" media="(max-width: 1023px)" srcset="{{ asset('images/cover/daou-cover-fond-1080.webp') }}">
        <source type="image/webp" srcset="{{ asset('images/cover/daou-cover-fond-1920x1080.webp') }}">
        <img src="{{ asset('images/cover/daou-cover-fond-1920x1080.jpg') }}" alt="" decoding="async">
    </picture>
</div>
