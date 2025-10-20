# Prueba Técnica - Maquetación de Películas con WordPress

Este proyecto es la resolución de una prueba técnica para un puesto de Desarrollo en WordPress. El objetivo era convertir un mockup de diseño en una página funcional, dinámica y responsive, utilizando WordPress como gestor de contenidos.

## Tecnologías Utilizadas

### Entorno de Desarrollo

- **Local WP:** Entorno de desarrollo local optimizado para WordPress, utilizado para la gestión del servidor Apache, PHP y la base de datos MySQL.
- **Visual Studio Code:** Editor de código principal.

### Backend (WordPress)

- **Tema Personalizado:** El proyecto está construido como un tema de WordPress desde cero, sin depender de temas de terceros.
- **Custom Post Type (CPT):** Se creó un CPT llamado "Películas" para gestionar el contenido de forma modular y separada del resto de la web.
- **Advanced Custom Fields (ACF):** Se utilizó el plugin ACF para crear campos personalizados (edad, etiquetas, valoración, ámbitos), permitiendo una gestión de contenido fácil e intuitiva desde el panel de WordPress.
- **PHP y The Loop:** La maquetación se genera dinámicamente utilizando PHP y la consulta `WP_Query` de WordPress para mostrar las películas de la base de datos.

### Frontend

- **HTML5:** Se utilizó HTML semántico para estructurar el contenido de forma clara y accesible.
- **SCSS (Sass):** Los estilos se escribieron en SCSS para una mejor organización, permitiendo el uso de variables y anidamiento. Se compiló a CSS plano usando la extensión `Live Sass Compiler` de VS Code.
- **CSS Personalizado:** Toda la maquetación se realizó con CSS moderno (Flexbox y Grid) sin depender de frameworks como Bootstrap o Tailwind, para lograr una réplica fiel del diseño proporcionado.
- **JavaScript (Básico):** No se requirió JavaScript complejo, ya que las interacciones se lograron principalmente con pseudoclases de CSS (`:hover`).

## Proceso de Desarrollo

El proyecto se abordó siguiendo una metodología progresiva, enfocada en construir una base sólida en WordPress y luego aplicar la capa visual.

1.  **Configuración del Entorno:** Se instaló y configuró un sitio de WordPress a través de Local WP.
2.  **Estructura del Tema:** Se crearon los archivos básicos de un tema de WordPress (`style.css`, `index.php`, `header.php`, `footer.php`, `functions.php`).
3.  **Creación del Contenido Dinámico:**
    - Se registró el Custom Post Type "Películas" en `functions.php`.
    - Se instaló y configuró el plugin ACF para añadir todos los campos personalizados requeridos (texto, rango, casillas de verificación) asociados al CPT de Películas.
4.  **Maquetación y Estilos:**
    - Se implementó la consulta `WP_Query` en `index.php` para obtener y mostrar las películas.
    - Se maquetó la estructura de la página principal (tarjeta destacada y tarjetas secundarias) utilizando HTML semántico.
    - Se escribieron los estilos en SCSS, replicando fielmente el diseño del mockup, incluyendo los estados pasivo y activo de las tarjetas.
5.  **Página de Detalle:** Se creó una plantilla personalizada (`single-pelicula.php`) para mostrar la información completa de cada película al hacer clic en su tarjeta.
6.  **Mejoras y Pulido Final:**
    - Se añadió un footer corporativo con los logos proporcionados.
    - Se unificó la paleta de colores para una mayor coherencia visual. Para la selección de algunos colores, se utilizó una herramienta de asistencia debido a daltonismo, asegurando una buena armonía cromática.

## Cómo Ejecutar el Proyecto

Para ejecutar este proyecto en un entorno local, se recomienda seguir estos pasos:

1.  **Instalar Local WP:** Descargar e instalar desde [localwp.com](https://localwp.com/).
2.  **Instalar WordPress:** Crear un nuevo sitio de WordPress a través de la interfaz de Local.
3.  **Añadir el Tema:** Clonar este repositorio o copiar la carpeta del tema (`prueba-tecnica-theme`) dentro de la carpeta `wp-content/themes/` del sitio creado.
4.  **Instalar Plugins:** Desde el panel de WordPress, instalar y activar el plugin **Advanced Custom Fields**.
5.  **Activar el Tema:** Ir a **Apariencia > Temas** y activar el tema "Prueba Tecnica Theme".
6.  **Añadir Contenido:** Ir a la sección "Películas" y añadir algunas películas con sus respectivos datos para poblar la página.

## Notas sobre Desafíos y Aprendizajes

Uno de los principales desafíos fue asegurar que la maquetación fuera robusta y se mantuviera alineada independientemente de la longitud del contenido (títulos, sinopsis). Esto se solucionó utilizando técnicas de posicionamiento absoluto en CSS para las tarjetas secundarias, garantizando una consistencia visual perfecta.

El proyecto me permitió afianzar mis conocimientos en la creación de temas de WordPress, la gestión de contenido dinámico con CPTs y ACF, y la maquetación a medida con CSS moderno, demostrando la capacidad de llevar un diseño del concepto a un producto funcional y profesional.
