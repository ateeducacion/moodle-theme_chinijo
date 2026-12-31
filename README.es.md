# Chinijo · Tema accesible de Moodle para Primaria

[English](README.md) · [Probar la demo](#probarlo) · [Guía docente](docs/teacher-guide.es.md) · [Instalación](#instalación) · [Auditoría de la versión 0.4.0](docs/auditoria-0.4.0.es.md)

<a href="https://moodle-playground.com/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fateeducacion%2Fmoodle-theme_chinijo%2Fmain%2Fblueprints%2Fchinijo-full-demo.blueprint.json"><img src="https://raw.githubusercontent.com/ateeducacion/action-moodle-playground-pr-preview/refs/heads/main/assets/playground-preview-button.svg" alt="Probar Chinijo en Moodle Playground" width="224"></a>

En «Mis cursos», Leo reconoce Educación Artística por el velero sobre fondo
morado. Al entrar, encuentra el mismo dibujo. **Hoy toca** le propone
«Dibuja tu familia» y el botón azul **Empezar** le lleva a la tarea.

[![Educación Artística. Leo lleva una actividad de seis. En «Mi camino», un lápiz señala la tarea actual.](docs/screenshots/chinijo-course-es.png)](docs/screenshots/chinijo-course-es.png)

**Chinijo** (`theme_chinijo`) es un tema hijo de Boost para Moodle 4.5 a 5.3.
El Área de Tecnología Educativa del Gobierno de Canarias lo desarrolla para
EVAGD, pensando en quienes empiezan a leer y en el alumnado con necesidades
específicas de apoyo educativo (NEAE).

**Versión 0.4.0 alfa.** Consulta las [pruebas y limitaciones conocidas](#accesibilidad)
antes de instalarla. Las capturas son de Moodle 5.3 con cursos y alumnado
ficticios. Pulsa en una imagen para ampliarla.

## Del curso a la entrega

| Mis cursos | Dibuja tu familia |
|---|---|
| [![Cinco tarjetas ilustradas con el nombre completo del curso y una barra de progreso. Inglés figura como «Todo hecho».](docs/screenshots/chinijo-my-courses-es.png)](docs/screenshots/chinijo-my-courses-es.png) | [![La tarea muestra los pasos Leer, Hacer y Entregar, las instrucciones y el botón «Añadir entrega».](docs/screenshots/chinijo-activity-es.png)](docs/screenshots/chinijo-activity-es.png) |
| Si el profesorado sube una imagen, aparece en la tarjeta. En los demás cursos, el identificador elige uno de cinco dibujos. | El botón morado vuelve al curso. «Escuchar» lee el contenido en voz alta si el dispositivo tiene una voz local disponible. |

Con el seguimiento de finalización activo, **Mi camino** cuenta las
actividades hechas y señala cuál se puede abrir ahora. Cuando Moodle confirma
que se ha marcado o desmarcado una actividad, cambian a la vez el contador,
las paradas, la propuesta de «Hoy toca» y la fila de la actividad.

| Al terminar una actividad | Al completar el camino |
|---|---|
| [![«¡Muy bien, Leo!» confirma que ha hecho tres de cuatro actividades y ofrece «Seguir».](docs/screenshots/chinijo-encouragement-es.png)](docs/screenshots/chinijo-encouragement-es.png) | [![En Inglés, «Todo hecho» y cuatro marcas de verificación indican que no quedan actividades pendientes.](docs/screenshots/chinijo-completed-es.png)](docs/screenshots/chinijo-completed-es.png) |

El aviso deja el foco donde estaba y se puede cerrar. Solo suena si la
persona ha activado los sonidos. Las fechas, restricciones y notas del
profesorado siguen visibles. Al editar el curso se usan los controles de Boost.

En los cuestionarios y consultas se puede pulsar en toda la respuesta.
En los foros, «Más opciones» reúne la búsqueda y la suscripción. Los libros
tienen botones grandes para cambiar de capítulo.

[Curso completo](docs/screenshots/chinijo-course-full-es.png) ·
[Curso en el móvil a 390 px](docs/screenshots/chinijo-course-mobile-es.png) ·
[Índice y actividades en inglés](docs/screenshots/chinijo-course-index.png) ·
[Pregunta de cuestionario en inglés](docs/screenshots/chinijo-quiz.png)

## Cómo lo veo

| Ajustes personales | El mismo curso en alto contraste |
|---|---|
| [![«Cómo lo veo» ofrece cuatro combinaciones y permite elegir contraste, tamaño, letra y espaciado.](docs/screenshots/chinijo-display-settings-es.png)](docs/screenshots/chinijo-display-settings-es.png) | [![Educación Artística con letra escolar grande, bordes negros y paradas numeradas sobre fondo blanco.](docs/screenshots/chinijo-course-high-contrast-es.png)](docs/screenshots/chinijo-course-high-contrast-es.png) |

Cada persona elige el contraste, el tamaño del texto, la tipografía, el
espaciado entre letras, palabras y líneas, las animaciones y el sonido.
Puede elegir la letra escolar Andika o Atkinson Hyperlegible. El tema respeta
la preferencia del dispositivo de reducir el movimiento.

Se accede desde **Aa** en la barra superior o desde **Preferencias**, también
sin JavaScript. Cada persona solo puede cambiar sus propios ajustes. Moodle
los guarda en su cuenta y, para invitados, durante la sesión. Chinijo no
registra diagnósticos ni envía el texto a servicios de voz externos.

## Probarlo

1. Abre la [demo completa de Moodle Playground](https://moodle-playground.com/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fateeducacion%2Fmoodle-theme_chinijo%2Fmain%2Fblueprints%2Fchinijo-full-demo.blueprint.json).
   Entrarás como `admin`. En **Mis cursos** encontrarás **Year 1 classroom (Chinijo demo)**.
2. Cierra sesión y entra como `student1` con la contraseña `Chinijo-demo-1234`.
   Usa estas credenciales solo en la demo.
3. Abre el curso de ejemplo. Pulsa **Empezar** para ir a la primera actividad
   pendiente o marca una actividad como hecha y observa cómo cambia el camino.

La [demo básica](https://moodle-playground.com/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fateeducacion%2Fmoodle-theme_chinijo%2Fmain%2Fblueprint.json)
permite explorar el tema sin las actividades de la demo completa. Las dos usan
la rama `main`. Consulta las [cuentas y el contenido de cada demo](docs/playground.md).

## Compatibilidad

| Versión de Moodle | Carpeta del tema desde la raíz de Moodle |
|---|---|
| 4.5 LTS y 5.0 | `theme/chinijo` |
| 5.1, 5.2 y 5.3 LTS | `public/theme/chinijo` |

Consulta las [versiones de PHP y bases de datos probadas](docs/compatibility.md).

## Instalación

Descarga el ZIP del tema y su suma SHA-256 desde
[Chinijo 0.4.0](https://github.com/ateeducacion/moodle-theme_chinijo/releases/tag/v0.4.0)
o genera ambos archivos con `make package`. Puedes subir el ZIP con el
instalador de plugins de Moodle o seguir el
[procedimiento de instalación y actualización](docs/deployment-evagd.md).
Si usas la línea de comandos, guarda ambos archivos fuera de la raíz web.
Desde la raíz de Moodle, indica la carpeta que los contiene.

```sh
package=/ruta/a/build
zip=theme_chinijo-0.4.0-2026123100.zip
(cd "$package" && shasum -a 256 -c "$zip.sha256") &&
    unzip "$package/$zip" -d public/theme/   # usa theme/ en Moodle 4.5 y 5.0
```

Cuando termine la extracción, ejecuta la actualización. La versión alfa
requiere `--allow-unstable`. Omite esa opción en las versiones estables.

```sh
php admin/cli/upgrade.php --non-interactive --allow-unstable
php admin/cli/purge_caches.php
```

Elige Chinijo en *Administración del sitio › Apariencia › Temas*. Para que
«Mis cursos» use los dibujos del tema, actívalo **en todo el sitio**. Si
solo lo activas en un curso o en una categoría, Moodle puede
[generar las tarjetas con el tema general](docs/compatibility.md#course-pictures-040).

## Configuración

- En *Administración del sitio › Apariencia › Temas › Chinijo* puedes ajustar
  los bloques, el color de marca y el SCSS. Si cambias el azul predeterminado,
  comprueba que el contraste con blanco alcance 4,5 a 1.
- Activa el seguimiento de finalización en el curso y define qué actividades
  cuentan para que aparezca «Mi camino».
- En *Más › Pictogramas*, el profesorado con permiso de edición puede añadir
  imágenes PNG, JPEG o WebP a secciones y actividades. Se conservan el nombre,
  el texto alternativo, la autoría y la licencia en la copia de seguridad.
  La [guía docente](docs/teacher-guide.es.md) explica cómo preparar un curso.

## Accesibilidad

En las [pruebas locales del 31 de diciembre de 2026](docs/auditoria-0.4.0.es.md)
pasaron los 36 escenarios funcionales en las cinco versiones. Pasaron los
12 escenarios de accesibilidad en Moodle 4.5, 5.1, 5.2 y 5.3. En **Moodle
5.0.12** pasaron 9 de 12. Los tres fallos corresponden al editor TinyMCE en
Tarea y al orden de los encabezados de Libro. Se reprodujeron también con Boost.

La referencia de diseño es WCAG 2.2 AA, EN 301 549 v3.2.1, RD 1112/2018 y
WAI-ARIA 1.2. Siguen pendientes las pruebas con lectores de pantalla,
dispositivos físicos y la preproducción de EVAGD. La automatización por sí
sola no acredita la conformidad.

[Informe técnico](docs/accessibility-audit.md) ·
[Protocolo de revisión](docs/accessibility.md) ·
[Borrador de declaración de accesibilidad](docs/accessibility-statement-draft.es.md)

## Desarrollo

Necesitas Docker con Compose v2, GNU Make y un intérprete POSIX.

```sh
make up                      # Moodle 5.3 con PostgreSQL 19
make seed                    # datos ficticios de demostración
make lint && make test && make test-a11y && make coverage
make help                    # todas las órdenes
```

Para elegir otra versión, añade a cada orden la variable `MOODLE_VERSION`,
por ejemplo `make test MOODLE_VERSION=4.5`.
Antes de cambiar código, lee [AGENTS.md](AGENTS.md) y [CONTRIBUTING.md](CONTRIBUTING.md).

## Licencia

© 2026–2027 Área de Tecnología Educativa (ATE), Consejería de Educación, Gobierno de
Canarias. Licencia [GNU GPL versión 3 o posterior](LICENSE). Basado en el tema
Boost de Moodle. Las tipografías Andika (SIL International) y Atkinson Hyperlegible
(Braille Institute of America) usan la [licencia SIL OFL 1.1](docs/third-party-licenses.md).
Los pictogramas los aporta el profesorado y conservan sus licencias.

Consulta [cómo comunicar una vulnerabilidad en privado](SECURITY.md).
