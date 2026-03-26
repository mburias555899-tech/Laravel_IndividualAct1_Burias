<!DOCTYPE html>
<html>
<head>
    <title>Candidates</title>
</head>
<body>
<h1>Add Candidate</h1>
<form method="POST" action="/candidates/store">
@csrf
    <label>First Name:</label><br>
    <input type="text" name="firstname" required><br><br>

    <label>Middle Name:</label><br>
    <input type="text" name="middlename" required><br><br>

    <label>Last Name:</label><br>
    <input type="text" name="lastname" required><br><br>

    <label>Gender:</label><br>
    <input type="text" name="gender" required><br><br>

    <label>Address:</label><br>
    <input type="text" name="address" required><br><br>

    <label>Position:</label><br>
    <input type="text" name="position" required><br><br>

    <label>Party:</label><br>
    <input type="text" name="party" required><br><br>

    <button type="submit">Save</button>
</form>

<hr>
<h1>Candidate List</h1>
<table border="1" cellpadding="10">
<tr>

    <th>Candidate Name</th>
    <th>Gender</th>
    <th>Address</th>
    <th>Position</th>
    <th>Party</th>
</tr>
@foreach($candidates as $candidate)
<tr>
    <td>{{ $candidate->firstname }} {{ $candidate->middlename }} {{ $candidate->lastname }}</td>
    <td>{{ $candidate->gender }}</td>
    <td>{{ $candidate->address }}</td>
    <td>{{ $candidate->position }}</td>
    <td>{{ $candidate->party }}</td>
    <td>
    <a href="/candidates/edit/{{ $candidate->id }}">Edit</a>
</td>
</tr>
@endforeach
</table>
</body>
</html>