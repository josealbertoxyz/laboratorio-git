# Laboratorio Git & GitHub

Campo de pruebas para aprender Git y GitHub de verdad: editando, guardando versiones, subiéndolas a tu cuenta y clonándolas en otra carpeta.

- Página del laboratorio: <https://247.li/control/>
- Repositorio en GitHub: <https://github.com/josealbertoxyz/laboratorio-git>

---

## Subir este HTML a GitHub en 3 pasos

El repositorio local ya está inicializado y tiene su primer commit (`git log --oneline`). Solo falta conectarlo con tu cuenta.

### Paso 1 · Inicia sesión en GitHub (una sola vez)

En la terminal, dentro de esta carpeta:

```bash
gh auth login
```

Responde: `GitHub.com` → `HTTPS` → `Yes` → `Login with a web browser`. Copia el código que aparece, pégalo en <https://github.com/login/device> y autoriza. Luego comprueba:

```bash
gh auth status
```

Debe decir `Logged in to github.com account josealbertoxyz`.

### Paso 2 · Crea el repositorio en tu cuenta y sube el HTML

```bash
gh repo create josealbertoxyz/laboratorio-git --public --source=. --remote=origin --push
```

Ese comando crea <https://github.com/josealbertoxyz/laboratorio-git>, configura el remoto `origin` y sube la rama `main`.

### Paso 3 · Compruébalo

Abre el repositorio en GitHub: ahí estarán `index.php`, `assets/`, `README.md` y `.gitignore`. En la terminal:

```bash
git remote -v       # origin → tu repositorio en GitHub
git log --oneline   # tu primer commit
```

### Después: clónalo en otra carpeta

```bash
cd ~/Documents
git clone https://github.com/josealbertoxyz/laboratorio-git.git mi-copia
cd mi-copia
```

Ya tienes dos copias del proyecto (la de `mi-copia` y la del laboratorio). A partir de aquí sigue las misiones de <https://247.li/control/>.

---

## 1. Git no es GitHub

| | Qué es | Dónde vive |
|---|---|---|
| **Git** | El programa que registra la historia de tu proyecto: quién cambió qué y cuándo. Funciona sin internet. | En tu computadora (la carpeta oculta `.git`) |
| **GitHub** | La nube donde publicas tu repositorio Git para respaldarlo, compartirlo y colaborar. | En internet (`github.com/josealbertoxyz`) |

Piensa en Git como la cámara que toma fotografías de tu proyecto y en GitHub como el álbum en la nube donde guardas esas fotografías.

### Las cuatro zonas

```
Directorio de trabajo  →  Staging area  →  Repositorio local  →  GitHub (remoto)
   (editas en VS Code)      (git add)        (git commit)        (git push / git pull)
```

1. **Directorio de trabajo**: los archivos que editas.
2. **Staging area**: la «sala de espera» con los cambios que entrarán en la próxima fotografía.
3. **Repositorio local**: la carpeta `.git`, con todos los commits y su historia.
4. **GitHub remoto**: tu copia en la nube, enlazada con el nombre `origin`.

---

## 2. Qué hay en este laboratorio

```
host_1/public_html/control/
├── index.php        ← la página interactiva (las misiones están en el arreglo $misiones)
├── assets/
│   ├── style.css    ← todos los estilos (colores en :root, --green es el acento)
│   └── app.js       ← progreso de las misiones y botones de copiar
├── README.md        ← esta guía
└── .gitignore       ← archivos que Git debe ignorar
```

La copia que ves en <https://247.li/control/> se sube por FTP, **sin la carpeta `.git`**. El repositorio con la historia vive en tu Mac y en GitHub.

---

## 3. Antes de la primera misión

Abre VS Code en este proyecto y abre una terminal integrada (`Terminal → Nueva terminal`). Entra a la carpeta del laboratorio:

```bash
cd host_1/public_html/control
```

Comprueba que Git ya te conoce (esto se configuró una sola vez en tu Mac):

```bash
git config user.name
git config user.email
```

Y que GitHub CLI está conectado con tu cuenta:

```bash
gh auth status
```

### Conectar GitHub CLI (solo una vez)

Si `gh auth status` dice que no hay sesión iniciada, conéctala así:

```bash
gh auth login
```

Elige `GitHub.com` → `HTTPS` → `Yes` (autenticar Git con tus credenciales) → `Login with a web browser`. Copia el código de un solo uso que aparece en la terminal y pégalo en <https://github.com/login/device>.

### Crear el repositorio en GitHub y subir el primer commit

Desde la carpeta del laboratorio:

```bash
gh repo create josealbertoxyz/laboratorio-git --public --source=. --remote=origin --push
```

Ese comando crea el repositorio en tu cuenta, configura el remoto `origin` y sube la rama `main`. Solo se ejecuta una vez; de ahí en adelante usas `git push`, `git pull` y las misiones de abajo.

---

## 4. Las misiones

Hazlas en orden. En la página <https://247.li/control/> puedes ir marcando cada una; tu avance se guarda en el navegador.

### Misión 1 · Mira el estado del repositorio

```bash
git status
git log --oneline
```

`git status` te dice en qué rama estás y qué archivos cambiaron. En **rojo** aparecen los cambios que aún no preparas; en **verde**, los que ya están listos para guardarse. `git log --oneline` te enseña el historial resumido.

### Misión 2 · Provoca un cambio y compáralo

1. Abre `index.php` y cambia el título de una misión (por ejemplo, el de la misión 1), o agrega una línea a este `README.md`.
2. Guarda el archivo (`Ctrl+S` / `Cmd+S`).
3. Pregunta a Git qué cambió:

```bash
git diff
```

