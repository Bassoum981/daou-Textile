Nouveau message reçu sur le site Daou Textile

Nom : {{ $contactMessage->name }}
Téléphone : {{ $contactMessage->phone }}
Reçu le : {{ $contactMessage->created_at?->format('d/m/Y à H:i') }}

Message :
{{ $contactMessage->message }}

Répondre depuis l'administration : {{ url('/admin/messages') }}
