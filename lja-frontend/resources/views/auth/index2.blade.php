<!-- <!DOCTYPE html> -->
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Face detection on the browser using javascript !</title>
    <script>
        const BASE_URL = "{{ asset('') }}";
    </script>
  <script defer src="{{ asset('assets/js/face-api.min.js') }}"></script>
  <script defer src="{{ asset('assets/js/script.js') }}"></script>
  {{-- <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}"> --}}
  <style>
        body {
        padding: 0;
        margin: 0;
        width: 100vw;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    canvas {
        position: absolute;
    }
  </style>
</head>
<body>
  <video id="video" width="600" height="450" autoplay>
</body>
</html>


{{-- async function register() {
    const descriptor = await captureFaceDescriptor();
    if (!descriptor) return;

    const data = {
        name: prompt("Enter your name"),
        email: prompt("Enter your email"),
        face_descriptor: Object.values(descriptor)
    };

    fetch('http://localhost:8000/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => alert(data.message))
    .catch(err => console.error(err));
}

async function login() {
    const descriptor = await captureFaceDescriptor();
    if (!descriptor) return;

    fetch('http://localhost:8000/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ face_descriptor: Object.values(descriptor) })
    })
    .then(res => res.json())
    .then(data => alert(data.message))
    .catch(err => console.error(err));
} --}}
