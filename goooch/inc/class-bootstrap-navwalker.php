<?php
/**
 * Simple Bootstrap 5 Navwalker
 */

class Goooch_Bootstrap_Navwalker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = array() ) {
        if ( 0 === $depth ) {
            $output .= '<ul class="dropdown-menu">';
        } else {
            $output .= '<ul class="dropdown-menu dropdown-submenu">';
        }
    }

    public function end_lvl( &$output, $depth = 0, $args = array() ) {
        $output .= '</ul>';
    }

    public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
        $classes      = empty( $item->classes ) ? array() : (array) $item->classes;
        $has_children = in_array( 'menu-item-has-children', $classes, true );

        $li_classes    = array( 'nav-item' );
        $link_classes  = array( 'nav-link' );

        if ( 0 === $depth && $has_children ) {
            $li_classes[]   = 'dropdown';
            $link_classes[] = 'dropdown-toggle';
        } elseif ( $depth > 0 ) {
            $li_classes   = array();
            $link_classes = array( 'dropdown-item' );
        }

        $output .= '<li class="' . esc_attr( implode( ' ', $li_classes ) ) . '">';

        $atts           = array();
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target ) ? $item->target : '';
        $atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
        $atts['href']   = ! empty( $item->url ) ? $item->url : '';

        if ( 0 === $depth && $has_children ) {
            $atts['class']          = implode( ' ', $link_classes );
            $atts['data-bs-toggle'] = 'dropdown';
            $atts['aria-expanded']  = 'false';
            $atts['role']           = 'button';
        } else {
            $atts['class'] = implode( ' ', $link_classes );
        }

        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $title = apply_filters( 'the_title', $item->title, $item->ID );
        $title = esc_html( $title );

        $item_output  = isset( $args->before ) ? $args->before : '';
        $item_output .= '<a' . $attributes . '>';
        $item_output .= ( isset( $args->link_before ) ? $args->link_before : '' ) . $title . ( isset( $args->link_after ) ? $args->link_after : '' );
        $item_output .= '</a>';
        $item_output .= isset( $args->after ) ? $args->after : '';

        $output .= $item_output;
    }

    public function end_el( &$output, $item, $depth = 0, $args = array() ) {
        $output .= '</li>';
    }
}
