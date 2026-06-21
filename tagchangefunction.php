<?php

function change_h2_to_h1_in_animal_care_category() {
    global $wp;
    $current_url_path = home_url( add_query_arg( array(), $wp->request ) );
    
    if ( 
        is_category( array('animal-care', 'dog-care', 'educational', 'health-and-wellbeing') ) || 
        is_single() || 
        is_tag() || 
        is_page('laryssa-pugh-2') || 
        is_home() || 
        strpos($current_url_path, 'team/laryssa-pugh-2') !== false || 
        strpos($current_url_path, '/blog') !== false ||
        strpos($current_url_path, 'team_group/team-1') !== false ||
        strpos($current_url_path, 'team_group/team-2') !== false ||
        strpos($current_url_path, 'services_group/cat') !== false ||
        strpos($current_url_path, 'services_group/group') !== false ||
        strpos($current_url_path, 'services_group/our-services') !== false ||
        strpos($current_url_path, '/tag/') !== false
    ) {
        ?>
        <style>
            @media (min-width: 769px) {
                h1.post_title, h1.post_title a, h1.team_title {
                    font-family: 'Comfortaa', cursive !important;
                    font-weight: 700 !important;
                    font-style: normal !important;
                    font-size: 45px !important;
                    line-height: 59px !important;
                }
            }
            @media (max-width: 768px) {
                h1.post_title, h1.post_title a, h1.team_title {
                    font-family: 'Comfortaa', cursive !important;
                    font-weight: 700 !important;
                    font-style: normal !important;
                    font-size: 23px !important;
                    line-height: 30px !important;
                }
            }
        </style>
        <script type="text/javascript">
            document.addEventListener("DOMContentLoaded", function() {
                var firstH2 = document.querySelector('h2.post_title, h2.team_title, h2[itemprop="headline"]');
                if (firstH2) {
                    var h1 = document.createElement('h1');
                    h1.className = firstH2.className;
                    h1.innerHTML = firstH2.innerHTML;
                    if (firstH2.hasAttribute('itemprop')) {
                        h1.setAttribute('itemprop', firstH2.getAttribute('itemprop'));
                    }
                    firstH2.parentNode.replaceChild(h1, firstH2);
                }
            });
        </script>
        <?php
    }
}
add_action('wp_footer', 'change_h2_to_h1_in_animal_care_category');