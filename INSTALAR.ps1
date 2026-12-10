# Ejecutar desde la carpeta SIPeIP_v2. Crear previamente sipeip_v2 en phpMyAdmin.
$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
function Artisan { & php artisan @args; if ($LASTEXITCODE -ne 0) { throw "Artisan falló: $args" } }
if (!(Get-Command php -ErrorAction SilentlyContinue)) { throw 'PHP no está en PATH. Usa el PHP 8.4 de tu instalación.' }
& php -r 'if(PHP_VERSION_ID<80401){fwrite(STDERR,"Requiere PHP 8.4.1 o superior\n");exit(1);} foreach(["pdo_mysql","mbstring","dom","xml","openssl","fileinfo","ctype","tokenizer","zip","gd"] as $ext){if(!extension_loaded($ext)){fwrite(STDERR,"Falta extension: $ext\n");$bad=true;}}exit(!empty($bad)?1:0);'
if ($LASTEXITCODE -ne 0) { throw 'Activa las extensiones PHP indicadas en php.ini.' }
if (!(Test-Path .env)) { Copy-Item .env.example .env }
if (!(Select-String -Path .env -Pattern '^DB_DATABASE=sipeip_v2\s*$' -Quiet)) { throw 'Por seguridad, la instalación requiere DB_DATABASE=sipeip_v2. No uses la base original.' }
if (Select-String -Path .env -Pattern '^APP_KEY=\s*$' -Quiet) { Artisan key:generate }
Artisan optimize:clear
Artisan migrate
Artisan sipeip:demo
Write-Host 'Instalación terminada. Conserva las credenciales que aparecen arriba.' -ForegroundColor Green
Write-Host 'Servidor web: php artisan serve --host=127.0.0.1 --port=8002'
Write-Host 'En otra consola: php artisan queue:work --sleep=1 --tries=4 --timeout=30'
Write-Host 'En otra consola: php artisan schedule:work'
