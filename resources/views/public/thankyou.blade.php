<!DOCTYPE html>
<html>
<head>
    <title>Thank You</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5 text-center">

    @if($business->logo_path)
        <img src="{{ asset('storage/'.$business->logo_path) }}" 
             style="max-height:80px" class="mb-3">
    @endif

    <h3 class="fw-semibold">Thank You!</h3>

    <p class="text-muted mt-2">
        {{ $message ?? 'Your feedback has been submitted.' }}
    </p>

    <a href="/" class="btn btn-primary mt-3">Back to Home</a>

</div>

</body>
</html>
