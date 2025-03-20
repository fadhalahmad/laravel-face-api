<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Face detection on the browser using JavaScript!</title>
  <script>
      const BASE_URL = "{{ asset('') }}";
  </script>
  <script defer src="{{ asset('assets/js/face-api.min.js') }}"></script>
  <script defer src="{{ asset('assets/js/register-face.js') }}"></script>
  <style>
      body {
          padding: 0;
          margin: 0;
          width: 100vw;
          height: 100vh;
          display: flex;
          align-items: center;
          justify-content: center;
          flex-direction: column;
      }

      canvas {
          position: absolute;
      }

      #video-container {
          display: flex;
          flex-direction: column;
          align-items: center;
      }

      button {
          margin-top: 10px;
          padding: 10px 20px;
          font-size: 16px;
          cursor: pointer;
      }
  </style>
</head>
<body>
    <div id="video-container">
        <video id="video" width="600" height="450" autoplay></video>
        <button id="saveButton">Simpan</button>
    </div>
</body>
</html>
