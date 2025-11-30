<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <style>
        label { display: block; margin: 10px 0 5px; }
        input, select { width: 200px; padding: 5px; }
        button { margin-top: 10px; padding: 5px 10px; }
    </style>
</head>
<body>
    <h1>Add New Student</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <label>First_Name:</label>
        <input type="text" name="first_name" value="{{ old('first_name') }}" required><br>

        <label>Last_Name:</label>
        <input type="text" name="last_name" value="{{ old('last_name') }}" required><br>

        <label>Hall_Ticket_No:</label>
        <input type="text" name="hall_ticket_no" value="{{ old('hall_ticket_no') }}" required><br>

        <label>Department:</label>
        <select name="department" required>
            <option value="CSE" {{ old('department') == 'CSE' ? 'selected' : '' }}>CSE</option>
            <option value="IT" {{ old('department') == 'IT' ? 'selected' : '' }}>IT</option>
            <option value="ECE" {{ old('department') == 'ECE' ? 'selected' : '' }}>ECE</option>
        </select><br>

        <label>College:</label>
        <input type="text" name="college" value="{{ old('college') }}" required><br>

        <label>Graduation:</label>
        <select name="graduation" required>
            <option value="B.Tech" {{ old('graduation') == 'B.Tech' ? 'selected' : '' }}>B.Tech</option>
            <option value="M.Tech" {{ old('graduation') == 'M.Tech' ? 'selected' : '' }}>M.Tech</option>
        </select><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="{{ old('phone') }}" maxlength="10" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required><br>

        <button type="submit">Submit</button>
    </form>
</body>
</html>