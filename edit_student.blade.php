<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>

    <form method="POST" action="/students/update/{{ $student->id }}">
        @csrf
        <label>First Name:</label>
        <input type="text" name="first_name" value="{{ $student->first_name }}" required><br>

        <label>Last Name:</label>
        <input type="text" name="last_name" value="{{ $student->last_name }}" required><br>

        <label>Hall Ticket No:</label>
        <input type="text" name="hall_ticket_no" value="{{ $student->hall_ticket_no }}" required><br>

        <label>Department:</label>
        <input type="text" name="department" value="{{ $student->department }}" required><br>

        <label>College:</label>
        <input type="text" name="college" value="{{ $student->college }}" required><br>

        <label>Graduation:</label>
        <input type="text" name="graduation" value="{{ $student->graduation }}" required><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ $student->phone }}" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $student->email }}" required><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
