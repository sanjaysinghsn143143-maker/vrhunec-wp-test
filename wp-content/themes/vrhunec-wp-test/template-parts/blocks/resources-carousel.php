<?php
$heading   = get_field('section_heading');
$resources = get_field('selected_resources');
?>

<section class="resources-carousel">
    <div class="container">

        <div class="resources-header">
            <?php if ($heading): ?>
                <h2 class="resources-title">
                    <?php echo esc_html($heading); ?>
                </h2>
            <?php endif; ?>

            <div class="resources-nav">
                <div class="swiper-button-prev" aria-label="Previous"></div>
                <div class="swiper-button-next" aria-label="Next"></div>
            </div>
        </div>

        <?php if ($resources): ?>
            <div class="swiper resources-swiper">
                <div class="swiper-wrapper">

                    <?php foreach ($resources as $post): setup_postdata($post);

                        $bg_color  = get_field('resource_bg_color', $post->ID);
                        $link_text = get_field('resource_link_text', $post->ID);
                        $img_id    = get_post_thumbnail_id($post->ID);
                        $img_alt   = get_post_meta($img_id, '_wp_attachment_image_alt', true);
                    ?>

                    <div class="swiper-slide">
                        <article class="resource-card"
                            style="background-color:<?php echo esc_attr($bg_color ?: '#f7f5f3'); ?>">

                            <div class="resource-image">
                                <?php if ($img_id): ?>
                                    <?php echo wp_get_attachment_image(
                                        $img_id,
                                        'large',
                                        false,
                                        [
                                            'loading' => 'lazy',
                                            'alt' => esc_attr($img_alt ?: get_the_title())
                                        ]
                                    ); ?>
                                <?php else: ?>
                                    <div class="resource-image-fallback"></div>
                                <?php endif; ?>
                            </div>

                            <div class="resource-content">

                                <?php
                                $tags = get_the_terms( $post->ID, 'post_tag' );

                                if ( $tags && ! is_wp_error( $tags ) ) :
                                    $first_tag = $tags[0];
                                ?>
                                    <span class="resource-badge">
                                        <?php echo esc_html( $first_tag->name ); ?>
                                    </span>
                                <?php endif; ?>

                                <h3 class="resource-heading">
                                    <?php echo esc_html( get_the_title( $post->ID ) ); ?>
                                </h3>

                                <p class="resource-text">
                                    <?php echo wp_trim_words(get_the_content(), 18); ?>
                                </p>

                                <a href="<?php the_permalink(); ?>" class="resource-link">
                                    <?php echo esc_html($link_text ?: 'Learn more'); ?> →
                                </a>

                            </div>
                        </article>
                    </div>

                    <?php endforeach; wp_reset_postdata(); ?>

                </div>
            </div>
        <?php endif; ?>

    </div>
</section>
