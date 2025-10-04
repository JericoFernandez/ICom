<!-- Testimonials Section -->
<section class="py-5 bg-light min-vh-100 d-flex align-items-center" id="testimonials">
    <div class="container">

        <!-- Section Header -->
        <div class="text-center mb-5">
            <p class="text-muted fst-italic mb-2">What Our Client Say</p>
            <h3 class="fw-bold mb-2">Real stories from students and professionals</h3>
            <h3 class="fw-bold"><span style="color: #3580CF;">transforming</span> communication</h3>
        </div>

        <!-- Testimonials Grid -->
        <div class="row g-4">
            <?php
            $testimonials = [
                [
                'text' => 'Icom changed my life. I can now communicate confidently with my deaf daughter. The platform is intuitive and the materials are top-quality.',
                'initials' => 'SM',
                'name' => 'Sarah Martinez',
                'role' => 'Parent & Student',
                'color' => '#3B82F6'
                ],
                [
                'text' => 'The gesture detection feature made practice feel natural and fun.',
                'initials' => 'EK',
                'name' => 'Emily Kim',
                'role' => 'Professional',
                'color' => '#3B82F6'
                ],
                [
                'text' => 'The content management tools are professional and easy to use.',
                'initials' => 'MA',
                'name' => 'Marcus Aguilar',
                'role' => 'Professional',
                'color' => '#3B82F6'
                ]
            ];

            // Display testimonials twice for 6 total cards
            for ($i = 0; $i < 2; $i++) {
                foreach ($testimonials as $testimonial) {
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <p class="testimonial-text"><?php echo htmlspecialchars($testimonial['text']); ?></p>
                    <div class="testimonial-author">
                        <div class="author-avatar" style="background-color: <?php echo $testimonial['color']; ?>;">
                            <?php echo htmlspecialchars($testimonial['initials']); ?>
                        </div>
                        <div class="author-info">
                            <h6><?php echo htmlspecialchars($testimonial['name']); ?></h6>
                            <p><?php echo htmlspecialchars($testimonial['role']); ?></p>
                            <div class="stars">★★★★★</div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</section>