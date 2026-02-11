<?php get_header(); ?>

<?php 
while (have_posts()) : 
    the_post(); 

    // 1. Récupération des champs
    $nom        = get_field('nom');
    $duree      = get_field('duree');
    $distance   = get_field('distance_km');
    $image_url  = get_field('image');
    $is_hard    = get_field('access_difficile');
    $points     = get_field('points_interets'); // Le Répéteur

    // Logique Badge
    $badge_text  = $is_hard ? 'Accès Difficile' : 'Accès Facile';
    $badge_color = $is_hard ? '#d63031' : '#27ae60';
?>

<main class="single-container">
    
    <?php if ($image_url) : ?>
        <div class="hero-image" style="background-image: url('<?php echo esc_url($image_url); ?>');">
            <div class="hero-content">
                <h1><?php echo esc_html($nom); ?></h1>
                <span class="hero-badge" style="background-color: <?php echo $badge_color; ?>;">
                    <?php echo esc_html($badge_text); ?>
                </span>
            </div>
        </div>
    <?php endif; ?>

    <div class="content-box">
        <a href="<?php echo get_post_type_archive_link('randonnee'); ?>" class="back-link">&larr; Retour aux randonnées</a>
        
        <div class="domaine-details-grid">
            
            <div class="detail-left">
                <h3>Informations techniques</h3>
                
                <div style="background: #f1f2f6; padding: 20px; border-radius: 12px; margin-bottom: 25px; display: flex; gap: 40px;">
                    <div>
                        <span style="font-size: 1.5rem;">📏</span><br>
                        <strong><?php echo esc_html($distance); ?> km</strong>
                    </div>
                    <div>
                        <span style="font-size: 1.5rem;">⏱️</span><br>
                        <strong><?php echo esc_html($duree); ?></strong>
                    </div>
        
            </div>

           <div class="detail-right">
                <h3>Points d'intérêts</h3>
                
                <?php if ($points) : ?>
                    <ul class="pistes-list">
                        <?php foreach ($points as $point) : ?>
                            
                            <?php if (!empty($point['nom'])) : ?>
                                <li>
                                    <span class="piste-icon">📍</span>
                                    <div class="piste-info">
                                        <strong><?php echo esc_html($point['nom']); ?></strong>
                                        
                                        <?php if (!empty($point['acces_difficile'])) : ?>
                                            <br><small style="color:red;">(Accès difficile)</small>
                                        <?php endif; ?>
                                    </div>
                                </li>
                            <?php endif; ?>
                            
                        <?php endforeach; ?>
                    </ul>
                <?php else : ?>
                    <p><em>Aucun point d'intérêt signalé.</em></p>
                <?php endif; ?>
            </div>

        </div>
    </div>

</main>

<?php endwhile; ?>

<?php get_footer(); ?>