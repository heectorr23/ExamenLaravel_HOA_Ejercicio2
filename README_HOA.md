# Sistema de Blog - Laravel

## Autor: Hector Olivera Acevedo (HOA)
## Fecha: 02/02/2026

---

## 📋 Descripción del Proyecto

Sistema de blog desarrollado en Laravel que implementa un sistema completo de gestión de posts y comentarios con las siguientes características:

- **Modelos**: User, Post y Comment
- **Relaciones**: 
  - Un usuario tiene muchos posts
  - Un usuario tiene muchos comentarios
  - Un post pertenece a un usuario
  - Un post tiene muchos comentarios
  - Un comentario pertenece a un usuario y a un post

---

## 🎯 Características Implementadas

### ✅ Requisitos Cumplidos

1. **Modelos y Relaciones**
   - ✓ Modelo User (incluido por defecto en Laravel)
   - ✓ Modelo Post
   - ✓ Modelo Comment
   - ✓ Relaciones One-to-Many entre User → Post
   - ✓ Relaciones One-to-Many entre Post → Comment
   - ✓ Relaciones One-to-Many entre User → Comment

2. **Factories y Seeders**
   - ✓ UserFactory (incluido por defecto)
   - ✓ PostFactory con datos realistas usando Faker
   - ✓ CommentFactory con datos realistas usando Faker
   - ✓ DatabaseSeeder configurado para generar:
     - 10 usuarios
     - 30 posts
     - 100 comentarios

3. **Carga Ansiosa (Eager Loading)**
   - ✓ Implementada en el controlador BlogHOAController
   - ✓ Consultas optimizadas con `with()` para evitar el problema N+1
   - ✓ Carga de relaciones anidadas (comments.user)

4. **Nomenclatura con Iniciales HOA**
   - ✓ **Migración**: `2026_02_02_121704_create_posts_hoa_table.php`
   - ✓ **Tabla en BD**: `posts_hoa`
   - ✓ **Controlador**: `BlogHOAController.php`
   - ✓ **Vista**: `index_hoa.blade.php`

---

## 📁 Estructura del Proyecto

```
blog-system/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── BlogHOAController.php ← Controlador con iniciales HOA
│   └── Models/
│       ├── User.php (con relaciones posts() y comments())
│       ├── Post.php (con relaciones user() y comments())
│       └── Comment.php (con relaciones user() y post())
├── database/
│   ├── factories/
│   │   ├── UserFactory.php
│   │   ├── PostFactory.php ← Factory con Faker
│   │   └── CommentFactory.php ← Factory con Faker
│   ├── migrations/
│   │   ├── 2026_02_02_121704_create_posts_hoa_table.php ← Migración HOA
│   │   └── 2026_02_02_121710_create_comments_table.php
│   └── seeders/
│       └── DatabaseSeeder.php ← Seeder con datos de prueba
└── resources/
    └── views/
        ├── layouts/
        │   └── app.blade.php
        └── blog/
            ├── index_hoa.blade.php ← Vista con iniciales HOA
            ├── show.blade.php
            └── user_posts.blade.php
```

---

## 🗄️ Estructura de la Base de Datos

### Tabla: `posts_hoa` (con iniciales HOA)
```sql
- id (bigint, primary key)
- user_id (bigint, foreign key → users.id)
- title (varchar)
- content (text)
- created_at (timestamp)
- updated_at (timestamp)
```

### Tabla: `comments`
```sql
- id (bigint, primary key)
- user_id (bigint, foreign key → users.id)
- post_id (bigint, foreign key → posts_hoa.id)
- content (text)
- created_at (timestamp)
- updated_at (timestamp)
```

---

## 🔗 Relaciones Eloquent

### User Model
```php
public function posts()
{
    return $this->hasMany(Post::class);
}

public function comments()
{
    return $this->hasMany(Comment::class);
}
```

### Post Model
```php
protected $table = 'posts_hoa'; // Tabla con iniciales HOA

public function user()
{
    return $this->belongsTo(User::class);
}

public function comments()
{
    return $this->hasMany(Comment::class);
}
```

### Comment Model
```php
public function user()
{
    return $this->belongsTo(User::class);
}

public function post()
{
    return $this->belongsTo(Post::class);
}
```

---

## 🚀 Carga Ansiosa (Eager Loading)

### Ejemplo en BlogHOAController

```php
// Método index() - Lista todos los posts con eager loading
public function index()
{
    $posts = Post::with(['user', 'comments.user'])
        ->latest()
        ->paginate(10);
    
    return view('blog.index_hoa', compact('posts'));
}

// Método show() - Muestra un post específico con eager loading
public function show($id)
{
    $post = Post::with(['user', 'comments.user'])
        ->findOrFail($id);
    
    return view('blog.show', compact('post'));
}
```

**Ventajas:**
- Evita el problema N+1 queries
- Reduce las consultas a la base de datos
- Mejora el rendimiento significativamente

---

## 📦 Factories con Faker

### PostFactory
```php
public function definition(): array
{
    return [
        'user_id' => User::factory(),
        'title' => fake()->sentence(),
        'content' => fake()->paragraphs(3, true),
    ];
}
```

### CommentFactory
```php
public function definition(): array
{
    return [
        'user_id' => User::factory(),
        'post_id' => Post::factory(),
        'content' => fake()->paragraph(),
    ];
}
```

