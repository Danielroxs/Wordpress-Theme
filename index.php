<?php get_header() ?>

    <main class="main contenedor">
      <section class="noticias-principales">
      <?php 
        $noticia_principal = new WP_Query(array(
          'tag' => 'noticia-principal',
          'post_per_page' => 1
        ));

        if($noticia_principal->have_posts()) : while($noticia_principal->have_posts()) : $noticia_principal->the_post();
      ?>  

        <a href="single.html" class="principal">
          <div class="thumb">
             <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title_attribute(); ?>">
          </div>
          <div class="info">
            <h4 class="titulo">
              <?php the_title(); ?>
            </h4>
            <div class="meta">
              <p class="categoria">
                <?php 
                    $categorias = get_the_category();
                    echo $categorias[0]->name;
                ?>
              </p>
              <span class="fecha">
                <?php 
                    the_date();
                ?>
              </span>
            </div>
            <div class="extracto">
              <?php 
                  the_excerpt();
              ?>
            </div>
          </div>
        </a>

        <?php endwhile; else: ?>
          <h3>No hay articulos por mostrar</h3>

        <?php endif; wp_reset_postdata(); ?>  

        <div class="noticias-destacadas">
          <a href="single.html" class="card">
            <div class="thumb">
              <img src="./assets/img/1.png" alt="" />
            </div>
            <div class="info">
              <h4 class="titulo">
                Lorem ipsum dolor sit amet consectetur adipisicing elit.
                Consequuntur, praesentium?
              </h4>
              <div class="meta">
                <p class="categoria">Actualidad</p>
                <span class="fecha">1 de Enero 2026</span>
              </div>
            </div>
          </a>
          <a href="single.html" class="card">
            <div class="thumb">
              <img src="./assets/img/2.png" alt="" />
            </div>
            <div class="info">
              <h4 class="titulo">
                Lorem ipsum dolor sit amet consectetur adipisicing elit.
                Consequuntur, praesentium?
              </h4>
              <div class="meta">
                <p class="categoria">Actualidad</p>
                <span class="fecha">1 de Enero 2026</span>
              </div>
            </div>
          </a>
          <a href="single.html" class="card">
            <div class="thumb">
              <img src="./assets/img/3.png" alt="" />
            </div>
            <div class="info">
              <h4 class="titulo">
                Lorem ipsum dolor sit amet consectetur adipisicing elit.
                Consequuntur, praesentium?
              </h4>
              <div class="meta">
                <p class="categoria">Actualidad</p>
                <span class="fecha">1 de Enero 2026</span>
              </div>
            </div>
          </a>
          <a href="single.html" class="card">
            <div class="thumb">
              <img src="./assets/img/4.png" alt="" />
            </div>
            <div class="info">
              <h4 class="titulo">
                Lorem ipsum dolor sit amet consectetur adipisicing elit.
                Consequuntur, praesentium?
              </h4>
              <div class="meta">
                <p class="categoria">Actualidad</p>
                <span class="fecha">1 de Enero 2026</span>
              </div>
            </div>
          </a>
        </div>
      </section>

      <div class="grid">
        <section class="noticias">
          <h3 class="titulo-seccion">Ultimas noticias</h3>
          <a href="single.html" class="card">
            <div class="thumb">
              <img src="./assets/img/5.png" alt="desktop" />
            </div>
            <div class="info">
              <h4 class="titulo">
                Space X lanca satelite comercial desde Falcon Heavy
              </h4>
              <div class="meta">
                <p class="categoria">Actualidad</p>
                <span class="fecha">1 de Enero 2026</span>
              </div>
              <p class="extracto">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Reprehenderit, illum?
              </p>
            </div>
          </a>
          <a href="single.html" class="card">
            <div class="thumb">
              <img src="./assets/img/6.png" alt="desktop" />
            </div>
            <div class="info">
              <h4 class="titulo">
                Space X lanca satelite comercial desde Falcon Heavy
              </h4>
              <div class="meta">
                <p class="categoria">Actualidad</p>
                <span class="fecha">1 de Enero 2026</span>
              </div>
              <p class="extracto">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Reprehenderit, illum?
              </p>
            </div>
          </a>
          <a href="single.html" class="card">
            <div class="thumb">
              <img src="./assets/img/7.png" alt="desktop" />
            </div>
            <div class="info">
              <h4 class="titulo">
                Space X lanca satelite comercial desde Falcon Heavy
              </h4>
              <div class="meta">
                <p class="categoria">Actualidad</p>
                <span class="fecha">1 de Enero 2026</span>
              </div>
              <p class="extracto">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Reprehenderit, illum?
              </p>
            </div>
          </a>
          <a href="single.html" class="card">
            <div class="thumb">
              <img src="./assets/img/8.png" alt="desktop" />
            </div>
            <div class="info">
              <h4 class="titulo">
                Space X lanca satelite comercial desde Falcon Heavy
              </h4>
              <div class="meta">
                <p class="categoria">Actualidad</p>
                <span class="fecha">1 de Enero 2026</span>
              </div>
              <p class="extracto">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                Reprehenderit, illum?
              </p>
            </div>
          </a>
          <div class="paginacion">
            <a href="#" class="boton desactivado">Anterior</a>
            <a href="#" class="boton">Siguiente</a>
          </div>
          <div class="anuncios">
            <a href="#" class="anuncio">
              <img src="./assets/img/banner.png" alt="anuncio" />
              <p class="leyenda">Publicidad</p>
            </a>
          </div>
        </section>
        <?php get_sidebar() ?>
      </div>
    </main>

<?php get_footer() ?>