# Auditoría de Chinijo 0.4.0 para Primaria

El 31 de diciembre de 2026 probamos la [versión alfa 0.4.0](https://github.com/ateeducacion/moodle-theme_chinijo/tree/998d95d0533f7217c36b74c12ef0f73f5e941868)
en cinco versiones de Moodle. **Pasaron los 36 escenarios funcionales en las
cinco versiones.** De los 12 escenarios de accesibilidad, pasaron todos salvo
tres en Moodle 5.0.12. Los tres fallos se reprodujeron también con Boost.

Las pruebas se hicieron en entornos locales con datos ficticios. Quedan
pendientes las pruebas con lectores de pantalla, dispositivos físicos y la
preproducción de EVAGD. Estos resultados no acreditan la conformidad con
WCAG 2.2 AA.

## Resultados por versión

El entorno de pruebas usó PostgreSQL 19.0, Chromium 156 y PHP 8.3.38, salvo
en Moodle 5.3, donde usó PHP 8.4.29. La tabla separa los escenarios funcionales
de los de accesibilidad. La segunda ejecución de estos últimos con
`make test-a11y` no suma escenarios al total.

| Moodle | Análisis estático | PHPUnit | Behat funcional | Behat con axe-core | Cobertura PHP |
|---|---|---|---|---|---|
| 4.5.17+ | Pasó | 90 pasan, 1 omitida | 36/36 | 12/12 | 96,78 % |
| 5.0.12 | Pasó | 90 pasan, 1 omitida | 36/36 | **9/12** | Sin medir |
| 5.1.10+ | Pasó | 90 pasan, 1 omitida | 36/36 | 12/12 | Sin medir |
| 5.2.6+ | Pasó | 90 pasan, 1 omitida | 36/36 | 12/12 | Sin medir |
| 5.3.2+ | Pasó | 91 pasan | 36/36 | 12/12 | 96,78 % |

- La prueba omitida requiere los modos de color de Boost de Moodle 5.3.
  PHPUnit ejecutó 949 aserciones en cada versión anterior y 951 en la 5.3.
  PCOV registró 721 de 745 líneas ejecutables en las dos versiones LTS.
- En cada LTS pasaron los 751 pasos de Behat, incluidos los 198 de
  [accesibilidad](../tests/behat/accessibility.feature). En 5.0, 5.1 y 5.2
  se usaron entornos temporales independientes. En 5.1 se repitieron los
  siete [escenarios de actividades](../tests/behat/content_types.feature)
  tras ajustar la prueba de Libro para comprobar la etiqueta propia de cada
  versión, el tamaño del enlace y el capítulo de destino.
- PHPMD emitió avisos que no impidieron completar el análisis. Inglés y español
  comparten las mismas 136 claves y marcadores. Las dos demos de Moodle
  Playground pasaron la validación. Se recompilaron los seis módulos AMD con
  Moodle 5.3 y se revisaron las [API y plantillas de las cinco ramas](compatibility.md).

## Dos incidencias abiertas en Moodle 5.0.12

Repetimos los tres escenarios que fallaron y comprobamos los mismos elementos
con Boost. Mantuvimos las comprobaciones en la batería de pruebas.

| Incidencia | Dónde se reproduce | Resultado de axe-core 4.10 |
|---|---|---|
| F-08 | Entrega de una tarea con texto en línea | TinyMCE usa `aria-label` en `div.tox-statusbar__resize-handle` sin un rol que admita ese nombre. Un lector de pantalla podría omitir las instrucciones para cambiar el tamaño del editor. La regla `aria-prohibited-attr` lo clasifica como grave. |
| F-09 | Primer capítulo de Libro, con contraste normal y alto | El encabezado pasa de `h1` a `h3` en `#mod_book-chapter > h3`. La regla de buenas prácticas `heading-order` lo clasifica como moderado. Afecta a dos escenarios. |

El fallo de Libro interrumpió los pasos posteriores del foro. Al ejecutarlos
por separado pasaron tanto la vista del foro como la del debate. La comprobación
aislada del formulario de entrega volvió a detectar F-08. El
[registro técnico](accessibility-audit.md#additional-checks-on-intermediate-versions)
recoge los resultados de la comparación.

## Comprobaciones de la vista del alumnado

Para medir la interfaz usamos dos instalaciones de desarrollo actualizadas
desde Chinijo 0.3.1. Las versiones de Moodle de estas demos difieren de las
del entorno de pruebas automáticas.

| Medición a 1280 × 800 píxeles CSS | Moodle 4.5.15 | Moodle 5.3.0 |
|---|---|---|
| Altura de la cabecera | 200 px | 200 px |
| Altura de «Empezar» | 76 px | 76 px |
| Distancia desde arriba hasta el borde inferior de «Empezar» | 524 px | 552 px |

En las dos demos se veían la [cabecera y el botón completo](screenshots/chinijo-course-es.png)
sin desplazarse, con el índice abierto y cerrado.

- **Reconocer el curso.** [Mis cursos](screenshots/chinijo-my-courses-es.png)
  mostró tres columnas a 1280 px, dos a 768 px y una a 390 y 320 px. Los
  cinco colores coincidieron en tarjeta, cabecera, títulos de sección e iconos
  monocromos. Los nombres largos pasaron a la línea siguiente y la imagen del
  profesorado tuvo prioridad. Si Chinijo se activa solo en un curso o categoría,
  [Moodle puede generar la tarjeta con el tema del sitio](compatibility.md#course-pictures-040).
- **Marcar y desmarcar.** «Hoy toca», «Mi camino», el contador y las
  [filas de actividades](screenshots/chinijo-course-full-es.png) cambiaron
  sin recargar la página. Dos finalizaciones seguidas llevaron el contador
  de 3 a 5 actividades hechas de un total de 12. Al deshacerlas volvió a 3.
  También probamos una actividad
  bloqueada, el [aviso de finalización](screenshots/chinijo-encouragement-es.png)
  y el paso de [«Todo hecho»](screenshots/chinijo-completed-es.png) a una
  actividad pendiente y de vuelta al estado completo.
- **Ampliar el texto.** En Chromium hicimos 64 mediciones en ocho páginas
  de las dos demos, con texto normal y «Enorme» y zoom del 200 % y del 400 %.
  Ninguna página se desplazó en horizontal. El camino se puede desplazar por
  separado. También medimos [la vista móvil](screenshots/chinijo-course-mobile-es.png)
  a 320 y 390 px en Chromium, Firefox y WebKit.
- **Usar el teclado.** Con el teclado simulado se pudo abrir
  [la tarea](screenshots/chinijo-activity-es.png) y volver al curso.
  El foco tenía un contorno oscuro de 3 px y una separación blanca de 2 px
  sobre blanco y sobre los cinco colores.
- **Orientarse en el índice.** En una comprobación posterior en ambas demos,
  el [índice del curso](screenshots/chinijo-course-index.png) subrayaba el
  nombre activo al pasar de «General» a la siguiente sección y al abrir la
  tarea. El subrayado se mantuvo en alto contraste y con colores forzados.
- **Cambiar el contraste.** En [alto contraste](screenshots/chinijo-course-high-contrast-es.png)
  y con los colores forzados de Chromium desapareció el dibujo decorativo.
  Revisamos también el modo oscuro experimental de Boost en 5.3. La
  [tabla de contraste](accessibility.md#theme-colours-and-contrast-wcag-143-1411)
  recoge los valores de la paleta predeterminada.
- **Editar como docente.** Los controles de las 13 actividades siguieron
  visibles en ambas demos. Behat comprobó que se podía ocultar una sección
  con los controles de Moodle.

El [informe técnico en inglés](accessibility-audit.md#findings-addressed-in-this-version)
detalla las correcciones y las pruebas que se repitieron, entre ellas la del
botón de cierre del aviso en una ventana de 320 × 208 px.

## Cómo repetir las pruebas

Desde la raíz del repositorio, con Docker Compose v2 y GNU Make, ejecuta las
órdenes del [Makefile](../Makefile) para cada LTS. Este ejemplo usa Moodle 4.5.
Repite el bloque con `version=5.3`. Guarda los resultados de `build/coverage/`
antes de cambiar de versión si quieres comparar los dos informes.

```sh
version=4.5
make lint MOODLE_VERSION="$version"
make test MOODLE_VERSION="$version"
make test-a11y MOODLE_VERSION="$version"
make coverage MOODLE_VERSION="$version"
```

Los escenarios de [progreso](../tests/behat/course_progress.feature),
[tamaños de pantalla](../tests/behat/responsive.feature),
[entrega con teclado](../tests/behat/keyboard_submission.feature) y
[preferencias](../tests/behat/preferences.feature) describen las acciones
y los resultados esperados. Las mediciones adicionales de navegador se
hicieron aparte. El [protocolo manual](accessibility.md#manual-testing-protocol-to-be-run-in-evagd-pre-production)
incluye NVDA, VoiceOver, TalkBack y tabletas físicas.
