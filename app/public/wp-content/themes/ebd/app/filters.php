<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "… Continued" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return sprintf(' &hellip; <a href="%s">%s</a>', get_permalink(), __('Continued', 'sage'));
});

/**
 * The live homepage title. WordPress would otherwise use the site name.
 */
add_filter('pre_get_document_title', function ($title) {
    if (is_front_page() && empty($_GET['ebd_demo'])) {
        return 'Redefining Luxury | Ethical Brand Directory';
    }

    return $title;
});