Verás las líneas que quitaste con `−` y las que agregaste con `+`. Pulsa `q` para salir de la vista.

### Misión 3 · Prepara el cambio (staging)

```bash
git add .
git status
```

`git add .` mete todos los cambios en la sala de espera. Vuelve a mirar `git status`: ahora aparecen en verde. Si solo quieres preparar un archivo: `git add index.php`.

### Misión 4 · Crea tu commit

```bash
git commit -m "Misión 4: agrego mi primera mejora"
```

Un commit es una fotografía del proyecto con un mensaje. Reglas del buen mensaje:

- En presente e imperativo: «Agrego…», «Corrijo…», «Cambio…».
- Corto en la primera línea (menos de ~60 caracteres) y claro sobre el **qué** y el **por qué**.

Si escribes solo `git commit`, Git abrirá un editor para que redactes el mensaje (guarda y cierra para terminar).

### Misión 5 · Sube tu repositorio a GitHub

```bash
git remote -v
git push -u origin main
```

`origin` es el apodo de tu repositorio en GitHub. La primera vez se usa `-u` para enlazar `main` local con `origin/main`; después basta con `git push`.

Recarga <https://github.com/josealbertoxyz/laboratorio-git>: ahí estará tu commit y el archivo actualizado.

> La página pública <https://247.li/control/> no se actualiza con `git push`: se sube aparte por FTP. Git y el hosting son dos cosas distintas (GitHub guarda la historia; el hosting sirve la página).

### Misión 6 · Clona el repositorio en otra carpeta

```bash
cd ~/Documents
git clone https://github.com/josealbertoxyz/laboratorio-git.git mi-copia
cd mi-copia
git log --oneline
```

Clonar trae una copia completa del repositorio **con todo su historial**. Es lo que harías en otra computadora o con un compañero de equipo. Ahora tienes dos copias del mismo proyecto: la del laboratorio y `~/Documents/mi-copia`.

### Misión 7 · Crea una rama y un Pull Request

Una rama te deja experimentar sin tocar `main`.

```bash
git switch -c mi-rama
```

Cambia algo (por ejemplo, el color `--green` en `assets/style.css`), guarda y:

```bash
git add .
git commit -m "Experimento en mi rama"
git push -u origin mi-rama
```

Entra a tu repositorio en GitHub: aparecerá el botón **Compare & pull request**. Créalo, revisa los cambios y fusiónalo con **Merge pull request**. De vuelta en la terminal:

```bash
git switch main
git pull
```

`git pull` trae a tu `main` local el merge que hiciste en GitHub. Si quieres borrar la rama que ya se fusionó: `git branch -d mi-rama`.

### Misión 8 · Mantén tus copias sincronizadas

Haz un cambio en `mi-copia`, súbelo y luego tráelo a la copia del laboratorio:

```bash
# En ~/Documents/mi-copia
git add .
git commit -m "Cambio hecho desde mi-copia"
git push

# De vuelta en host_1/public_html/control
git switch main
git pull
```

`git pull` = descargar los cambios de GitHub (`fetch`) + integrarlos en tu rama (`merge`). Antes de empezar a trabajar cada día: `git pull`.

---

## 5. Chuleta de comandos

| Comando | Qué hace |
|---|---|
| `git status` | Estado del working tree y del staging |
| `git diff` | Cambios que aún no preparas |
| `git diff --staged` | Cambios ya preparados para el commit |
| `git add archivo` | Prepara un archivo (`git add .` para todo) |
| `git commit -m "mensaje"` | Guarda una nueva versión |
| `git log --oneline --graph --all` | Historial resumido y dibujado como árbol |
| `git switch -c mi-rama` | Crea una rama y se mueve a ella |
| `git switch main` | Vuelve a la rama principal |
| `git merge mi-rama` | Fusiona una rama dentro de la actual |
| `git push` | Sube commits a GitHub |
| `git push -u origin mi-rama` | Sube una rama nueva a GitHub |
| `git pull` | Descarga e integra los cambios de GitHub |
| `git clone url` | Copia un repositorio remoto a tu equipo |
| `git restore archivo` | Descarta cambios no preparados (¡cuidado!) |
| `git restore --staged archivo` | Saca un archivo del staging sin perder el cambio |

---

## 6. Reglas de oro

- **Nunca subas secretos**: contraseñas, tokens, llaves privadas, archivos de configuración con credenciales. Si algo no debe entrar, ponlo en `.gitignore`.
- **Commits pequeños y frecuentes**: es más fácil entender y deshacer un cambio chico que uno gigante.
- **`git status` es tu amigo**: ante la duda, míralo antes y después de cada paso.
- **Ramas para experimentar**: `main` siempre debería funcionar.
- **Pull antes de push**: si alguien más (o tú desde GitHub) cambió el repositorio, sincroniza primero.
- **Git no borra nada de verdad**: casi todo se puede recuperar. El pánico no ayuda; `git status` sí.

---

## 7. Glosario

- **Repositorio (repo)**: proyecto + su historia completa de commits.
- **Commit**: fotografía de los cambios, con autor, fecha y mensaje.
- **Rama (branch)**: línea de trabajo independiente. La principal se llama `main`.
- **Staging**: cambios seleccionados para el próximo commit.
- **Origin**: nombre por defecto del repositorio remoto (tu repo en GitHub).
- **Remoto**: cualquier repositorio alojado fuera de tu máquina, normalmente en GitHub.
- **Clonar**: copiar un repositorio remoto con toda su historia.
- **Pull Request (PR)**: petición en GitHub para revisar y fusionar una rama con otra.
- **Merge**: fusionar los cambios de una rama dentro de otra.

---

Hecho con calma para aprender · José Alberto · <https://247.li/control/>
