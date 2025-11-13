# Crear Perfil de Docente

## Opción 1: Usando Tinker (Recomendado)

```bash
php artisan tinker
```

Luego ejecuta:

```php
// Obtener tu usuario actual
$user = App\Models\User::where('email', 'tu_email@ejemplo.com')->first();

// O si conoces tu ID
$user = App\Models\User::find(TU_ID);

// Crear perfil de docente asociado
App\Models\Docente::create([
    'user_id' => $user->id,
    'nombre' => 'Eduard',
    'apellido' => 'Bayona Ortiz',
    'especialidad' => 'Ingeniería de Software'
]);
```

## Opción 2: Usando SQL directo

```sql
-- Ver tu usuario
SELECT id, name, email, role_id FROM users;

-- Crear docente (reemplaza USER_ID con tu ID)
INSERT INTO docentes (user_id, nombre, apellido, especialidad, created_at, updated_at)
VALUES (USER_ID, 'Eduard', 'Bayona Ortiz', 'Ingeniería', NOW(), NOW());
```

## Opción 3: Asociar docente existente

Si ya existe un docente en la tabla, solo actualiza el user_id:

```sql
-- Ver docentes existentes
SELECT * FROM docentes;

-- Asociar docente con usuario (reemplaza IDs)
UPDATE docentes 
SET user_id = TU_USER_ID 
WHERE id = ID_DEL_DOCENTE;
```

## Verificar

Después de crear/asociar el docente, recarga la página `/docente/horario` y deberías ver tu horario.

Si el docente no tiene horarios asignados, verás un mensaje indicando que no hay horarios.
