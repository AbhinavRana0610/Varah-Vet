<?php
// Visible FAQ accordion + matching FAQPage JSON-LD, both built from one list so they never drift apart.
// Usage on a page: set $faqs = [['Question?', 'Answer.'], ...]; then include 'faq.php';
// Uses the page's existing .vpro-faq-* styles and accordion script.

if (!empty($faqs)) {
    $faq_entities = [];
?>
    <!-- Frequently Asked Questions -->
    <section class="vpro-faq-section">
        <div class="vpro-container">
            <div class="vpro-section-title">
                <h2>Frequently Asked Questions</h2>
            </div>

            <div class="vpro-faq-container">
<?php foreach ($faqs as $i => [$question, $answer]) {
        $faq_entities[] = [
            '@type'          => 'Question',
            'name'           => $question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
        ];
?>
                <div class="vpro-faq-item<?php echo $i === 0 ? ' active' : ''; ?>">
                    <div class="vpro-faq-question">
                        <span><?php echo htmlspecialchars($question, ENT_QUOTES, 'UTF-8'); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="vpro-faq-answer">
                        <p><?php echo htmlspecialchars($answer, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
<?php } ?>
            </div>
        </div>
    </section>
    <script type="application/ld+json"><?php echo json_encode([
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $faq_entities,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT); ?></script>
<?php
}
