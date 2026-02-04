<div class="max-w-7xl mx-auto px-6 py-6">

    <div class="py-6 px-6 max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold mb-4">{{ $event->name }}</h2>

        <p><strong>Date:</strong> {{ $event->event_date }}</p>
        <p><strong>Location:</strong> {{ $event->location }}</p>
        <p><strong>Price:</strong> Rs. {{ $event->ticket_price }}</p>
        <p><strong>Available Seats:</strong> {{ $event->available_seats }}</p>

        <a href="{{ route('events.index') }}"
           class="inline-block mt-4 text-blue-600 underline">
            ← Back to Events
        </a>
    </div>
    @if(session('success'))
    <p class="text-green-600">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p class="text-red-600">{{ session('error') }}</p>
@endif

<form method="POST" action="{{ route('events.book', $event) }}">
    @csrf

    <label class="block mt-4">Number of Tickets</label>
    <input type="number" name="quantity" min="1"
           class="border p-2 w-32" required>

    <button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">
        Book Now
    </button>
</form>


