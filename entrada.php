<?php 
    require 'includes/app.php';
    incluirTemplate('header');
?>
    <main class="contenedor seccion contenido-centrado">
        <h1>Guia para la decoración de tu hogar</h1>

        <picture>
            <source srcset="build/img/destacada2.webp" type="image/webp">
            <source srcset="build/img/destacada2.jpg" type="image/jpeg">
            <img src="build/img/destacada2.jpg" alt="Imagen de la propiedad">
        </picture>

        <p class="informacion-meta">Escrito el: <span>20/10/2025</span> por: <span>Admin</span></p>

        <div class="resumen-propiedad">
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Eaque ex a inventore illo, optio eveniet excepturi dolore magnam praesentium! Fugit, nostrum! Laudantium culpa mollitia adipisci obcaecati voluptates? Veniam, repudiandae magni! Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quos laborum earum molestiae dolores beatae? Provident, saepe. Ipsa nihil omnis eos temporibus consequuntur qui libero magnam consequatur earum a, alias asperiores. Lorem ipsum, dolor sit amet consectetur adipisicing elit. Totam, assumenda quaerat. Vitae, aspernatur consequatur excepturi quidem, laborum quia cupiditate hic doloribus fugiat reprehenderit assumenda eaque perferendis dolorem facilis, tenetur modi! Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, tempore? Maxime nostrum laboriosam saepe quasi magni quo minima vitae incidunt obcaecati nam? Delectus iusto, dolore officia fugiat aspernatur itaque harum.</p>
        </div>
    </main>

<?php  
    incluirTemplate('footer');
?>