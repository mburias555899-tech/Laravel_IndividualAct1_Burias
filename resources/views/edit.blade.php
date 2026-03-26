<!DOCTYPE html>
<html>
<head>
    <title>Edit Candidate</title>
</head>
<body>
    <h1>Edit Candidate</h1>
    <form method="POST" action="/candidates/update/{{ $candidate->id }}">
        @csrf
        <label>Name:</label><br>
        <input type="text" name="firstname" value="{{ $candidate->firstname }}" required><br><br>
        <input type="text" name="middlename" value="{{ $candidate->middlename }}" required><br><br>
        <input type="text" name="lastname" value="{{ $candidate->lastname }}" required><br><br>

        <label>Gender:</label><br>
        <input type="text" name="gender" value="{{ $candidate->gender }}" required><br><br>

        <label>Address:</label><br>
        <input type="text" name="address" value="{{ $candidate->address }}" required><br><br>

        <label>Position:</label><br>
        <input type="text" name="position" value="{{ $candidate->position }}" required><br><br>

        <label>Party:</label><br>
        <input type="text" name="party" value="{{ $candidate->party }}" required><br><br>
        
        <button type="submit">Update</button>
    </form>
    <br>
    <a href="/candidates">Back to Candidate List</a>
</body>
</html>