<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/gesture.scss">
    <title>Gesture Recognition Studio</title>
</head>
<body>
    <div class="container py-4">

        <!-- Header row -->
        <div class="mb-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between text-center text-md-start gap-2">

                <!-- Back link -->
                <div>
                    <a href="learning-hub.php" class="text-decoration-none text-primary fw-semibold">
                        <i class="bi bi-arrow-left"></i> Back to Learning Hub
                    </a>
                </div>

                <!-- Title + subtitle -->
                <div>
                    <h4 class="fw-bold mb-0">Gesture Recognition Studio</h4>
                    <small class="text-muted">Practice sign language and convert gestures to speech</small>
                </div>

                <!-- Spacer for balancing on desktop -->
                <div class="d-none d-md-block" style="width: 180px;"></div>
            </div>
        </div>

        <div class="row">
            <!-- Left content -->
            <div class="col-lg-8">
                <!-- Camera -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">Camera</h6>

                        <div class="camera-box position-relative">
                            <!-- Video -->
                            <video id="camera" class="d-none w-100 h-100 position-absolute top-0 start-0" autoplay playsinline></video>

                            <!-- Placeholder -->
                            <div id="placeholder" class="d-flex flex-column justify-content-center align-items-center text-center w-100 h-100 position-absolute top-0 start-0">
                                <i class="bi bi-camera-video-off fs-1 mb-2"></i>
                                <p class="mb-1">Camera Access Required</p>
                                <small>
                                    Allow camera access to start recording your sign language practice session.<br>
                                    Your recording is used only during the session and will not be saved.
                                </small>
                            </div>

                            <!-- Recording badge -->
                            <span id="recBadge" class="badge bg-danger position-absolute top-0 end-0 m-2 d-none">
                                <i class="bi bi-dot"></i> Recording
                            </span>
                        </div>

                        <div class="d-grid mt-3">
                            <button id="startBtn" class="btn btn-primary btn-lg">
                                <i class="bi bi-play-circle me-2"></i> Start Recording
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Recognition Results -->
                <div class="card shadow-sm border-0 recognition-card">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2">Recognition Results</h6>
                        <p class="mb-1"><span class="fw-semibold">Good morning</span></p>
                        <div class="d-flex align-items-center">
                            <small class="me-2">Confidence: 85%</small>
                            <div class="progress flex-grow-1" style="height: 8px;">
                                <div class="progress-bar bg-primary" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right sidebar -->
            <div class="col-lg-4 divider-col ps-lg-4 mt-4 mt-lg-0">

                <!-- Progress bar above Ready to Start -->
                <div class="progress mb-2" style="height: 4px;">
                    <div class="progress-bar bg-primary" style="width: 0%;"></div>
                </div>
                <div class="mb-3 text-muted text-center small text-end">Ready to start</div>

                <!-- Practice Guide -->
                <h6 class="fw-bold mb-3">Practice Guide</h6>
                <div class="practice-guide">
                    <div class="step"><span class="fw-bold me-2">1.</span>Enable your camera and check positioning</div>
                    <div class="step"><span class="fw-bold me-2">2.</span>Click record when ready to practice</div>
                    <div class="step"><span class="fw-bold me-2">3.</span>Practice your signs clearly and slowly</div>
                </div>

                <!-- Practice Tips -->
                <h6 class="fw-bold mt-4 mb-3">Practice Tips</h6>
                <div class="practice-tips">
                    <div class="tip">Position yourself centered in the camera frame with good lighting</div>
                    <div class="tip">Keep your hands visible and move slowly for clear recognition</div>
                    <div class="tip">Include facial expressions – they’re essential in ASL</div>
                    <div class="tip">Practice multiple times to improve accuracy</div>
                </div>

                <!-- Session Info -->
                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body small">
                        <p class="mb-1"><strong>Session Time:</strong> 00:00</p>
                        <p class="mb-1"><strong>Quality:</strong> 720p HD</p>
                        <p class="mb-1"><strong>Recognition:</strong> AI Enabled</p>
                        <p class="mb-0"><strong>Storage:</strong> Local Only</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const startBtn = document.getElementById("startBtn");
        const video = document.getElementById("camera");
        const placeholder = document.getElementById("placeholder");
        const recBadge = document.getElementById("recBadge");
        let stream = null;

        startBtn.addEventListener("click", async () => {
            if (!stream) {
                try {
                    stream = await navigator.mediaDevices.getUserMedia({ video: true });
                    video.srcObject = stream;
                    video.classList.remove("d-none");
                    placeholder.classList.add("d-none");
                    recBadge.classList.remove("d-none");
                    startBtn.innerHTML = '<i class="bi bi-stop-circle me-2"></i> Stop Recording';
                    startBtn.classList.replace("btn-primary", "btn-danger");
                } catch (err) {
                    alert("Camera access denied or not available");
                }
            } else {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
                video.classList.add("d-none");
                placeholder.classList.remove("d-none");
                recBadge.classList.add("d-none");
                startBtn.innerHTML = '<i class="bi bi-play-circle me-2"></i> Start Recording';
                startBtn.classList.replace("btn-danger", "btn-primary");
            }
        });
    </script>

    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
