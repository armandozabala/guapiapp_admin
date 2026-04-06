<?php
/**
 * SCRIPT DE CONFIGURACIÓN INICIAL PARA CPANEL
 *
 * 1. Sube este archivo junto con el proyecto
 * 2. Abre en el navegador: https://tudominio.com/setup.php
 * 3. BORRA ESTE ARCHIVO INMEDIATAMENTE DESPUÉS
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$laravelPath = dirname(__DIR__);

if (!file_exists($laravelPath . '/vendor/autoload.php')) {
    $laravelPath = dirname(__DIR__) . '/whatsapp-admin';
}

echo "<html><head><title>Setup WhatsApp Admin</title>";
echo "<style>
body{font-family:monospace;background:#111827;color:#eee;padding:20px;}
.error{color:#f87171;} .ok{color:#34d399;} .warn{color:#fbbf24;}
pre{background:#000;padding:15px;border-radius:6px;overflow-x:auto;}
h1{color:#fff;} h2{color:#a78bfa;} h3{color:#60a5fa;}
table{border-collapse:collapse;width:100%;margin:10px 0;}
td,th{padding:6px 12px;text-align:left;border:1px solid #374151;}
th{background:#1f2937;}
input{background:#1f2937;border:1px solid #374151;color:#eee;padding:8px 12px;border-radius:4px;width:300px;margin:4px 0;}
button{background:#7c3aed;color:#fff;padding:10px 20px;border:none;border-radius:6px;cursor:pointer;font-size:14px;margin-top:10px;}
button:hover{background:#6d28d9;}
.card{background:#1f2937;border:1px solid #374151;border-radius:8px;padding:20px;margin:16px 0;}
</style>";
echo "</head><body>";
echo "<h1>⚙️ WhatsApp Admin — Setup</h1>";

// ─── VERIFICAR EXTENSIONES PHP ────────────────────────────────────────────────
echo "<h2>1. Verificación del entorno</h2><pre>";
echo "<b>PHP " . PHP_VERSION . "</b>\n\n";

$required = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'curl', 'json', 'xml', 'tokenizer', 'ctype', 'bcmath'];
$allOk = true;

echo "<table><tr><th>Extensión</th><th>Estado</th></tr>";
foreach ($required as $ext) {
    $loaded = extension_loaded($ext);
    if (!$loaded) $allOk = false;
    echo "<tr><td>$ext</td><td>" . ($loaded ? "<span class='ok'>✅ OK</span>" : "<span class='error'>❌ FALTA</span>") . "</td></tr>";
}
echo "</table>";

if (!$allOk) {
    echo "<span class='error'>❌ Faltan extensiones PHP. Activarlas en cPanel → PHP Extensions antes de continuar.</span>\n";
    echo "</pre></body></html>";
    exit;
}
echo "<span class='ok'>✅ Todas las extensiones están disponibles</span>\n";
echo "</pre>";

// ─── VERIFICAR PROYECTO ───────────────────────────────────────────────────────
if (!file_exists($laravelPath . '/vendor/autoload.php')) {
    echo "<pre><span class='error'>❌ No se encuentra el proyecto en: $laravelPath</span></pre>";
    echo "</body></html>";
    exit;
}

require $laravelPath . '/vendor/autoload.php';
$app = require_once $laravelPath . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

echo "<h2>2. Configuración de la aplicación</h2><pre>";

// ─── GENERAR APP_KEY SI FALTA ─────────────────────────────────────────────────
echo "=== APP KEY ===\n";
try {
    if (empty(config('app.key'))) {
        Artisan::call('key:generate', ['--force' => true]);
        echo Artisan::output();
        echo "<span class='ok'>✅ APP_KEY generado</span>\n\n";
    } else {
        echo "<span class='ok'>✅ APP_KEY ya configurado</span>\n\n";
    }
} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n\n";
}

// ─── LIMPIAR CACHE ────────────────────────────────────────────────────────────
echo "=== LIMPIANDO CACHE ===\n";
try {
    Artisan::call('config:clear');  echo Artisan::output();
    Artisan::call('cache:clear');   echo Artisan::output();
    Artisan::call('view:clear');    echo Artisan::output();
    Artisan::call('route:clear');   echo Artisan::output();
    echo "<span class='ok'>✅ Cache limpiado</span>\n\n";
} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n\n";
}

// ─── EJECUTAR MIGRACIONES ─────────────────────────────────────────────────────
echo "=== EJECUTANDO MIGRACIONES ===\n";
try {
    Artisan::call('migrate', ['--force' => true]);
    echo Artisan::output();
    echo "<span class='ok'>✅ Migraciones completadas</span>\n\n";
} catch (Exception $e) {
    echo "<span class='error'>❌ Error en migraciones: " . $e->getMessage() . "</span>\n\n";
}

// ─── CARPETA UPLOADS ──────────────────────────────────────────────────────────
// Los archivos subidos (logos, avatars) se guardan en public/uploads/
// sin symlinks — compatible con cPanel shared hosting.
echo "=== UPLOADS ===\n";
$publicUploads = $laravelPath . '/public/uploads';
try {
    // Eliminar public/storage symlink si quedó de versiones anteriores
    $oldStorage = $laravelPath . '/public/storage';
    if (is_link($oldStorage)) {
        unlink($oldStorage);
        echo "  Symlink public/storage eliminado\n";
    }
    // Crear public/uploads y subdirectorios
    $dirs = [
        $publicUploads,
        $publicUploads . '/logos',
        $publicUploads . '/avatars',
    ];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }
    echo "<span class='ok'>✅ public/uploads creado (logos/, avatars/) — sin symlinks</span>\n\n";
} catch (Exception $e) {
    echo "<span class='warn'>⚠️ " . $e->getMessage() . "</span>\n\n";
}

// ─── CACHE DE PRODUCCIÓN ──────────────────────────────────────────────────────
echo "=== GENERANDO CACHE DE PRODUCCIÓN ===\n";
try {
    Artisan::call('config:cache');  echo Artisan::output();
    Artisan::call('route:cache');   echo Artisan::output();
    Artisan::call('view:cache');    echo Artisan::output();
    echo "<span class='ok'>✅ Cache de producción generado</span>\n\n";
} catch (Exception $e) {
    echo "<span class='error'>❌ Error: " . $e->getMessage() . "</span>\n\n";
}

// ─── VERIFICAR PERMISOS ───────────────────────────────────────────────────────
echo "=== VERIFICANDO PERMISOS ===\n";
$paths = [
    $laravelPath . '/storage'          => 'storage/',
    $laravelPath . '/bootstrap/cache'  => 'bootstrap/cache/',
];
foreach ($paths as $path => $label) {
    if (is_writable($path)) {
        echo "<span class='ok'>✅ $label es escribible</span>\n";
    } else {
        echo "<span class='error'>❌ $label NO es escribible — cambiar permisos a 755 en cPanel</span>\n";
    }
}
echo "</pre>";

// ─── CREAR SUPERADMIN ─────────────────────────────────────────────────────────
echo "<h2>3. Crear Superadmin</h2>";

$superadminExists = User::where('role', 'superadmin')->exists();

if ($superadminExists) {
    echo "<div class='card'><span class='ok'>✅ Ya existe un superadmin en la base de datos.</span></div>";
} else {
    // Procesar formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_superadmin'])) {
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$name || !$email || !$password) {
            echo "<div class='card'><span class='error'>❌ Todos los campos son obligatorios.</span></div>";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<div class='card'><span class='error'>❌ Email inválido.</span></div>";
        } elseif (strlen($password) < 8) {
            echo "<div class='card'><span class='error'>❌ La contraseña debe tener al menos 8 caracteres.</span></div>";
        } else {
            try {
                User::create([
                    'name'              => $name,
                    'email'             => $email,
                    'password'          => Hash::make($password),
                    'role'              => 'superadmin',
                    'active'            => true,
                    'tenant_id'         => null,
                    'email_verified_at' => now(),
                ]);
                echo "<div class='card'><span class='ok'>✅ Superadmin creado correctamente.</span><br><br>";
                echo "Email: <b>$email</b><br>";
                echo "Podés iniciar sesión en: <a href='/' style='color:#34d399;'>https://tudominio.com/login</a></div>";
            } catch (Exception $e) {
                echo "<div class='card'><span class='error'>❌ Error al crear usuario: " . htmlspecialchars($e->getMessage()) . "</span></div>";
            }
        }
    }

    // Mostrar formulario si todavía no hay superadmin
    if (!User::where('role', 'superadmin')->exists()) {
        echo "<div class='card'>";
        echo "<p class='warn'>⚠️ No hay superadmin. Completá el formulario para crear el primero.</p>";
        echo "<form method='POST'>";
        echo "<table>";
        echo "<tr><td>Nombre</td><td><input type='text' name='name' value='" . htmlspecialchars($_POST['name'] ?? '') . "' placeholder='Super Admin' required></td></tr>";
        echo "<tr><td>Email</td><td><input type='email' name='email' value='" . htmlspecialchars($_POST['email'] ?? '') . "' placeholder='admin@tudominio.com' required></td></tr>";
        echo "<tr><td>Contraseña</td><td><input type='password' name='password' placeholder='Mínimo 8 caracteres' required></td></tr>";
        echo "</table>";
        echo "<br><button type='submit' name='create_superadmin'>Crear Superadmin</button>";
        echo "</form>";
        echo "</div>";
    }
}

echo "<h2 class='warn'>⚠️ IMPORTANTE: BORRA ESTE ARCHIVO (setup.php) AHORA MISMO</h2>";
echo "<p><a href='/' style='color:#34d399;font-size:18px;'>Ir a WhatsApp Admin →</a></p>";
echo "</body></html>";
