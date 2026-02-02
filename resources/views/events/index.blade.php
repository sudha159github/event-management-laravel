<h2>All Events</h2>

@foreach($events as $event)
    <div>
        <h3>{{ $event->name }}</h3>
        <p>{{ $event->location }}</p>
        <p>₹{{ $event->ticket_price }}</p>
    </div>
@endforeach
