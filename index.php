<?php get_header(); ?>

<main class="main-container">
    <section class="recommendations">
        <h2>Recomanacions</h2>
        <h3>Films que et recomanem per a tractar el tema</h3>

        <div class="films-layout">
            <?php
            $args = array(
                'post_type' => 'pelicula',
                'posts_per_page' => 3,
            );
            $peliculas_query = new WP_Query($args);
            ?>

            <?php if ($peliculas_query->have_posts()) : ?>
                
                <?php $peliculas_query->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="film-card-link">
                    <article class="film-card film-card--featured">
                        <div class="film-card__background" style="background-image: linear-gradient(to right, rgba(0,0,0,0.9) 30%, rgba(0,0,0,0.1) 100%), url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>');"></div>
                        <div class="film-card__overlay">
                            <span class="film-card__tag">RECOMANACIÓ</span>
                            <span class="film-card__age-rating"><?php the_field('edad'); ?></span>
                            <div class="film-card__main-content">
                                <h3 class="film-card__title"><?php the_title(); ?></h3>
                                <p class="film-card__tags"><?php the_field('etiquetas'); ?></p>
                                <div class="film-card__description">
                                    <?php the_content(); ?>
                                </div>
                                <?php $valoracion = get_field('valoracion'); ?>
                                <?php if ($valoracion) : ?>
                                <div class="film-card__details">
                                    <div class="details-section">
                                        <h4>VALORACIÓ</h4>
                                        <ul>
                                            <li><span>Lúdic</span><div class="rating-bar"><div style="width: <?php echo (!empty($valoracion['ludico']) ? (int)$valoracion['ludico'] : 0); ?>%;"></div></div></li>
                                            <li><span>Cultural</span><div class="rating-bar"><div style="width: <?php echo (!empty($valoracion['cultural']) ? (int)$valoracion['cultural'] : 0); ?>%;"></div></div></li>
                                            <li><span>Educatiu</span><div class="rating-bar"><div style="width: <?php echo (!empty($valoracion['educativo']) ? (int)$valoracion['educativo'] : 0); ?>%;"></div></div></li>
                                            <li><span>Artístic</span><div class="rating-bar"><div style="width: <?php echo (!empty($valoracion['artistico']) ? (int)$valoracion['artistico'] : 0); ?>%;"></div></div></li>
                                        </ul>
                                    </div>
                                    <div class="details-section">
                                        <h4>ÀMBITS</h4>
                                        <?php 
                                        $ambitos_field = get_field_object('ambitos');
                                        if (!empty($ambitos_field['value'])) :
                                            $selected_ambitos = $ambitos_field['value'];
                                            $all_choices = $ambitos_field['choices'];
                                        ?>
                                        <ul>
                                            <?php foreach ($selected_ambitos as $ambito_value) : ?>
                                                <li><?php echo $all_choices[$ambito_value]; ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                </a>

                <div class="secondary-cards-grid">
                    <?php while ($peliculas_query->have_posts()) : $peliculas_query->the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="film-card-link">
                            <article class="film-card film-card--secondary">
                                <div class="film-card__background" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>');"></div>
                                <div class="film-card__overlay">
                                    <span class="film-card__tag">RECOMANACIÓ</span>
                                    <span class="film-card__age-rating"><?php the_field('edad'); ?></span>
                                    <div class="film-card__main-content">
                                        <h3 class="film-card__title"><?php the_title(); ?></h3>
                                        <p class="film-card__tags"><?php the_field('etiquetas'); ?></p>
                                        <div class="film-card__description">
                                            <?php the_content(); ?>
                                        </div>
                                        <div class="film-card__details-container">
                                            <?php $valoracion_sec = get_field('valoracion'); ?>
                                            <?php if ($valoracion_sec) : ?>
                                            <div class="film-card__details">
                                                <div class="details-section">
                                                    <h4>VALORACIÓ</h4>
                                                    <ul>
                                                        <li><span>Lúdic</span><div class="rating-bar"><div style="width: <?php echo (!empty($valoracion_sec['ludico']) ? (int)$valoracion_sec['ludico'] : 0); ?>%;"></div></div></li>
                                                        <li><span>Cultural</span><div class="rating-bar"><div style="width: <?php echo (!empty($valoracion_sec['cultural']) ? (int)$valoracion_sec['cultural'] : 0); ?>%;"></div></div></li>
                                                        <li><span>Educatiu</span><div class="rating-bar"><div style="width: <?php echo (!empty($valoracion_sec['educativo']) ? (int)$valoracion_sec['educativo'] : 0); ?>%;"></div></div></li>
                                                        <li><span>Artístic</span><div class="rating-bar"><div style="width: <?php echo (!empty($valoracion_sec['artistico']) ? (int)$valoracion_sec['artistico'] : 0); ?>%;"></div></div></li>
                                                    </ul>
                                                </div>
                                                <div class="details-section">
                                                    <h4>ÀMBITS</h4>
                                                    <?php 
                                                    $ambitos_field_sec = get_field_object('ambitos');
                                                    if (!empty($ambitos_field_sec['value'])) :
                                                        $selected_ambitos_sec = $ambitos_field_sec['value'];
                                                        $all_choices_sec = $ambitos_field_sec['choices'];
                                                    ?>
                                                    <ul>
                                                        <?php foreach ($selected_ambitos_sec as $ambito_value_sec) : ?>
                                                            <li><?php echo $all_choices_sec[$ambito_value_sec]; ?></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </a>
                    <?php endwhile; ?>
                </div>

                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <p>No hi ha pel·lícules per mostrar.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>