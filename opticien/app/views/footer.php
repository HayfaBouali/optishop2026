<?php
// app/views/footer.php
// Pied de page global contenant les mentions et le copyright traduit
?>
<footer class="bg-dark text-white py-4 mt-auto border-top border-secondary">
    <div class="container text-center">
        <div class="row align-items-center">
            <div class="col-md-6 text-md-start mb-3 mb-md-0">
                <h5 class="fw-bold text-info"><i class="bi bi-eyeglasses me-2"></i>OptiShop</h5>
                <p class="small text-muted mb-0">Votre santé visuelle, notre priorité absolue.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <span class="small text-muted"><?php echo htmlspecialchars($translations['footer_text']); ?></span>
            </div>
        </div>
    </div>
</footer>
