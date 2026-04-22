<?php
require 'config.php';
$page_titre = "À propos — EliteTech";
require 'header.php';
?>

<!-- Debug styles to force About/Contact grid rendering (temporary) -->
<style>
    .about-values { display:grid !important; grid-template-columns:repeat(4,1fr) !important; gap:18px !important; }
    .about-values .value-card { display:flex !important; flex-direction:column; align-items:center; justify-content:center; min-height:120px !important; }
    .contact-grid { display:grid !important; grid-template-columns:repeat(4,1fr) !important; gap:18px !important; }
    .contact-card { display:flex !important; flex-direction:column; align-items:center; justify-content:center; min-height:110px !important; }
    @media(max-width:900px){ .about-values, .contact-grid { grid-template-columns:repeat(2,1fr) !important; } }
    @media(max-width:480px){ .about-values, .contact-grid { grid-template-columns:1fr !important; } }
</style>

<div class="container section">

    <section class="about-hero">
        <h1>À propos d'EliteTech</h1>
        <p class="section-sous">Boutique locale d'électronique — claire, honnête et accessible. Nous choisissons des produits fiables et offrons un service simple pour les habitants de Lomé.</p>
    </section>

    <section class="about-values" style="display:grid;grid-template-columns:repeat(4,1fr);gap:18px;">
        <div class="value-card">
            <i class="fas fa-tag" aria-hidden="true" style="font-size:28px;color:var(--bleu-electrique)"></i>
            <h4>Prix transparents</h4>
            <p>Prix affichés clairement, sans frais cachés.</p>
        </div>
        <div class="value-card">
            <i class="fas fa-box" aria-hidden="true" style="font-size:28px;color:var(--rose-vif)"></i>
            <h4>Stock mis à jour</h4>
            <p>Disponibilités visibles en temps réel pour éviter les surprises.</p>
        </div>
        <div class="value-card">
            <i class="fas fa-headset" aria-hidden="true" style="font-size:28px;color:var(--orange-electrique)"></i>
            <h4>Support local</h4>
            <p>Service client joignable et assistance locale à Lomé.</p>
        </div>
        <div class="value-card">
            <i class="fas fa-check-circle" aria-hidden="true" style="font-size:28px;color:var(--violet-neon)"></i>
            <h4>Produits vérifiés</h4>
            <p>Contrôle qualité avant mise en vente.</p>
        </div>
    </section>

    <section class="about-grid mt-24">
        <div>
            <div class="section-titre">Notre histoire</div>
            <p class="section-sous">De la passion pour la technologie à une boutique locale à Lomé.</p>
            <p class="lead-text mt-16"><strong>Depuis 2020</strong>, EliteTech rassemble une équipe passionnée qui met la technologie au service de la communauté. Nous avons grandi en restant proches de nos clients.</p>
            <p class="lead-text">Aujourd'hui, nous proposons une sélection soignée de produits électroniques adaptée aux besoins quotidiens, avec une attention particulière à la qualité et au service.</p>
        </div>
        <img src="images/hero4.jpg" alt="Notre équipe EliteTech">
    </section>

    <div class="section-titre mt-24">Ce que nous vendons</div>
    <p class="section-sous">Une sélection organisée par catégories.</p>

    <div class="feature-grid">
        <div class="feature-card feature-card-light">
            <div class="card-icon"><i class="fas fa-mobile-alt" style="color:var(--bleu-electrique)"></i></div>
            <h3>Téléphones</h3>
            <p>Smartphones Android et iOS, sélectionnés et testés.</p>
        </div>
        <div class="feature-card feature-card-light">
            <div class="card-icon"><i class="fas fa-shield-alt" style="color:var(--rose-vif)"></i></div>
            <h3>Coques & Protection</h3>
            <p>Coques, verres trempés et housses pour protéger vos appareils.</p>
        </div>
        <div class="feature-card feature-card-light">
            <div class="card-icon"><i class="fas fa-plug" style="color:var(--orange-electrique)"></i></div>
            <h3>Chargeurs & Câbles</h3>
            <p>Chargeurs rapides et câbles pour tous les ports courants.</p>
        </div>
    </div>

    <div class="section-titre mt-24">Contact</div>
    <p class="section-sous">Nous sommes là pour vous aider — choisissez le moyen qui vous convient.</p>

    <div class="contact-grid">
        <div class="contact-card">
            <i class="fas fa-map-marker-alt"></i>
            <h5>Adresse</h5>
            <p>Lomé, Togo</p>
        </div>
        <div class="contact-card">
            <i class="fas fa-phone"></i>
            <h5>Téléphone</h5>
            <p>+228 90 00 00 00</p>
        </div>
        <div class="contact-card">
            <i class="fas fa-envelope"></i>
            <h5>Email</h5>
            <p><a href="mailto:contact@elitetech.tg" class="link-or">contact@elitetech.tg</a></p>
        </div>
        <div class="contact-card">
            <i class="fas fa-clock"></i>
            <h5>Horaires</h5>
            <p>Lun – Sam : 8h à 18h</p>
        </div>
    </div>

</div>

<?php require 'footer.php'; ?>
