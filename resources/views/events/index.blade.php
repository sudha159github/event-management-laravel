<x-app-layout>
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
                </tr>

                @foreach($events as $event)
                    <tr>
                        <td>{{ $event->name }}</td>
                        <td>{{ $event->event_date }}</td>
                        <td>{{ $event->location }}</td>
                        <td>Rs. {{ $event->ticket_price }}</td>
                        <td>{{ $event->available_seats }}</td>
                    </tr>
                @endforeach
            </table>
        @else
            <p>No events available.</p>
        @endif
    </div>
</x-app-layout>
