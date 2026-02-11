<?php

function my_theme_register_post_type_my_post_type() {
    
   
    register_post_type('randonnee', [
        'labels' => [
            'name' => 'Randonnées',          
            'singular_name' => 'Randonnée',   
            'add_new_item' => 'Ajouter une nouvelle randonnée',
            'edit_item' => 'Modifier la randonnée',
        ],
        'public' => true,
        
       
        'has_archive' => true,
        
        
        'rewrite' => ['slug' => 'randonnee'],
        
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail'], // J'ai ajouté 'thumbnail' (image à la une) car c'est essentiel pour des randos
        'show_in_rest' => true, 
        
        'menu_icon' => 'dashicons-location', 
    ]);
}
add_action('init', 'my_theme_register_post_type_my_post_type');


// functions.php

function my_theme_register_difficulte_taxonomy() {
    register_taxonomy(
        'difficulte',
        ['randonnee'],
        [
            'labels' => [
                'name' => 'Difficultés',
                'singular_name' => 'Difficulté',
            ],
            'public' => true,
            'hierarchical' => true,
            'show_admin_column' => true,
            'rewrite' => ['slug' => 'difficulte'],
        ]
    );
}
add_action('init', 'my_theme_register_difficulte_taxonomy');