<?php get_header() ?>

    <main class="main contenedor">

      <div class="grid">
        <section class="noticias">
          <h3 class="titulo-seccion"><?php the_archive_title(); ?></h3>

          <?php if(have_posts()) : while(have_posts()) : the_post();?>  

              <a href="<?php the_permalink(); ?>" class="card">
                <div class="thumb">
                    <?php the_post_thumbnail('medium'); ?>
                </div>
                <div class="info">
                    <h4 class="titulo">
                      <?php the_title(); ?>
                    </h4>
                    <div class="meta">
                      <p class="categoria">
                        <?php 
                          $categorias = get_the_category();
                          $cuenta = 0;
                            if(!empty($categorias)) {
                              foreach($categorias as $categoria){
                                echo esc_html($categoria->name);
                                $cuenta++;
                                
                                if($cuenta < count($categorias)) {
                                  echo ' - ';
                                }
                              }
                        }
                      ?>
                      </p>
                      <span class="fecha">
                        <?php 
                      echo get_the_date();
                  ?>
                      </span>
                    </div>
                    <p class="extracto">
                      <?php 
                    the_excerpt();
                ?>
                    </p>
                </div>
              </a>

            <?php endwhile; else: ?>
              <h3>No hay articulos por mostrar</h3>
            <?php endif; wp_reset_postdata(); ?> 
          
          <div class="paginacion">            
            <?php if(get_previous_posts_link()) : ?>
                <a href="<?php echo get_previous_posts_page_link() ?>" class="boton">Anterior</a>
            <?php else: ?>
                  <button class="boton desactivado">Anterior</button>
            <?php endif; ?>

            <?php if(get_next_posts_link()) : ?>
                <a href="<?php echo get_next_posts_page_link() ?>" class="boton">Siguiente</a>
            <?php else: ?>
                  <button class="boton desactivado">Siguiente</button>
            <?php endif; ?>
          </div>

          <?php dynamic_sidebar('after-posts'); ?>

          <!-- <div class="anuncios">
            <a href="#" class="anuncio">
              <img src="./assets/img/banner.png" alt="anuncio" />
              <p class="leyenda">Publicidad</p>
            </a>
          </div> -->
        </section>
        <?php get_sidebar() ?>
      </div>
    </main>

<?php get_footer() ?>