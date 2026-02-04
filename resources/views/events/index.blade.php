<div class="max-w-7xl mx-auto px-6 py-6">

<div class="py-6 px-6">
        <h2 class="text-xl font-bold mb-4">Available Events</h2>

        @if($events->count())
            <table border="1" cellpadding="10">
                <tr>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Price</th>
                    <th>Seats</th>
                    <th>Action</th>
                </tr>

                @foreach($events as $event)
                    <tr>
                        <td>{{ $event->name }}</td>
                        <td>{{ $event->event_date }}</td>
                        <td>{{ $event->location }}</td>
                        <td>Rs. {{ $event->ticket_price }}</td>
                        <td>{{ $event->available_seats }}</td>
                        <td>
                            <a href="{{ route('events.show', $event->id) }}"
                               class="text-blue-600 underline">
                                View
                            </a>
                        </td>
                        @auth
    @if(auth()->user()->role === 'admin')
        <td>
            <a href="{{ route('events.edit', $event->id) }}">Edit</a>

            <form action="{{ route('events.destroy', $event->id) }}"
                  method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    @endif
@endauth

                    </tr>
                @endforeach
            </table>
        @else
            <p>No events available.</p>
        @endif
    </div>