---

## 🌱 Seeders

### DatabaseSeeder
```php
public function run(): void
{
    // Crear 10 usuarios
    $users = User::factory(10)->create();
    
    // Crear 30 posts asignados a usuarios aleatorios
    $posts = Post::factory(30)->recycle($users)->create();
    
    // Crear 100 comentarios asignados a usuarios y posts aleatorios
    Comment::factory(100)
        ->recycle($users)
        ->recycle($posts)
        ->create();
}
```

---

## 🛣️ Rutas Disponibles

| Método | Ruta | Controlador | Descripción |
|--------|------|-------------|-------------|
| GET | `/` | Redirect | Redirección a /blog |
| GET | `/blog` | BlogHOAController@index | Lista todos los posts |
| GET | `/blog/{id}` | BlogHOAController@show | Muestra un post específico |
| GET | `/user/{userId}/posts` | BlogHOAController@userPosts | Posts de un usuario |

---

## 🎨 Vistas

### 1. `index_hoa.blade.php` (Vista con iniciales HOA)
- Lista todos los posts paginados
- Muestra autor, fecha y número de comentarios
- Preview de los primeros 3 comentarios por post
- Implementa eager loading para optimizar consultas

### 2. `show.blade.php`
- Muestra el post completo con todo su contenido
- Lista todos los comentarios del post
- Muestra información del autor
- Botón para volver al índice

### 3. `user_posts.blade.php`
- Lista todos los posts de un usuario específico
- Información del usuario
- Paginación de resultados

---

## 💻 Instalación y Configuración

### Requisitos Previos
- PHP 8.2 o superior
- Composer
- SQLite (o MySQL/PostgreSQL)

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
cd C:\Users\CampusFP\Desktop\Hector_Olivera\SegundoTrimestre\Laravel\ExamenLaravel2_HOA\blog-system
```

2. **Instalar dependencias** (ya instaladas)
```bash
composer install
```

3. **Configurar el archivo .env** (ya configurado)
```bash
cp .env.example .env
php artisan key:generate
```

4. **Crear la base de datos**
```bash
php artisan migrate:fresh --force
```

5. **Poblar la base de datos con datos de prueba**
```bash
php artisan db:seed
```

6. **Iniciar el servidor de desarrollo**
```bash
php artisan serve
```

7. **Acceder a la aplicación**
```
http://127.0.0.1:8000/blog
```

---

## 📊 Demostración de Eager Loading

### Sin Eager Loading (Problema N+1)
```php
$posts = Post::all(); // 1 query

foreach($posts as $post) {
    echo $post->user->name; // +N queries (1 por cada post)
    foreach($post->comments as $comment) {
        echo $comment->user->name; // +M queries (1 por cada comentario)
    }
}
// Total: 1 + N + M queries ❌
```

### Con Eager Loading (Optimizado)
```php
$posts = Post::with(['user', 'comments.user'])->get(); // 3 queries

foreach($posts as $post) {
    echo $post->user->name; // Sin query adicional ✓
    foreach($post->comments as $comment) {
        echo $comment->user->name; // Sin query adicional ✓
    }
}
// Total: 3 queries ✅
```

---

## 🎯 Elementos con Iniciales HOA

### 1. **Migración HOA**
📄 `database/migrations/2026_02_02_121704_create_posts_hoa_table.php`

### 2. **Tabla HOA en BD**
🗄️ `posts_hoa`

### 3. **Controlador HOA**
📁 `app/Http/Controllers/BlogHOAController.php`

### 4. **Vista HOA**
📄 `resources/views/blog/index_hoa.blade.php`

---

## 📝 Conclusiones

Este proyecto demuestra:

1. ✅ **Relaciones Eloquent**: Implementación correcta de relaciones One-to-Many
2. ✅ **Factories**: Uso de Faker para generar datos realistas
3. ✅ **Seeders**: Población automática de la base de datos
4. ✅ **Eager Loading**: Optimización de consultas para evitar N+1
5. ✅ **Nomenclatura HOA**: Integración de iniciales en componentes clave
6. ✅ **Arquitectura MVC**: Separación correcta de responsabilidades
7. ✅ **Diseño Responsivo**: Interfaz moderna y atractiva

---

## 👤 Autor

**Hector Olivera Acevedo**
- Iniciales: HOA
- Fecha: 02/02/2026
- Proyecto: Examen Laravel 2

---

## 📸 Capturas de Pantalla

### Vista Principal (index_hoa.blade.php)
- Lista de posts con paginación
- Eager loading de usuarios y comentarios
- Diseño moderno con gradientes

### Vista de Post Individual (show.blade.php)
- Post completo con todos sus comentarios
- Información detallada del autor

### Vista de Posts por Usuario (user_posts.blade.php)
- Todos los posts de un usuario específico
- Estadísticas del usuario

---

## 🔧 Tecnologías Utilizadas

- **Framework**: Laravel 12.x
- **PHP**: 8.2+
- **Base de Datos**: SQLite
- **Frontend**: Blade Templates + CSS personalizado
- **Librerías**: Faker para datos de prueba

---

## 📧 Contacto

Para cualquier consulta sobre este proyecto, contactar con:
- **Nombre**: Hector Olivera Acevedo
- **Iniciales**: HOA

---

**¡Gracias por revisar este proyecto!** 🚀
