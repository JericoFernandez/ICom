<!-- FAQ Section -->
<section class="py-5 bg-light min-vh-100 d-flex align-items-center" id="faq">
    <div class="container">

        <!-- Section Header -->
        <div class="text-center mb-5">
            <p class="text-muted fst-italic mb-2">Frequently Asked Questions</p>
            <h2 class="fw-bold">Everything you need to know about <span style="color: #3580CF;">icom</span></h2>
        </div>

        <!-- FAQ Accordion -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">
                    <?php
                    $faqs = [
                        [
                        'question' => 'What is icom and how does it work?',
                        'answer' => 'Icom is a comprehensive sign language learning platform that combines AI-powered gesture detection with curated educational content. Students can practice signing with real-time feedback, while instructors can share their expertise through our content management system. The platform uses advanced machine learning to recognize hand movements and provide instant corrections.'
                        ],
                        [
                        'question' => 'How accurate is the AI gesture detection?',
                        'answer' => 'Our AI gesture detection system achieves high accuracy rates through continuous machine learning improvements. The system has been trained on thousands of sign language gestures and is regularly updated to improve recognition. While no system is 100% perfect, our technology provides reliable feedback that helps learners improve their signing skills effectively.'
                        ],
                        [
                        'question' => 'Is Icom suitable for complete beginners?',
                        'answer' => 'Absolutely! Icom is designed for learners at all levels, from complete beginners to advanced signers. We offer structured learning paths starting with basic alphabet and common phrases, progressing to more complex conversations. Our instructors create content specifically tailored for beginners, with clear explanations and step-by-step guidance.'
                        ],
                        [
                        'question' => 'What equipment do I need to get started?',
                        'answer' => 'You only need a device with a camera and internet connection. This can be a laptop, desktop computer with webcam, tablet, or smartphone. For the best experience, we recommend good lighting and a stable internet connection. No special equipment or software installation is required.'
                        ],
                        [
                        'question' => 'How do I become a professional instructor on the platform?',
                        'answer' => 'To become an instructor, click on "Become an Instructor" and complete the application process. We look for individuals with sign language expertise and teaching experience. Once approved, you\'ll gain access to our content management tools where you can upload videos, create lessons, and build your teaching portfolio. Our team provides support throughout the onboarding process.'
                        ],
                        [
                        'question' => 'Can I download materials for offline learning?',
                        'answer' => 'Yes! We offer downloadable PDF guides and reference materials that you can access offline. However, gesture detection features require an active internet connection and camera access. We recommend downloading materials when you have internet access so you can review them anytime, anywhere.'
                        ],
                        [
                        'question' => 'What sign languages are supported?',
                        'answer' => 'Currently, we support American Sign Language (ASL) with plans to expand to other sign languages including British Sign Language (BSL), International Sign, and regional variations. Our platform is designed to accommodate multiple sign language systems, and we\'re continuously working with expert instructors to add more languages.'
                        ],
                        [
                        'question' => 'Is there a free trial available?',
                        'answer' => 'Yes! We offer a free trial that gives you access to basic learning materials and limited gesture detection practice. This allows you to explore the platform and see if it\'s right for you before committing to a subscription. Click "Start Learning for Free" to begin your trial today.'
                        ]
                    ];

                    foreach ($faqs as $index => $faq) {
                        $faqNum = $index + 1;
                        $collapseId = "faq" . $faqNum;
                    ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" 
                                    data-bs-toggle="collapse" data-bs-target="#<?php echo $collapseId; ?>"
                                    aria-expanded="false" aria-controls="<?php echo $collapseId; ?>">
                                    <?php echo htmlspecialchars($faq['question']); ?>
                            </button>
                        </h2>
                        <div id="<?php echo $collapseId; ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <?php echo htmlspecialchars($faq['answer']); ?>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>