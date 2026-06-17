<?php

namespace App;

class WpBootstrapNavwalker extends \Walker_Nav_Menu {
    // Start Level
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class='c-dropdown-menu'>\n";
    }

    // Start El
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';
        $li_attributes = '';
        $class_names = 'c-nav_item';
    
        if ($args->walker->has_children) {
            $class_names .= ' c-dropdown relative group';
        }
    
        // Huidige URL bepalen
        $current_url = untrailingslashit(home_url(add_query_arg([], $_SERVER['REQUEST_URI'])));
    
        // Actieve item markeren op basis van URL
        if (untrailingslashit($item->url) === $current_url) {
            $class_names .= ' active';
        }
    
        $li_attributes .= ' class="' . esc_attr($class_names) . '"';
        $output .= $indent . '<li ' . $li_attributes . '>';
    
        // Link attributen
        $attributes  = ! empty( $item->url ) ? ' href="' . esc_attr( $item->url ) . '"' : '';
        $link_classes = 'c-nav_link';
    
        // Active + aria-current
        if (untrailingslashit($item->url) === $current_url) {
            $link_classes .= ' active';
            $attributes .= ' aria-current="page"';
        }
    
        $attributes .= ' class="' . esc_attr($link_classes) . '"';
    
        // Output
        $item_output  = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;
    
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}
