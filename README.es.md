# Herramientas de clase para Moodle (Classtools)

[![Licencia: GPLv3](https://img.shields.io/badge/licencia-GPLv3+-blue.svg)](LICENSE)
![Moodle](https://img.shields.io/badge/Moodle-4.3%2B-orange)
![Estado](https://img.shields.io/badge/estado-estable-brightgreen)

Herramientas para la pizarra de clase, **con los alumnos del curso ya cargados y sus fotos**. Se abren desde
cualquier curso, se proyectan en la pantalla del aula y juega toda la clase: un **¿A quién le toca?** justo a lo largo
de las semanas, grupos al azar que pueden pasar a ser grupos del curso, un marcador, herramientas de azar y juegos
para toda la clase.

https://github.com/user-attachments/assets/e6534d17-944f-4d81-a77c-73291a06ca21

Plugin local (`local_tekoclasstools`). Funciona con cualquier tema y no necesita servicios externos: sin CDN,
sin seguimiento y sin paso de compilación.

[Read in English](README.md)

## De Infantil a la universidad

Cada curso elige uno de los cuatro modos de la pantalla. El modo cambia el aspecto y cómo empiezan las herramientas
(botones y colores más grandes para los pequeños, la pizarra completa y pantallas sobrias para los mayores), nunca
qué herramientas hay.

Las capturas están en inglés. Los alumnos que aparecen no existen: los nombres son inventados y las fotos, generadas.

### Infantil

*Reception · Bears*: botones grandes, colores vivos y nada que leer.

| Temporizador con aspecto de disco, legible desde el fondo del aula | Partitura: *Twinkle, Twinkle, Little Star* en el carillón |
|---|---|
| ![Temporizador en modo Infantil](docs/screenshots/e1-timer.webp) | ![Partitura con una canción y el carillón](docs/screenshots/e2-score.webp) |
| **Tangram con líneas guía; las piezas encajan solas** | **Aprender la hora, moviendo las agujas con el dedo** |
| ![Tangram](docs/screenshots/e3-tangram.webp) | ![Aprender la hora](docs/screenshots/e4-clock.webp) |

### Primaria

*Year 5 · Science*: la lista de clase del curso, con fotos.

| **¿A quién le toca?**, justo a lo largo de las semanas | Grupos al azar con un papel para cada uno |
|---|---|
| ![¿A quién le toca? con la foto del alumno](docs/screenshots/p1-picker.webp) | ![Grupos con papeles](docs/screenshots/p2-groups.webp) |
| **Concurso en vivo: la clase entra con un código QR, y las preguntas pueden llevar imagen** | **Muro de fracciones** |
| ![Concurso en vivo con imagen](docs/screenshots/p3-quiz.webp) | ![Muro de fracciones](docs/screenshots/p4-fractions.webp) |

### Secundaria

*Year 9 · Maths*: la pizarra completa y las respuestas de la propia clase.

| Pizarra completa: fórmulas, un triángulo mágico, regla y transportador | Lluvia de ideas: las respuestas forman una nube de palabras en directo | Calculadora científica con su historial |
|---|---|---|
| ![Pizarra completa con instrumentos](docs/screenshots/s1-board.webp) | ![Nube de palabras de una lluvia de ideas](docs/screenshots/s2-ideas.webp) | ![Calculadora científica](docs/screenshots/s3-calc.webp) |

### Superior

*Physics · Year 12* (Bachillerato y universidad): sobrio y sin confeti.

| Fórmulas escritas en una línea y dibujadas como en un libro | Votación desde los móviles, con los resultados en barras | Cuenta atrás para los exámenes, con los días lectivos que faltan |
|---|---|---|
| ![Fórmulas en la pizarra](docs/screenshots/a1-formulas.webp) | ![Votación en vivo](docs/screenshots/a2-vote.webp) | ![Cuenta atrás](docs/screenshots/a3-countdown.webp) |

## Lo que trae

| Herramienta | Qué hace |
|---|---|
| Temporizador y cronómetro | Grandes, legibles desde el fondo del aula, con sonido y cinco aspectos; en la barra, un cohete, un caracol, un tren, una abeja y más viajan hacia el final, o uno distinto cada vez. **Bloques de trabajo y descanso** (un pomodoro para la clase), aviso cuando queda un minuto, los diez últimos segundos para contarlos en voz alta, y un temporizador pequeño en una esquina mientras otra herramienta está delante. |
| ¿A quién le toca? | Sale un alumno con su foto. No se repite nadie hasta que han salido todos, y el **sorteo es justo**: es más fácil que salga quien menos ha salido en las últimas semanas (con cualquier profesor del curso), y nadie se queda siempre para el final. **Participación** enseña las cuentas; **Rasca y gana**, si se quiere. El mismo sorteo saca a alguien **a la pizarra o al carillón** desde esas herramientas. |
| ¿Quién falta hoy? | Se tocan los alumnos ausentes y quedan fuera de los sorteos y los grupos ese día. |
| Grupos | Grupos al azar con caras, un papel para cada uno y cambios arrastrando. Si el profesor lo pide, **se guardan como grupos del curso**. |
| Marcador y meta de la clase | De 2 a 8 equipos, botones grandes y corona para el que va primero; o una meta de toda la clase, como un bote que se llena de canicas o en aspectos que enseñan algo por el camino (el camino del bichito, una planta que crece, un cohete por el sistema solar, una canción nota a nota, un mosaico que destapa una imagen), con la cuenta como la aprende cada etapa. Se guarda en Moodle, así que sigue desde cualquier ordenador. |
| Azar | Ruleta configurable (alumnos, listas propias, números), dados (de 4 a 20 caras, operaciones, direcciones, colores, letras o caras propias; **muchas tiradas de golpe** con una gráfica de cuántas veces ha salido cada resultado y cuántas debería), monedas con motivos y cartas. |
| Juegos | Rueda de letras (con pistas; toda la clase o dos equipos), Simón (turnos con la lista de clase; colores, flechas, números con una regla, notas o las sílabas de una palabra, también al revés), **Eco de palmadas** (la pizarra palmea un ritmo y la clase lo repite, en un tambor que comprueba el eco), Ahorcado (con globos; en Infantil, la primera letra de un nombre con su foto), Palabra (adivinar la palabra oculta, con colores que dicen qué letras están y dónde), Parejas (conjuntos por nivel educativo, los glosarios del curso o las preguntas de emparejamiento del banco de preguntas; también tríos, un vistazo al empezar o la clase contra los intentos) y Código secreto (un candado de escape room con pistas). Cuatro más sobre un formato común con Tesapé: **Ordenar**, **Clasificar** (también el intruso y Venn), **Caza de errores** y **¿Quién soy?**, con ejemplos para cada etapa y los ejercicios propios del profesor, escritos a mano, con una instrucción para cualquier IA o, desde Moodle 4.5, con la **IA del sitio** (igual para preguntas del concurso, ruedas de letras, palabras y parejas). |
| Material | Regletas, tangram, recta numérica (con intervalos desde Secundaria), muro de fracciones, geoplano, bloques multibase (base 10 u otras, de 2 a 16), una **balanza** (para comparar pesos, y ecuaciones desde Secundaria), un **plano de coordenadas** (puntos, figuras, vectores y hundir la flota por equipos), una **línea del tiempo** que se acerca de los días a la edad de la Tierra (hechos y periodos, ejemplos para cada etapa y líneas propias, escritas o pedidas a una IA), **cuerpos geométricos** (prismas, pirámides, cuerpos redondos y poliedros regulares que se giran con el dedo, se despliegan despacio en sus desarrollos, todos en los pequeños, y cuentan sus caras, aristas y vértices uno a uno), una **calculadora** (básica en Primaria, científica desde Secundaria, con paso a paso y estimar antes) y una **partitura**: clave de sol o de fa, notas que se escriben con un toque y suenan con sonidos creados en el navegador (piano, carillón, flauta…), **Toca conmigo** en un carillón, un juego de notas, canciones tradicionales de muchos países canciones traídas como texto o ABC (con una instrucción para una IA) y la partitura **en papel**, como imagen lista para imprimir en una ficha. |
| Pizarra | La **pizarra sencilla**: rotuladores, subrayador, formas, texto, borrador, deshacer, fondos (cuadrícula, pauta de escritura, pentagramas; blanco, verde o negro) y varios dedos a la vez. La **pizarra completa** añade páginas con miniaturas guardadas en el curso, una imagen o un PDF de fondo, seleccionar y mover lo dibujado, zoom, puntero láser, **formas mágicas** (un trazo tembloroso se convierte en una línea recta), **fórmulas** escritas en una línea y dibujadas como en un libro, y la **regla, la escuadra, el cartabón, el transportador y el compás**, el telón y el foco. Descarga en PNG, o **compartida con una clase** (se guarda en el curso y los alumnos reciben una notificación). |
| En vivo | La clase entra desde tabletas o móviles con un **código QR o un código** (sin cuenta, también gente de fuera de Moodle) o con su cuenta de Moodle, con nombre o de forma anónima. **Votación**, **pulsadores** por equipos, el móvil del profesor como **mando** (también con una dirección fija que no pide entrar, que se puede cambiar o apagar y que se apaga sola tras las horas sin uso que elija el sitio; desde él la pizarra puede pasar a otra clase del profesor, y la cortina, los relevos y abrir o cerrar lo que hay en **En vivo** están a un toque), una **lluvia de ideas** (respuestas cortas que forman una nube de palabras en directo, u ordenadas en plantillas como DAFO o urgente/importante) y un **concurso** (una respuesta correcta o verdadero/falso, puntuación tranquila o rápida, equipos a partir de los grupos, una clasificación que no tiene por qué señalar a los últimos, imágenes, y preguntas escritas, pegadas o sacadas del banco de preguntas del curso, y conjuntos de **música** que se hacen solos: qué canción es, dictado rítmico y dictado melódico), y un **billete de salida** al acabar la clase (cómo lo llevan, con cuatro caras, y de una a tres preguntas cortas; las respuestas en montones por cara, para preparar la clase siguiente). Sin dispositivos: a mano alzada o con **tarjetas impresas** (una tarjeta que se gira para que la respuesta quede arriba, cuatro tarjetas sueltas, un semáforo, sí y no), contadas a mano, por grupos de color o leídas con la cámara del ordenador de la pizarra o del móvil del profesor; la marca de las tarjetas es un diseño abierto propio ([docs/cards-markers.md](docs/cards-markers.md)) y las imágenes nunca salen del dispositivo. Los alumnos matriculados en el curso reciben un aviso con **Entrar**. |
| Reloj | La hora actual, **aprender la hora** (agujas que se mueven con el dedo, cifras y palabras, cinco niveles y dos juegos de clase) y una **cuenta atrás** para un acontecimiento con los días lectivos que faltan. |
| Semáforo | Solo el nivel del micrófono (no se graba ni se envía nada). Una luz que respira con el ruido, una racha de calma, una reserva de paciencia que solo gasta el ruido sostenido y **Ajustar a esta clase**. Sin micrófono, o si no se quiere escuchar, el docente enciende las luces a mano, en la pantalla o desde el mando. |
| Además | Símbolos de trabajo (**Así trabajamos**) y un código QR con estilos, el logo del sitio en el centro y descarga en PNG o SVG. |
| Mis logros | Cada herramienta tiene un cromo para el profesor, que se consigue usándola de verdad con una clase y sube de nivel con los días de uso; el álbum está en **¿Con qué clase?**. Cada profesor ve solo el suyo, sin clasificaciones, y el administrador lo puede apagar. En la misma página, la **sala de profes**: los compañeros que quieren aparecer, cada uno con su bichito y sus cromos de las últimas semanas (o de la temporada en curso), y cuántos más juegan con sus clases; cada profesor decide si aparece, nunca con recuentos ni horas. |
| Compartido con el centro | Un profesor comparte con todos los profesores del sitio una lista de clase pegada a mano, una rueda de letras o un candado (**Compartir con el centro**, en su editor). Los demás lo encuentran en la misma lista que lo suyo, marcado **Del centro** con su autor, y lo usan tal cual o lo copian para cambiarlo. Su autor puede dejar de compartirlo, y un gestor puede quitar cualquiera. |
| Uso de las pizarras | Para el administrador, en *Informes*: cada herramienta, juego y material, cuántas veces lo eligieron alumnos y profesores y cuánto tiempo, en un curso o en todos, hoy, en los últimos 7 o 30 días o desde el principio. Lo que más gusta a las clases y lo que dejan de lado. |
| Guía docente | Un botón en la barra de arriba abre la guía de lo que hay en pantalla: su utilidad, lo que trabaja, su fundamento (con las fuentes), la forma de llevarlo a clase y lo que da en cada etapa, en el lateral o ampliada en el centro de la pantalla para leerla cómodamente. Solo la ven los profesores. Algunas herramientas tienen además **ayudas guiadas**: la pizarra enseña cómo se hace en una pizarra de práctica con una clase inventada, con voz y subtítulos, y luego lo hace el profesor (**Ahora tú**) y se lleva su cromo, **Aprendido**. |
| Modos de la pantalla | Infantil, Primaria, Secundaria o Superior: uno cada vez, por curso. Cambian el aspecto y los valores de partida (notas y colores más grandes para los pequeños, la pizarra completa para los mayores…) y ponen primero lo que va con la etapa; lo demás queda a un toque, en **Otros niveles**. **Nombres en mayúsculas**, en el mismo menú, pone en mayúsculas los nombres de los alumnos (encendido de serie en Infantil). |
| Dos a la vez | **Dos herramientas a la vez**, una en cada mitad de la pantalla (el temporizador junto al concurso, el cronómetro junto a un material); y el **duelo** en seis materiales: el mismo material dos veces, uno para cada alumno con el mismo reto, a la vez (en una pantalla multitáctil), por turnos o para comparar. |

Las listas salen del curso: una por grupo, una por cohorte matriculada con sincronización de cohortes, y el curso
entero. Un grupo y una cohorte con los mismos alumnos aparecen una sola vez. Se respeta el modo de grupos separados.

## Requisitos

- Moodle 4.3 o posterior, probado en 4.3, 5.2, 5.3 y 6.0dev. Desde la 4.4 los enlaces van en la barra del curso y
  en el menú principal (ganchos de navegación). En la 4.3 el enlace aparece en el menú **Más** del curso y no hay
  enlace en el menú principal: el administrador puede añadirlo como elemento de menú personalizado
  (`/local/tekoclasstools/index.php`). Moodle 4.1 y 4.2 no admiten los nombres de tabla del plugin, que pasan
  de 28 caracteres.
- PHP, el que pida la versión de Moodle.
- El servicio AJAX de Moodle, tal como viene: la pizarra habla con Moodle con sus propios servicios web
  (`db/services.php`). Los dispositivos que entran en una sesión en vivo solo con el código, y el móvil del mando fijo,
  usan `lib/ajax/service-nologin.php`, sin sesión de Moodle; no hace falta nada más para ellos.
- Cualquier tema. Un navegador moderno.

## Instalación

### Desde un ZIP

1. Descargar el ZIP de la última versión en la página de Releases.
2. En Moodle: *Administración del sitio → Extensiones → Instalar plugins → Seleccionar un archivo* y elegir el ZIP.
3. Confirmar la instalación. Moodle crea cuatro tablas (sorteos, herramientas guardadas, sesiones en vivo y sus
   respuestas).

### Desde Git

```bash
cd /ruta/a/moodle/public/local/
git clone https://github.com/aguatacuperche/moodle-local_tekoclasstools.git tekoclasstools
```

Después, *Administración del sitio → Notificaciones* para terminar la instalación.

### Un sitio que tiene el plugin con su nombre anterior

Hasta la versión 1.6.1 el componente era `local_oksigeniaclasstools`. Este plugin es el mismo, y se trae todo lo de
aquel él solo al instalarse:

1. Actualiza el plugin viejo a su versión 1.6.1, la última (la 1.5.0 como mínimo).
2. Instala este, sin quitar antes el viejo. La instalación copia las tablas con sus identificadores, los ajustes, los
   permisos de cada rol, las preferencias de cada profesor, las imágenes, las tareas programadas, el recorrido de
   profesores y lo que la pizarra dejó en los cursos (las carpetas de las pizarras compartidas con una clase y los
   agrupamientos guardados desde la pizarra).
3. Desinstala el plugin viejo (*Administración del sitio → Extensiones → Vista general de extensiones*): lo que
   conserva es una copia.
4. La dirección pasa de `/local/oksigeniaclasstools/` a `/local/tekoclasstools/`. Los enlaces del menú del sitio los
   cambia la instalación; para los escritos a mano en los cursos, o los que los profesores guardan en su navegador,
   una redirección permanente en el servidor web de la carpeta vieja a la nueva los mantiene.

Las copias de seguridad de cursos hechas con el plugin viejo no traen sus datos a este.

## Lo que decide cada uno

**Administrador del sitio**: *Administración del sitio → Extensiones → Plugins locales → Herramientas de clase
(Classtools)*.

| Ajuste | Por defecto | Notas |
|---|---|---|
| Nombre en la pizarra | Nombre y primer apellido | O solo el nombre, o el nombre completo. |
| Días que cuentan para el sorteo justo | 90 | También el periodo que enseña **Participación**. |
| Modo de la pantalla por defecto | Primaria | Infantil, Primaria, Secundaria o Superior (Bachillerato y universidad). Uno cada vez; cada profesor lo cambia en su curso. |
| Niveles del centro | Todos | Infantil, Primaria, Secundaria, Bachillerato y estudios superiores: los conjuntos de ejemplo que ofrecen los juegos. |
| Herramientas, Juegos y Materiales | Todo | Qué herramientas, juegos y materiales aparecen en la pantalla. Los nuevos se añaden a la selección al actualizar el plugin. |
| Aviso a los alumnos | Activado | Mientras hay una sesión en vivo abierta, sus alumnos ven **Entrar** en las páginas del curso. |
| Abrir la pantalla a los alumnos | Desactivado | Los alumnos solo tienen las herramientas sin datos de la clase (juegos, material, pizarra, temporizador, reloj, QR): nunca nombres, fotos, sorteos ni grupos, y no se guarda nada suyo. |
| Compartir con el centro | Activado | Los profesores pueden compartir sus listas pegadas a mano, ruedas de letras y candados con todos los profesores del sitio. Los gestores pueden quitar cualquiera (capacidad `local/tekoclasstools:manageshared`). |
| Vídeo o guía de ayuda | La guía | La dirección que abre el último paso del recorrido de profesores. Vacío: la guía de Classtools, en el idioma de cada profesor. |
| Enlace en el menú principal | Activado | Dentro de cada curso el enlace está siempre en la barra del curso. |
| Sala de profes | Activada | En **¿Con qué clase?**, los profesores que quieran aparecer, con sus cromos. Cada uno decide (de partida, no). Necesita los cromos encendidos. |
| Semanas que cuenta la sala | 12 | El tiempo de sus niveles, salvo que haya una temporada en curso. |
| Temporadas de la sala | Ninguna | Una por línea, «2026-09-08 \| Primer trimestre»: la sala cuenta desde el comienzo de la temporada en curso. |

**Roles**: la capacidad `local/tekoclasstools:use` (por defecto profesor, profesor sin permiso de edición y
gestor) abre las herramientas con los alumnos de un curso. Guardar equipos como grupos del curso necesita además
`moodle/course:managegroups`.

**Sugerencias**: en la pizarra (en la cabecera de la Guía docente) y en **¿Con qué clase?**, un profesor envía una idea o
algo que no funciona, marcado sobre una captura de la pantalla, o rodea una pieza que no entiende y le sale su ayuda al
momento; si no le aclara, pregunta, y la respuesta puede quedarse pegada en esa pieza para todos. Les llegan a los
administradores del sitio (o a las personas de Marandu, si el sitio lo tiene) y a quien tenga
`local/tekoclasstools:proposals` (por defecto, los gestores), que las leen, responden y cierran en *Administración
del sitio → Informes → Herramientas de clase: Sugerencias*, con un resumen de las ideas cada día. Proponer necesita
`local/tekoclasstools:propose` (por defecto, toda cuenta; en la pizarra solo la ven los profesores).

**Profesores**: dentro de cada herramienta, sus propias listas, ruedas de letras, candados, concursos, canciones y páginas de
la pizarra, y las opciones de cada juego. Las listas pegadas a mano y **¿Quién falta hoy?** se quedan en su navegador;
el marcador, las ruedas de letras, los candados, los concursos, las canciones y las páginas de la pizarra se guardan además en
Moodle para ese profesor en ese curso, así que siguen desde cualquier ordenador. Las imágenes y los PDF puestos en la
pizarra se quedan en el navegador donde se añadieron.

## Recorrido de usuario

Al instalar (o al actualizar a la 0.7.0) el plugin añade un recorrido de usuario para profesores. Sale una vez a cada
profesor, señala el enlace de la barra del curso y del menú principal, y cuenta qué hay dentro; su último paso abre el
vídeo o la guía de ayuda (el ajuste **Vídeo o guía de ayuda**; desde la 0.67.0). Sus textos son cadenas de idioma. Se
puede editar o desactivar en *Administración del sitio → Apariencia → Recorridos de usuario*.

## Privacidad

Cuatro tablas y un área de archivos, todas cubiertas por el proveedor de privacidad (exportación y borrado) y que se
borran con su curso o su usuario:

- `local_tekoclasstools_picks`: cada vez que sale un alumno (curso, alumno, profesor, hora). Se borra cada
  noche lo que pasa de los días que cuentan para el sorteo justo.
- `local_tekoclasstools_state`: lo que guarda cada profesor de cada herramienta en cada curso.
- `local_tekoclasstools_live` y `local_tekoclasstools_livein`: las sesiones en vivo (quién las abrió y
  cuándo) y las respuestas de cada dispositivo. Solo con el código, un dispositivo es un identificador al azar;
  anónimo con cuenta, un identificador del que no se puede saber el usuario, y no se guarda ningún id de usuario; con
  nombre, el id del usuario. Se borran al cabo de un día.
- Las imágenes de las preguntas del concurso, en el curso y para el profesor que las puso; las que no usa ningún
  concurso se borran al día siguiente.
- `local_tekoclasstools_tally`: cuántas veces se eligió cada herramienta, juego y material y cuánto tiempo, por
  curso y día, en las pizarras de los profesores y en las de los alumnos, sin usuario. El administrador lo ve en
  *Administración del sitio → Informes → Uso de las pizarras*. Se borra con su curso.
- `local_tekoclasstools_shared`: las listas de clase, ruedas de letras y candados que un profesor comparte con el
  centro, con su autor. Se exportan y se borran con los datos del autor y se borran con el usuario; se quedan aunque se
  borre un curso.
- `local_tekoclasstools_proposal`, `local_tekoclasstools_note` y `local_tekoclasstools_help`: las
  sugerencias (quién, la página, el texto, el navegador y la captura de la pantalla con sus marcas), las notas pegadas en
  las piezas con las dudas que responden, y las ayudas hechas con una respuesta. Se exportan con el usuario y se borran
  con él: sus sugerencias y sus capturas se van; lo que respondió, cerró o pegó se queda para el centro sin su nombre, y
  sus dudas salen de las respuestas.

**Las copias de seguridad del curso** llevan lo que la pizarra guarda del curso: siempre el uso de las pizarras y,
con usuarios, lo que guarda cada profesor de cada herramienta, los turnos, los usos de los cromos en el curso y las
imágenes del concurso. Las sesiones en vivo (se borran al día), el mando fijo y las ayudas guiadas que ha hecho un
profesor son del profesor, no del curso, y no van. Restaurada en un curso que ya los tiene, los recuentos se suman y
cada herramienta se queda con su versión más nueva (para que venga cualquier dato del curso hay que sobrescribir su
configuración, como hace Moodle).

Sin CDN y sin seguimiento: todo lo que necesita la pantalla viene con el plugin, y nada sale del sitio. Solo un sitio
cuyo administrador pone un receptor para las sugerencias (el ajuste `proposalreceiver`, una dirección https, desde
`config.php`) tiene el botón **Pasar a desarrollo**: con él, quien lee las sugerencias pasa una que es de la
herramienta y no del centro, con su texto, la página, el navegador y la captura con sus marcas, nunca el nombre ni el
correo de la persona.

La pantalla está hecha para la pantalla del aula, así que no tiene sitio en la app móvil de Moodle. En un móvil, el mando del
profesor y el lado de los alumnos de una sesión en vivo se abren en el navegador, desde su código QR.

## Estado y hoja de ruta

Estable desde la 1.0.0 (31 de octubre de 2026). Se desarrolla con un colegio de Tenerife como aula de pruebas, donde
se usa a diario. Lo que trae la primera versión estable:

- **Idiomas**: los textos de la pantalla salen de los paquetes de idioma: inglés y español en el plugin; alemán,
  neerlandés, sueco y español de México en los paquetes de Moodle, y francés, italiano y portugués de Brasil camino de
  ellos a través de AMOS. El contenido de serie (abecedario, teclado, palabras, conjuntos de parejas, la hora en palabras,
  ejemplos) sale de un paquete de contenido por idioma en `app/content/`, en esos nueve idiomas.
- **Configuración del sitio**: qué herramientas, juegos y materiales se enseñan, el modo de pantalla por defecto
  (también por categoría), los niveles de los conjuntos de serie, el vídeo de ayuda del recorrido de profesores, y
  listas, ruedas de letras y candados compartidos por todos los profesores del centro. La firma «Classtools»
  va pequeña al pie de lo que entrega la pizarra (la página para elegir clase, la Guía docente, el informe
  de uso, el correo de una pizarra compartida, la hoja de una partitura, la imagen de un muro de ideas): texto, y
  enlace solo a la dirección que el sitio ponga en **Adónde lleva la firma**.
- **Código**: los scripts de las páginas propias de Moodle son módulos AMD (`amd/src`, compilados con el grunt de
  Moodle), y la pizarra habla con Moodle por servicios web (`db/services.php`). La pizarra (`app/`) sigue siendo una
  aplicación web propia, en JavaScript moderno sin compilar, porque los mismos ficheros funcionan también como paquete
  SCORM y en la pizarra de práctica de las ayudas guiadas, fuera de Moodle. `moodle-plugin-ci`
  (PHPUnit y Behat en Moodle 4.3 a 5.3) en GitHub Actions.

## Desarrollo

La pantalla vive en `app/` y también se empaqueta como paquete SCORM 1.2 independiente. `./build.sh` crea el ZIP
instalable en `dist/`. El final de `app/styles.css`, entre sus dos marcas, es la reserva para navegadores sin
consultas de contenedor (pizarras de aula antiguas): la escribe `python3 tools/cq_reserve.py` a partir del resto de la
hoja, y `./build.sh` se para si no está al día. El nombre del componente es `local_tekoclasstools` desde la 1.7.0 (antes,
`local_oksigeniaclasstools`): cada versión se instala sobre la anterior y conserva sus datos.

## Licencia

GNU GPL v3 o posterior. © 2026 Eraorahan. Las partes de terceros están en `thirdpartylibs.xml`: el generador de QR
(MIT), la tipografía Nunito (SIL OFL 1.1, `app/fonts/OFL.txt`), los iconos de Font Awesome Free (CC BY 4.0) y PDF.js
(Apache 2.0, que solo se carga para llevar un PDF a la pizarra). La clave de sol de la partitura es un dibujo de
dominio público de Wikimedia Commons; las canciones que trae son tradicionales o de dominio público. Las ideas de la
pizarra completa vienen de OpenBoard (GPL 3), escritas de nuevo.
