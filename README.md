# ⛪ Sistema de Gestión de Contenido a Medida (Tema Custom WordPress)

Desarrollo de un **Tema de WordPress 100% personalizado** para una institución parroquial. El enfoque principal del proyecto fue crear un entorno de administración blindado y a prueba de errores, priorizando la consistencia visual y la facilidad de uso para usuarios sin conocimientos técnicos.

## 🚀 El Desafío y la Solución
Los maquetadores visuales (Page Builders) suelen dar demasiada libertad, lo que a menudo termina quebrando la identidad visual de una página cuando el cliente final edita el contenido. 

**La Solución:** Se desarrolló un tema desde cero eliminando el editor clásico/de bloques y reemplazándolo por formularios estructurados con **Advanced Custom Fields (ACF)**. El cliente solo ingresa los datos (texto, fechas, imágenes); el código se encarga de aplicar los estilos, fuentes y colores de forma automática.

## 🛠️ Stack Tecnológico
* **Core:** WordPress (Custom Theme Development)
* **Backend:** PHP, Advanced Custom Fields (ACF Pro/Free)
* **Frontend:** HTML5, CSS3
* **UI Framework:** Bootstrap 5
* **Arquitectura:** Diseño "Design-Locked" (Estilos centralizados y bloqueados desde el código).

## ✨ Características Principales

* **Renderizado Condicional:** Lógica implementada en PHP que evalúa si un campo de ACF tiene contenido. Si el cliente deja un campo en blanco (ej. un horario o una imagen), la sección entera se oculta en el frontend para evitar espacios vacíos o estructuras rotas.
* **Backend Simplificado:** Interfaz de carga de datos limpia. El usuario no ve opciones de diseño (márgenes, colores, tipografías), solo los campos de información necesarios.
* **Consistencia Visual (Homogeneidad):** Todos los estilos están programados directamente en la hoja de estilos (`style.css`), garantizando que la web se vea idéntica independientemente de quién cargue la información.

## 📸 Galería del Proyecto

<img width="1352" height="610" alt="image" src="https://github.com/user-attachments/assets/6ab12221-efcb-4a35-b42e-8eef1b7e1f23" />

<img width="1191" height="574" alt="image" src="https://github.com/user-attachments/assets/659154e7-4f8a-4810-92c2-9b218c209eec" />

<img width="857" height="549" alt="image" src="https://github.com/user-attachments/assets/25eee506-1ede-4251-baa5-e37e612417db" />

## 💻 Snippet Destacado: Lógica de Renderizado Seguro

```php
<section id="horarios" class="min-vh-100 py-5 position-relative" style="background-color: var(--color-cremaCalido-100);">
    <div class="container">
        
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="text-uppercase fw-bold display-6 texto-verde-100">
                    <?php 
                    $horarios_title = get_field('horarios_titulo_main');
                    echo $horarios_title ? $horarios_title : 'Horarios'; 
                    ?>
                </h2>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            
            <?php 
            // Definimos qué campos leer para cada una de las 3 tarjetas
            // Estructura: [Titulo, Bloque1, Bloque2, Bloque3]
            $tarjetas_config = [
                1 => ['h1_titulo', 'h1_bloque_1', 'h1_bloque_2', 'h1_bloque_3'],
                2 => ['h2_titulo', 'h2_bloque_1', 'h2_bloque_2', 'h2_bloque_3'],
                3 => ['h3_titulo', 'h3_bloque_1', 'h3_bloque_2', 'h3_bloque_3'],
            ];

            foreach($tarjetas_config as $i => $campos):
                // Obtenemos los valores de ACF
                $titulo_card = get_field($campos[0]);
                $b1          = get_field($campos[1]);
                $b2          = get_field($campos[2]);
                $b3          = get_field($campos[3]);
            ?>
            
            <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                <div class="tarjeta-horario w-100 shadow-sm d-flex flex-column">
                    
                    <h3 class="titulo-tarjeta">
                        <?php echo $titulo_card ? $titulo_card : 'Título'; ?>
                    </h3>
                    
                    <div class="contenido-wysiwyg flex-grow-1 d-flex flex-column justify-content-center">
                        
                        <?php if($b1): ?>
                            <div class="bloque-horario">
                                <?php echo $b1; ?>
                            </div>
                        <?php endif; ?>

                        <?php if($b2): ?>
                            <hr class="separador-horario">
                            <div class="bloque-horario">
                                <?php echo $b2; ?>
                            </div>
                        <?php endif; ?>

                        <?php if($b3): ?>
                            <hr class="separador-horario">
                            <div class="bloque-horario">
                                <?php echo $b3; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>
```
