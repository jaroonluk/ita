<!-- resources/views/survey/create.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey</title>
</head>
<body>
    <h1>Survey22</h1>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('survey.store') }}" method="POST">
        @csrf
        <div>
            <label for="user_name">Name:</label>
            <input type="text" id="user_name" name="user_name" value="{{ old('user_name') }}">
            @error('user_name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="rating">Rating (1-5):</label>
            <input type="number" id="rating" name="rating" min="1" max="5" value="{{ old('rating') }}">
            @error('rating')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="comments">Comments:</label>
            <textarea id="comments" name="comments">{{ old('comments') }}</textarea>
            @error('comments')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
