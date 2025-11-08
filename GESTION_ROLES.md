# Gestión de Roles de Usuario

## 📋 Roles Disponibles

El sistema cuenta con 3 roles:

1. **admin** - Acceso completo al sistema
2. **secretaria** - Solo puede gestionar horarios
3. **estudiante** - Solo puede ver su horario

## 🔐 Seguridad

Por razones de seguridad, **NO** es posible asignar roles de admin o secretaria desde el formulario de registro.

Todos los usuarios que se registren serán **estudiantes** por defecto.

## 🛠️ Cómo Cambiar el Rol de un Usuario

Para cambiar el rol de un usuario, debes hacerlo directamente desde MySQL:

### Opción 1: Usando phpMyAdmin o MySQL Workbench

1. Abre tu gestor de base de datos
2. Busca la tabla `users`
3. Encuentra el usuario que deseas modificar
4. Cambia el valor de `role_id`:
   - `1` = admin
   - `2` = estudiante
   - `3` = secretaria

### Opción 2: Usando la línea de comandos de MySQL

```sql
-- Ver todos los roles disponibles
SELECT * FROM roles;

-- Ver todos los usuarios
SELECT id, name, email, role_id FROM users;

-- Cambiar un usuario a administrador
UPDATE users SET role_id = 1 WHERE email = 'usuario@ejemplo.com';

-- Cambiar un usuario a secretaria
UPDATE users SET role_id = 3 WHERE email = 'secretaria@ejemplo.com';

-- Cambiar un usuario a estudiante
UPDATE users SET role_id = 2 WHERE email = 'estudiante@ejemplo.com';
```

### Opción 3: Usando Artisan Tinker

```bash
php artisan tinker
```

Luego ejecuta:

```php
// Obtener el usuario por email
$user = App\Models\User::where('email', 'usuario@ejemplo.com')->first();

// Obtener el rol deseado
$rolAdmin = App\Models\Role::where('name', 'admin')->first();
$rolSecretaria = App\Models\Role::where('name', 'secretaria')->first();
$rolEstudiante = App\Models\Role::where('name', 'estudiante')->first();

// Asignar el rol
$user->role_id = $rolAdmin->id; // o $rolSecretaria->id o $rolEstudiante->id
$user->save();
```

## 📊 Permisos por Rol

### Admin
- ✅ Ver dashboard de administración
- ✅ Gestionar usuarios
- ✅ Gestionar docentes
- ✅ Gestionar asignaturas
- ✅ Gestionar horarios

### Secretaria
- ✅ Ver dashboard de secretaría
- ✅ Gestionar horarios (crear, editar, eliminar)
- ❌ No puede gestionar usuarios
- ❌ No puede gestionar docentes
- ❌ No puede gestionar asignaturas

### Estudiante
- ✅ Ver su propio horario
- ❌ No puede modificar nada

## 🔄 Ejemplo Completo

Para crear un usuario secretaria:

1. El usuario se registra normalmente en el sistema (será estudiante)
2. Desde MySQL, ejecutas:

```sql
-- Primero, verifica el ID del rol de secretaria
SELECT id FROM roles WHERE name = 'secretaria';

-- Luego actualiza el usuario
UPDATE users 
SET role_id = (SELECT id FROM roles WHERE name = 'secretaria') 
WHERE email = 'secretaria@universidad.com';
```

3. El usuario cierra sesión y vuelve a iniciar sesión
4. Ahora tendrá acceso al panel de secretaría

## ⚠️ Importante

- Siempre verifica que el email sea correcto antes de cambiar roles
- Los cambios de rol requieren que el usuario cierre sesión y vuelva a iniciar
- No elimines roles de la tabla `roles`, el sistema los necesita
