<?php
require 'config.php';
$page_titre = "À propos — EliteTech";
require 'header.php';
?>

<div class="container section">

    <div class="section-titre">À propos d'EliteTech</div>
    <p class="section-sous">Une boutique en ligne locale, simple et honnête.</p>

    <div class="about-grid" style="margin-bottom: 52px;">
        <div>
            <p style="font-size:15px; color:#444; line-height:1.8; margin-bottom:16px;">
                EliteTech est une boutique électronique basée à Lomé, au Togo.
                Nous proposons des téléphones, coques, chargeurs, câbles et accessoires
                pour vous simplifier la vie au quotidien.
            </p>
            <p style="font-size:15px; color:#444; line-height:1.8; margin-bottom:20px;">
                Notre site a été conçu pour être clair : vous voyez les produits, leur prix,
                leur stock et leurs détails en quelques clics, sans vous perdre dans une navigation compliquée.
            </p>
            <ul class="about-list">
                <li>Des prix affichés sans surprise</li>
                <li>Le stock mis à jour régulièrement</li>
                <li>Un service client joignable par téléphone</li>
                <li>Des produits vérifiés avant la mise en vente</li>
            </ul>
        </div>
        <div>
            <img src="images/hero3.avif"
                 alt="EliteTech boutique" style="width:100%;height:360px;object-fit:cover;border:1px solid var(--gris2);">
        </div>
    </div>

    <!-- Notre histoire avec images -->
    <div style="margin-top:52px; margin-bottom:52px;">
        <div class="section-titre" style="margin-bottom:8px;">Notre histoire</div>
        <p class="section-sous">De la passion pour la technologie à une boutique locale.</p>
        
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:32px; align-items:center; margin-top:28px;">
            <div>
                <p style="font-size:15px; color:#444; line-height:1.8; margin-bottom:16px;">
                    <strong>Depuis 2020</strong>, EliteTech c'est l'histoire d'une passion pour la technologie transformée en engagement local. 
                    Notre fondateur, captivé par l'innovation, a décidé de mettre son expertise au service de la communauté de Lomé.
                </p>
                <p style="font-size:15px; color:#444; line-height:1.8; margin-bottom:16px;">
                    Nous avons commencé en petit, avec quelques produits essentiels. Aujourd'hui, nous proposons une sélection soigneusement 
                    choisie de produits électroniques de qualité, en veillant à ce que chacun trouve exactement ce dont il a besoin.
                </p>
                <p style="font-size:15px; color:#444; line-height:1.8;">
                    <strong>Notre mission :</strong> rendre la technologie accessible, transparente et fiable pour tous les habitants de Lomé.
                </p>
            </div>
            <img src="images/hero4.jpg" alt="Notre équipe EliteTech" 
                 style="width:100%; height:300px; object-fit:cover; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        </div>
    </div>

    <div class="section-titre" style="margin-bottom:8px;">Ce que nous vendons</div>
    <p class="section-sous">Une sélection organisée par catégories.</p>

    <div class="feature-grid">
        <div class="feature-card feature-card-light">
            <div class="card-icon"></div>
            <h3>Téléphones</h3>
            <p>Smartphones Android et iOS, neufs, testés et prêts à l'emploi.</p>
        </div>
        <div class="feature-card feature-card-light">
            <div class="card-icon"></div>
            <h3>Coques & Protection</h3>
            <p>Coques, verres trempés et housses pour les modèles les plus courants.</p>
        </div>
        <div class="feature-card feature-card-light">
            <div class="card-icon"></div>
            <h3>Chargeurs & Câbles</h3>
            <p>Chargeurs rapides, câbles USB-C, Lightning et accessoires d'alimentation.</p>
        </div>
    </div>

    <div style="margin-top:48px; background:var(--blanc); border:1px solid var(--gris2); padding:28px;">
        <div class="section-titre" style="font-size:20px; margin-bottom:14px;">Nous contacter</div>
        <ul class="footer-contact" style="gap:12px;">
            <li> Lomé, Togo</li>
            <li> +228 90 00 00 00</li>
            <li> contact@elitetech.tg</li>
            <li> Lundi au Samedi, 8h à 18h</li>
        </ul>
    </div>

</div>

<?php require 'footer.php'; ?>
