<!-- Indicateur d'étapes -->
<nav class="steps" aria-label="Progression de la commande">
    <div class="step <?= ($current_step == 1) ? 'active' : '' ?>">
        <div class="step-number" aria-label="Étape 1">1</div>
        <div class="step-label">Votre pizza</div>
    </div>
    <div class="step <?= ($current_step == 2) ? 'active' : '' ?>">
        <div class="step-number" aria-label="Étape 2">2</div>
        <div class="step-label">Vos infos</div>
    </div>
    <div class="step <?= ($current_step == 3) ? 'active' : '' ?>">
        <div class="step-number" aria-label="Étape 3">3</div>
        <div class="step-label">Confirmation</div>
    </div>
</nav>