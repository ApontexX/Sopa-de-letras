¡Hola!
🧩 Sopa de Letras con PHP y MySQL

Proyecto desarrollado en **PHP** con **MySQL** (usando **XAMPP**) que genera una **sopa de letras dinámica** a partir de palabras almacenadas en una base de datos.  
Los usuarios pueden seleccionar una palabra para jugar, y el sistema genera una cuadrícula del tamaño adecuado según la longitud de la palabra.  

Además, incluye una **tabla de récords** que almacena quién encontró la palabra más rápido, y un **CRUD completo** para gestionar las palabras disponibles.

---

## 🚀 Características principales

- 🔠 **Sopa de letras dinámica:**  
  La cuadrícula se genera automáticamente según la longitud de la palabra seleccionada (de 7x7 a 15x15).

- 🧾 **Gestión de palabras (CRUD):**  
  Permite **crear, leer, actualizar y eliminar** palabras desde una interfaz sencilla.

- 🕓 **Tabla de récords:**  
  Registra el nombre del jugador y el tiempo en que encontró la palabra.  
  Si otro jugador encuentra la misma palabra en menos tiempo, el récord se actualiza automáticamente.

- 🧮 **Integración con base de datos MySQL:**  
  Todas las palabras y récords se almacenan y gestionan mediante consultas SQL.

- ⚙️ **Arquitectura modular:**  
  Archivos PHP separados para mantener el código organizado:
  - `index.php` → Página principal del juego.  
  - `cargar.php` → Carga la sopa de letras con la palabra seleccionada.  
  - `calcular.php` → Calcula el tiempo y determina el ganador.  
  - `guardar.php` → Inserta o actualiza récords en la base de datos.  
  - `eliminar.php` → Elimina palabras desde el CRUD.  
  - `generar.php` → Genera la cuadrícula según la longitud de la palabra.  
  - `db.php` → Conexión a la base de datos MySQL.

Para ejecutar este programa de Sopa de Letras, por favor sigue estos pasos:

1.  *Descomprime* esta carpeta corte3.zip en la carpeta htdocs de tu instalación de XAMPP (C:\xampp\htdocs\).
2.  *Inicia Apache y MySQL* desde el panel de control de XAMPP.
3.  *Importa la base de datos:*
    a.  Abre tu navegador y ve a http://localhost/phpmyadmin/.
    b.  Haz clic en la pestaña "Bases de datos" en la parte superior.
    c.  Crea una nueva base de datos con el nombre sopa (asegúrate de que el nombre sea exactamente sopa).
    d.  Haz clic en la base de datos sopa en el panel de la izquierda.
    e.  Haz clic en la pestaña *"Importar"* en la parte superior.
    f.  Haz clic en "Seleccionar archivo" y elige el archivo sopa.sql que se encuentra en esta misma carpeta del proyecto.
    g.  Haz clic en "Continuar" en la parte inferior de la página para iniciar la importación.
4.  *Ejecuta el programa:*
    a.  Abre tu navegador.
    b.  Ve a http://localhost/corte3/index.php

¡Eso es todo!