<?php
/**
 * Template Part : Carte Randonnée
 * Utilise les champs SCF et la Taxonomie 'difficulte'
 */

// 1. Récupération des champs SCF
$nom         = get_field('nom');
$duree       = get_field('duree');
$distance    = get_field('distance_km');
$image_url   = get_field('image'); // Format URL directe dans SCF

// 2. Récupération de la Taxonomie "Difficulté"
$terms = get_the_terms(get_the_ID(), 'difficulte');

// Valeurs par défaut (si aucune difficulté n'est cochée)
$diff_slug  = 'non-classe';
$diff_name  = '';
$badge_color = '#95a5a6'; // Gris par défaut

if ($terms && !is_wp_error($terms)) {
    // On prend le premier terme coché
    $term = $terms[0];
    $diff_slug = $term->slug; // ex: 'facile', 'moyen', 'difficile'
    $diff_name = $term->name; // ex: 'Facile', 'Moyen', 'Difficile'

    // Attribution de la couleur selon le slug
    switch ($diff_slug) {
        case 'facile':
            $badge_color = '#27ae60'; // Vert Émeraude
            break;
        case 'moyen':
            $badge_color = '#e67e22'; // Orange Carotte
            break;
        case 'difficile':
            $badge_color = '#c0392b'; // Rouge Grenade
            break;
    }
}
?>

<article class="card rando-item <?php echo esc_attr($diff_slug); ?>">
    
    <a href="<?php the_permalink(); ?>" class="card-link">
        
        <div class="card-image">
            <?php if ($image_url) : ?>
                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($nom); ?>">
            <?php endif; ?>
            
            <div class="badges-container">
                <span class="badge diff">
                    <?php echo esc_html($distance); ?> km
                </span>
                
                <?php if ($diff_name) : ?>
                    <span class="badge region" style="background-color: <?php echo $badge_color; ?>;">
                        <?php echo esc_html($diff_name); ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card-content">
            <h2><?php echo esc_html($nom); ?></h2>
            
            <p style="color: #636e72; margin: 0 0 15px 0; font-size: 0.9rem;">
                ⏱️ Durée : <strong><?php echo esc_html($duree); ?></strong>
            </p>

            <span class="btn-see">Voir le parcours &rarr;</span>
        </div>
    </a>
</article>