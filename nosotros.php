<?php 
    require 'includes/app.php';
    incluirTemplate('header');
?>
    <section class="contenedor seccion">
        <h1>Sobre Nosotros</h1>

        <div class="contenido-nosotros">
            <div class="imagen">
                <picture>
                    <source srcset="build/img/nosotros.webp" type="image/webp">
                    <source srcset="build/img/nosotros.jpg" type="image/jpeg">
                    <img src="build/img/nosotros.jpg" alt="Sobre Nosotros" loading="lazy">
                </picture>
            </div>

            <div class="texto-nosotros">
                <blockquote>
                    25 Años de Experiencia
                </blockquote>

                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aut unde, asperiores a eos neque laboriosam illum dolorem error corporis eaque deserunt provident numquam, aspernatur dolorum totam iusto? Ratione, vero error. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Eum quam nemo illo modi velit quibusdam asperiores sunt eaque repellendus magnam tempora sed esse harum a commodi reprehenderit, quis exercitationem atque.</p>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem labore possimus, atque veniam quaerat hic fugiat quo quisquam quod eveniet voluptate. Omnis nobis quas exercitationem. Natus sunt a cupiditate incidunt?</p>
            </div>
        </div>
    </section>

    <main class="contenedor seccion">
        <h1>Más Sobre Nosotros</h1>

        <div class="iconos-nosotros">
            <div class="icono">
                <img src="build/img/icono1.svg" alt="Icono Seguridad" loading="lazy">
                <h3>Seguridad</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Corrupti velit aspernatur asperiores debitis, eos consequuntur maiores recusandae nemo at vel dicta autem repellendus, non unde earum impedit totam iusto id.</p>
            </div>
            <div class="icono">
                <img src="build/img/icono2.svg" alt="Icono Precio" loading="lazy">
                <h3>Precio</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Corrupti velit aspernatur asperiores debitis, eos consequuntur maiores recusandae nemo at vel dicta autem repellendus, non unde earum impedit totam iusto id.</p>
            </div>
            <div class="icono">
                <img src="build/img/icono3.svg" alt="Icono Tiempo" loading="lazy">
                <h3>A Tiempo</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Corrupti velit aspernatur asperiores debitis, eos consequuntur maiores recusandae nemo at vel dicta autem repellendus, non unde earum impedit totam iusto id.</p>
            </div>
        </div>
    </main>

<?php  
    incluirTemplate('footer');
?>