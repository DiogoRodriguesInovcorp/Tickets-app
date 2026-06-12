<h2>Novo ticket criado</h2>

<p><strong>Número:</strong> {{ $ticket->number }}</p>
<p><strong>Assunto:</strong> {{ $ticket->subject }}</p>
<p><strong>Inbox:</strong> {{ $ticket->inbox?->name }}</p>
<p><strong>Estado:</strong> {{ $ticket->status?->name }}</p>

<p>
    Foi criado um novo ticket no sistema.
</p>
