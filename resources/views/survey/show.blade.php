<!-- resources/views/survey/show.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Details</title>
</head>
<body>
    <h1>Survey Details</h1>
    <p><strong>ID:</strong> {{ $survey->id_apps }}</p>
    <p><strong>Rating:</strong> {{ $survey->rating }}</p>
    <p><strong>Comments:</strong> {{ $survey->comment }}</p>
</body>
</html>
