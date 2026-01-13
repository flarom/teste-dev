<h2>Mensagem enviada por você para a GlFibra</h2>

<p><strong>Nome:</strong> {{ $contact->name }}</p>
<p><strong>Email:</strong> {{ $contact->email }}</p>

@if($contact->phone)
<p><strong>Telefone:</strong> {{ $contact->phone }}</p>
@endif

@if($contact->whatsapp)
<p><strong>WhatsApp:</strong> {{ $contact->whatsapp }}</p>
@endif

<hr>

<p>{{ $contact->message }}</p>
