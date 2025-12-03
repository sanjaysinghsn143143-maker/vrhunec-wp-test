<?php
/* Template Name: Resources Carousel Test */
get_header();
?>

<div class="resources-section">
    <div class="container">
        <div class="resources-heading">
            <h2><?php the_field('section_heading'); ?></h2>
        <div class="slider-arrows">
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>

        <div class="swiper mySwiper">
            <div class="swiper-wrapper">

                <?php if (have_rows('resource_repeater')): ?>
                    <?php while (have_rows('resource_repeater')): the_row();

                        $resource = get_sub_field('select_resource');
                        if ($resource):

                            $bg = get_field('resource_bg_color', $resource->ID);
                            $thumb = get_the_post_thumbnail_url($resource->ID);
                            $link_text = get_field('resource_link_text', $resource->ID);
                            $category = get_field('resource_category', $resource->ID);

                        ?>
                        
                        <div class="swiper-slide resource-card" style="background-color: <?php echo $bg; ?>;">

                            <div class="img-wrapper">
                                <img src="<?php echo $thumb; ?>" alt="">
                            </div>

                            <div class="card-content">
                                
                                <span class="card-label">
                                    <?php echo $category; ?>
                                </span>
                                
                                <h3 class="card-title">
                                    <?php echo get_the_title($resource->ID); ?>
                                </h3>
                                
                                <p class="card-desc">
                                    <?php echo wp_trim_words(get_post_field('post_content', $resource->ID), 18); ?>
                                </p>
                                
                                <a class="card-link" href="<?php echo get_permalink($resource->ID); ?>">
                                    <?php echo $link_text ? $link_text : 'Learn more'; ?> →
                                </a>

                            </div>

                        </div>

                <?php endif; endwhile; endif; ?>

            </div>

            <div class="swiper-pagination"></div>
        </div>
    </div>
</div>


<?php get_footer(); ?>
