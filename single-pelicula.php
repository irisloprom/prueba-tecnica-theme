<?php get_header(); ?>

<div class="single-pelicula-container">
    <a href="<?php echo home_url(); ?>" class="back-link">&larr; Tornar a les recomanacions</a>

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        
        <article class="single-pelicula">
            
            <header class="single-pelicula__header">
                <h1 class="single-pelicula__title"><?php the_title(); ?></h1>
                <span class="film-card__tag">RECOMANACIÓ</span>
            </header>

            <div class="single-pelicula__layout">
                <div class="single-pelicula__col-left">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="single-pelicula__image-container">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>
                    <p class="film-card__tags"><?php the_field('etiquetas'); ?></p>
                </div>

                <div class="single-pelicula__col-right">
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>

                    <?php $valoracion = get_field('valoracion'); ?>
                    <?php if ($valoracion) : ?>
                    <div class="film-card__details film-card__details--single">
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
    <?php endwhile; endif; ?>
</div>

<?php get_footer(); ?>