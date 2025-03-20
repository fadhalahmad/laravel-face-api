const video = document.getElementById("video");
const saveButton = document.getElementById("saveButton");

Promise.all([
    faceapi.nets.ssdMobilenetv1.loadFromUri(`${BASE_URL}assets/models`),
    faceapi.nets.faceRecognitionNet.loadFromUri(`${BASE_URL}assets/models`),
    faceapi.nets.faceLandmark68Net.loadFromUri(`${BASE_URL}assets/models`),
]).then(startWebcam);

function startWebcam() {
    navigator.mediaDevices
        .getUserMedia({ video: true, audio: false })
        .then((stream) => {
            video.srcObject = stream;
        })
        .catch((error) => {
            console.error(error);
        });
}

async function getLabeledFaceDescriptions() {
    const labels = ["Fadhal", "Hana"];
    return Promise.all(
        labels.map(async (label) => {
            const descriptions = [];
            for (let i = 1; i <= 2; i++) {
                const img = await faceapi.fetchImage(`${BASE_URL}assets/labels/${label}/${i}.png`);
                const detections = await faceapi.detectSingleFace(img).withFaceLandmarks().withFaceDescriptor();
                descriptions.push(detections.descriptor);
            }
            return new faceapi.LabeledFaceDescriptors(label, descriptions);
        })
    );
}

video.addEventListener("play", async () => {
    const labeledFaceDescriptors = await getLabeledFaceDescriptions();
    const faceMatcher = new faceapi.FaceMatcher(labeledFaceDescriptors);

    const canvas = faceapi.createCanvasFromMedia(video);
    document.body.append(canvas);

    const displaySize = { width: video.width, height: video.height };
    faceapi.matchDimensions(canvas, displaySize);

    setInterval(async () => {
        const detections = await faceapi.detectAllFaces(video).withFaceLandmarks().withFaceDescriptors();
        const resizedDetections = faceapi.resizeResults(detections, displaySize);
        canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);

        resizedDetections.forEach((d, i) => {
            const box = d.detection.box;
            const bestMatch = faceMatcher.findBestMatch(d.descriptor);
            const drawBox = new faceapi.draw.DrawBox(box, { label: bestMatch.toString() });
            drawBox.draw(canvas);
        });
    }, 100);
});

saveButton.addEventListener("click", async (event) => {
    event.preventDefault();

    const detections = await faceapi.detectAllFaces(video).withFaceLandmarks().withFaceDescriptors();
    if (detections.length > 0) {
        sendFaceDescriptorToBackend(detections[0].descriptor);
    } else {
        alert("No face detected, please try again!");
    }
});

// Ambil path dari URL, misalnya "/user-face/10"
const pathArray = window.location.pathname.split("/");
// Ambil ID dari URL (diasumsikan berada di index terakhir)
const user_id = pathArray[pathArray.length - 1];

// console.log("id :", user_id); // Debugging

async function sendFaceDescriptorToBackend(faceDescriptor) {
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const response = await fetch('/user-descriptor', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                face_descriptor: Array.from(faceDescriptor),
                id: user_id
            })
        });

    } catch (error) {
        console.error("Error sending face descriptor:", error);
    }
}
