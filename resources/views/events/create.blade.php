<form method="POST" action="/events">
    @csrf
    <input type="text" name="name" placeholder="Event Name"><br>
    <textarea name="description"></textarea><br>
    <input type="datetime-local" name="event_date"><br>
    <input type="text" name="location"><br>
    <input type="number" name="ticket_price"><br>
    <input type="number" name="available_seats"><br>
    <button type="submit">Create Event</button>
</form>
