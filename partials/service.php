<!-- Services Section -->
<section class="py-5 bg-white min-vh-100 d-flex align-items-center" id="service">
    <div class="container">

        <!-- Section Header -->
        <div class="text-center mb-5">
            <p class="text-muted fst-italic mb-2">You've heard it before: "Sign language made accessible."</p>
            <h3 class="fw-bold">Here's what Icom <span style="color: #3580CF;">actually do.</span></h3>
        </div>

        <!-- Tabs -->
        <ul class="nav nav-tabs justify-content-center mb-5 border-0 gap-3">
            <li class="nav-item">
                <button class="nav-link active service-tab" data-bs-toggle="tab" data-bs-target="#gesture">Gesture Detection</button>
            </li>
            <li class="nav-item">
                <button class="nav-link service-tab" data-bs-toggle="tab" data-bs-target="#learning">Curated Learning Hub</button>
            </li>
            <li class="nav-item">
                <button class="nav-link service-tab" data-bs-toggle="tab" data-bs-target="#publishing">Professional Publishing Tool</button>
            </li>
        </ul>

        <!-- Tab Contents -->
        <div class="tab-content">

            <!-- Gesture Detection -->
            <div class="tab-pane fade show active" id="gesture">
                <div class="row align-items-start">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <p class="service-description">
                        Practice sign language with our advanced AI that provides instant feedback on your hand movements and signing accuracy.
                        </p>
                    </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        <?php
                        $gestureFeatures = [
                            ['icon' => 'bi-hand-index-thumb', 'text' => 'Real-time gesture recognition'],
                            ['icon' => 'bi-chat-square-quote', 'text' => 'Instant feedback and corrections'],
                            ['icon' => 'bi-clock-history', 'text' => 'Practice at your own pace'],
                            ['icon' => 'bi-graph-up-arrow', 'text' => 'Progress tracking and analytics']
                        ];
                        foreach ($gestureFeatures as $feature) {
                        ?>
                        <div class="col-md-6">
                            <div class="service-feature-card">
                                <i class="bi <?php echo $feature['icon']; ?>"></i>
                                <span><?php echo htmlspecialchars($feature['text']); ?></span>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Curated Learning Hub -->
        <div class="tab-pane fade" id="learning">
            <div class="row align-items-start">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <p class="service-description">
                        Explore a rich collection of sign language learning materials designed for structured and accessible practice. 
                        All content is created and managed by professionals to ensure quality and reliability.
                    </p>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        <?php
                        $learningFeatures = [
                            ['icon' => 'bi-collection-play', 'text' => 'Videos with accurate subtitles'],
                            ['icon' => 'bi-file-earmark-pdf', 'text' => 'PDF guides available to read'],
                            ['icon' => 'bi-image', 'text' => 'Reference images to support visual learning'],
                            ['icon' => 'bi-shield-lock', 'text' => 'Secure access with content stored safely']
                        ];
                        foreach ($learningFeatures as $feature) {
                        ?>
                        <div class="col-md-6">
                            <div class="service-feature-card">
                                <i class="bi <?php echo $feature['icon']; ?>"></i>
                                <span><?php echo htmlspecialchars($feature['text']); ?></span>
                            </div>
                        </div>
                    <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Publishing Tool -->
        <div class="tab-pane fade" id="publishing">
            <div class="row align-items-start">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <p class="service-description">
                        A platform that enables and helps educators share expertise and manage sign language content for effective learning.
                    </p>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        <?php
                        $publishingFeatures = [
                            ['icon' => 'bi-upload', 'text' => 'Upload and organize materials'],
                            ['icon' => 'bi-chat-square-quote', 'text' => 'Instant feedback and corrections'],
                            ['icon' => 'bi-people', 'text' => 'Track student engagement'],
                            ['icon' => 'bi-graph-up-arrow', 'text' => 'Progress tracking and analytics']
                        ];
                        foreach ($publishingFeatures as $feature) {
                        ?>
                        <div class="col-md-6">
                            <div class="service-feature-card">
                                <i class="bi <?php echo $feature['icon']; ?>"></i>
                                <span><?php echo htmlspecialchars($feature['text']); ?></span>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        </div>
    </div>
</section>