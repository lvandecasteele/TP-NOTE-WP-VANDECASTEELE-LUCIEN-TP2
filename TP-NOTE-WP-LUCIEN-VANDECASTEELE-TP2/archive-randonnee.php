<?php 
/**
 * Template Name: Archive Randonnées
 */
get_header(); 
?>

<main class="main-container">
    <div class="intro">
        <h1>Nos Randonnées</h1>
        <p>Explorez les sentiers et découvrez la nature.</p>
    </div>

    <?php 
    // Configuration de la requête
    $args = [
        'post_type'      => 'randonnee', 
        'posts_per_page' => 3,          
        'post_status'    => 'publish'
    
    ];

    $query = new WP_Query($args);

    if ($query->have_posts()) : ?>
        
        <div class="grid-domaines">
            <?php 
            while ($query->have_posts()) : $query->the_post(); 
                // Appel du template part spécifique aux randos
                get_template_part('template-parts/content', 'randonnee');
            endwhile; 
            ?>
        </div>
        
        <div class="pagination">
            <?php the_posts_pagination(); ?>
        </div>
        
        <?php wp_reset_postdata(); ?>

    <?php else : ?>
        <p>Aucune randonnée trouvée pour le moment.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>