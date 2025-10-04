const startBtn = document.getElementById("startBtn");
const video = document.getElementById("camera");
const placeholder = document.getElementById("placeholder");
const recBadge = document.getElementById("recBadge");
let stream = null;
let captureInterval = null;

// Elements for showing recognition results
const recognitionCard = document.getElementById("resultText");
const confidenceText = document.getElementById("confidenceText");
const confidenceBar = document.getElementById("confidenceBar");;

startBtn.addEventListener("click", async () => {
    if(!stream){
        try{
            // Start camera
            stream = await navigator.mediaDevices.getUserMedia({ video: true });
            video.srcObject = stream;
            video.classList.remove("d-none");
            placeholder.classList.add("d-none");
            recBadge.classList.remove("d-none");
            startBtn.innerHTML = '<i class="bi bi-stop-circle me-2"></i> Stop Recording';
            startBtn.classList.replace("btn-primary", "btn-danger");

             // Start sending frames every 2 seconds
            captureInterval = setInterval(captureAndSend, 2000);
        }catch(err){
            alert("Failed to start camera: " + err.message);
        }
    }else{
          // Stop recording
        stream.getTracks().forEach(track => track.stop());
        stream = null;
        clearInterval(captureInterval);
        captureInterval = null;

        video.classList.add("d-none");
        placeholder.classList.remove("d-none");
        recBadge.classList.add("d-none");
        startBtn.innerHTML = '<i class="bi bi-play-circle me-2"></i> Start Recording';
        startBtn.classList.replace("btn-danger", "btn-primary");
    }
});

async function captureAndSend() {

    if(!video.srcObject) return;
    if(video.videoWidth === 0 || video.videoHeight === 0) return;

     // Create a canvas from video frame
    const canvas = document.createElement("canvas");
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext("2d");
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    canvas.toBlob(async (blob) => {
        const formData = new FormData();
        formData.append("file", blob, "frame.jpg");

        try{
            const res = await fetch("http://127.0.0.1:8000/api/v1/predict",{
                method: "POST",
                body: formData
            });

            //check req if ok else it throw failed
            if (!res.ok){
                throw new Error("Prediction Failed")
            }

            const data = await res.json();
            console.log("Prediction", data);

            //Update ui prediction
            recognitionCard.textContent = data.letter || "No sign detected";
            confidenceText.textContent = `Confidence: ${(data.confidence * 100).toFixed(1)}%`;
            confidenceBar.style.width = `${data.confidence * 100}%`;

        }catch(err){

            console.log("Error sending frame", err)
        }
    }, "image/jpeg")
    
}
