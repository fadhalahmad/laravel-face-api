// const video = document.getElementById("video");

// Promise.all([
//     faceapi.nets.ssdMobilenetv1.loadFromUri(`${BASE_URL}assets/models`),
//     faceapi.nets.faceRecognitionNet.loadFromUri(`${BASE_URL}assets/models`),
//     faceapi.nets.faceLandmark68Net.loadFromUri(`${BASE_URL}assets/models`),
//   ]).then(startWebcam);

// function startWebcam() {
//   navigator.mediaDevices
//     .getUserMedia({
//       video: true,
//       audio: false,
//     })
//     .then((stream) => {
//       video.srcObject = stream;
//     })
//     .catch((error) => {
//       console.error(error);
//     });
// }

// // startWebcam();

// function getLabeledFaceDescriptions() {
//   const labels = ["Fadhal", "Hana"];
//   return Promise.all(
//     labels.map(async (label) => {
//       const descriptions = [];
//       for (let i = 1; i <= 2; i++) {
//         const img = await faceapi.fetchImage(`${BASE_URL}assets/labels/${label}/${i}.png`);
//         const detections = await faceapi
//           .detectSingleFace(img)
//           .withFaceLandmarks()
//           .withFaceDescriptor();
//         descriptions.push(detections.descriptor);
//       }
//       return new faceapi.LabeledFaceDescriptors(label, descriptions);
//     })
//   );
// }

// video.addEventListener("play", async () => {
//   const labeledFaceDescriptors = await getLabeledFaceDescriptions();
//   const faceMatcher = new faceapi.FaceMatcher(labeledFaceDescriptors);
//     console.log(labeledFaceDescriptors);


//   const canvas = faceapi.createCanvasFromMedia(video);
//   document.body.append(canvas);

//   const displaySize = { width: video.width, height: video.height };
//   faceapi.matchDimensions(canvas, displaySize);

//   setInterval(async () => {
//     const detections = await faceapi
//       .detectAllFaces(video)
//       .withFaceLandmarks()
//       .withFaceDescriptors();

//     const resizedDetections = faceapi.resizeResults(detections, displaySize);

//     // console.log(resizedDetections);

//     canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);

//     const results = resizedDetections.map((d) => {
//       return faceMatcher.findBestMatch(d.descriptor);
//     });
//     results.forEach((result, i) => {
//       const box = resizedDetections[i].detection.box;
//       const drawBox = new faceapi.draw.DrawBox(box, {
//         label: result,
//       });
//       drawBox.draw(canvas);
//     });
//     // console.log(results);

//   }, 100);
// });


const video = document.getElementById("video");

Promise.all([
    faceapi.nets.ssdMobilenetv1.loadFromUri(`${BASE_URL}assets/models`),
    faceapi.nets.faceRecognitionNet.loadFromUri(`${BASE_URL}assets/models`),
    faceapi.nets.faceLandmark68Net.loadFromUri(`${BASE_URL}assets/models`),
]).then(startWebcam);

function startWebcam() {
  navigator.mediaDevices
    .getUserMedia({
      video: true,
      audio: false,
    })
    .then((stream) => {
      video.srcObject = stream;
    })
    .catch((error) => {
      console.error(error);
    });
}

// startWebcam();

function getLabeledFaceDescriptions() {
  const labels = ["Fadhal", "Hana"];
  return Promise.all(
    labels.map(async (label) => {
      const descriptions = [];
      for (let i = 1; i <= 2; i++) {
        const img = await faceapi.fetchImage(`${BASE_URL}assets/labels/${label}/${i}.png`);
        const detections = await faceapi
          .detectSingleFace(img)
          .withFaceLandmarks()
          .withFaceDescriptor();
        descriptions.push(detections.descriptor);
      }
      return new faceapi.LabeledFaceDescriptors(label, descriptions);
    })
  );
}

video.addEventListener("play", async () => {
  const labeledFaceDescriptors = await getLabeledFaceDescriptions();
  const faceMatcher = new faceapi.FaceMatcher(labeledFaceDescriptors);
    console.log(labeledFaceDescriptors);

  const canvas = faceapi.createCanvasFromMedia(video);
  document.body.append(canvas);

  const displaySize = { width: video.width, height: video.height };
  faceapi.matchDimensions(canvas, displaySize);

  setInterval(async () => {
    const detections = await faceapi
      .detectAllFaces(video)
      .withFaceLandmarks()
      .withFaceDescriptors();

    const resizedDetections = faceapi.resizeResults(detections, displaySize);

    // Clear previous canvas
    canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);

    const results = resizedDetections.map((d) => {
      return faceMatcher.findBestMatch(d.descriptor);
    });
    results.forEach((result, i) => {
      const box = resizedDetections[i].detection.box;
      const drawBox = new faceapi.draw.DrawBox(box, {
        label: result,
      });
      drawBox.draw(canvas);
    });

    // Jika wajah terdeteksi, kirim face_descriptor ke backend untuk login
    if (resizedDetections.length > 0) {
      const faceDescriptor = resizedDetections[0].descriptor;
      if (faceDescriptor) {
        sendFaceDescriptorToBackend(faceDescriptor);
      }
    }

  }, 100);
});

// Fungsi untuk mengirimkan face_descriptor ke backend
async function sendFaceDescriptorToBackend(faceDescriptor) {
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const response = await fetch('/face/proses', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ face_descriptor: Array.from(faceDescriptor) }) // Pastikan dalam format array
        });

        const data = await response.json();

        if (!response.ok) {
            console.error("Server error:", data);
            alert(`Error: ${data.error}`);
            return;
        }

        alert(`Login successful! Welcome, ${data.user.name}`);
        window.location.href = "/dashboard"; // Redirect ke dashboard
    } catch (error) {
        console.error("Error sending face descriptor:", error);
    }
}

