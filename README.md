# 🍽️ Recipes API — Backend (PHP + MySQL)

API REST para gestionar recetas con operaciones CRUD y subida de imágenes.

---

## 🛠 Tecnologías
- PHP
- MySQL
- PDO
- XAMPP / Apache

---

## 📦 Requisitos
- XAMPP instalado
- PHP 8+
- MySQL

---

## ⚙️ Instalación

### 1. Clona el repositorio dentro de `htdocs`:
```bash
git clone https://github.com/TU_USUARIO/recetas-backend.git
2. Crea la base de datos en phpMyAdmin:
CREATE DATABASE recipes_app;
3. Crea la tabla:
CREATE TABLE recipes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  ingredients TEXT,
  instructions TEXT,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
4. Configura la conexión en:
config/database.php
5. Inicia Apache y MySQL desde XAMPP.