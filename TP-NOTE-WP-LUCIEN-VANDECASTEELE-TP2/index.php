<?php get_header(); ?>

<main class="main-container">
    <div class="intro">
        <h1>Nos Randonnées</h1>
        <p>Découvrez nos meilleurs sentiers classés par difficulté.</p>

        <div class="filter-container">
            <select id="rando-selector" class="custom-select">
                <option value="all">🥾 Toutes les randos</option>
                <option value="facile">🟢 Accès Facile</option>
                <option value="difficile">🔴 Accès Difficile</option>
            </select>
        </div>
    </div>

    <?php
    // Configuration de la requête
    $args = [
        'post_type'      => 'randonnee', 
        'posts_per_page' => 3,          
        'post_status'    => 'publish',
        'tax_query'=>[
                    'taxonomy'=>'difficulte',
                    'field'=>'slug',
                    'terms'=>'moyen',
        ]
    ];

    $query = new WP_Query($args);

    if ($query->have_posts()) : ?>
        
        <div class="grid-domaines">
            <?php 
            while ($query->have_posts()) : $query->the_post(); 
                
                // Récupération des champs SCF
                $nom        = get_field('nom');
                $distance   = get_field('distance_km');
                $duree      = get_field('duree');
                $image_url  = get_field('image'); // Format URL
                $is_hard    = get_field('access_difficile'); // Toggle (True/False)

                // Logique pour le filtre JS et le badge
                // Si is_hard est vrai, on ajoute la classe 'difficile', sinon 'facile'
                $filter_class = $is_hard ? 'difficile' : 'facile';
                $badge_text   = $is_hard ? 'Difficile' : 'Facile';
                $badge_color  = $is_hard ? '#d63031' : '#27ae60'; // Rouge ou Vert
            ?>

                <article class="card rando-item <?php echo esc_attr($filter_class); ?>">
                    <a href="<?php the_permalink(); ?>" class="card-link">
                        <div class="card-image">
                            <?php if ($image_url) : ?>
                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($nom); ?>">
                            <?php endif; ?>
                            
                            <div class="badges-container">
                                <span class="badge" style="background-color: <?php echo $badge_color; ?>;">
                                    <?php echo esc_html($badge_text); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="card-content">
                            <h2><?php echo esc_html($nom); ?></h2>
                            
                            <div style="font-size: 0.9rem; color: #636e72; margin-bottom: 10px;">
                                📏 <?php echo esc_html($distance); ?> km &nbsp;|&nbsp; 
                                ⏱️ <?php echo esc_html($duree); ?>
                            </div>

                            <span class="btn-see">Voir le parcours &rarr;</span>
                        </div>
                    </a>
                </article>

            <?php endwhile; ?>
        </div>
        
        <?php wp_reset_postdata(); ?>

    <?php else : ?>
        <p>Aucune randonnée trouvée.</p>
    <?php endif; ?>
</main>



<?php get_footer(); ?>