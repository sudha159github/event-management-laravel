<x-app-layout>
    <div class="py-6 px-6 max-w-4xl mx-auto">
        <h2 class="text-xl font-bold mb-4">Edit Event</h2>

        <form method="POST" action="{{ route('events.update', $event->id) }}">
            @csrf
            @method('PUT')

            <input type="text" name="name" value="{{ $event->name }}" required><br><br>
            <textarea name="description" required>{{ $event->description }}</textarea><br><br>
            <input type="datetime-local" name="event_date"
                   value="{{ \Carbon\Carbon::parse($event->event_date)->format('Y-m-d\TH:i') }}"><br><br>
            <input type="text" name="location" value="{{ $event->location }}"><br><br>
            <input type="number" name="ticket_price" value="{{ $event->ticket_price }}"><br><br>
            <input type="number" name="available_seats" value="{{ $event->available_seats }}"><br><br>

            <button type="submit">Update Event</button>
        </form>
    </div>
</x-app-layout>
