<h2>Nova resposta no ticket</h2>

<p><strong>Número:</strong> {{ $ticket->number }}</p>
<p><strong>Assunto:</strong> {{ $ticket->subject }}</p>

<hr>

<p>{!! nl2br(e($ticketMessage->body)) !!}</p>
