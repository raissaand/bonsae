@echo off
echo ========================================
echo   INSTALACAO BONSAE RELATORIOS
echo ========================================
echo.

echo [1/8] Verificando pre-requisitos...
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERRO: PHP nao encontrado. Instale o PHP 8.2+ primeiro.
    pause
    exit /b 1
)

composer --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ERRO: Composer nao encontrado. Instale o Composer primeiro.
    pause
    exit /b 1
)

echo [2/8] Instalando dependencias PHP...
composer install
if %errorlevel% neq 0 (
    echo ERRO: Falha ao instalar dependencias PHP.
    pause
    exit /b 1
)

echo [3/8] Instalando dependencias para relatorios...
composer require maatwebsite/excel barryvdh/laravel-dompdf
if %errorlevel% neq 0 (
    echo ERRO: Falha ao instalar dependencias de relatorios.
    pause
    exit /b 1
)

echo [4/8] Configurando arquivo de ambiente...
if not exist .env (
    if exist .env.example (
        copy .env.example .env
    ) else (
        echo Criando arquivo .env...
        echo APP_NAME="Bonsae Relatorios" > .env
        echo APP_ENV=local >> .env
        echo APP_KEY= >> .env
        echo APP_DEBUG=true >> .env
        echo APP_URL=http://localhost:8000 >> .env
        echo. >> .env
        echo LOG_CHANNEL=stack >> .env
        echo LOG_LEVEL=debug >> .env
        echo. >> .env
        echo DB_CONNECTION=sqlite >> .env
        echo DB_DATABASE=database/database.sqlite >> .env
        echo. >> .env
        echo QUEUE_CONNECTION=database >> .env
        echo CACHE_DRIVER=file >> .env
        echo SESSION_DRIVER=file >> .env
    )
)

echo [5/8] Gerando chave da aplicacao...
php artisan key:generate
if %errorlevel% neq 0 (
    echo ERRO: Falha ao gerar chave da aplicacao.
    pause
    exit /b 1
)

echo [6/8] Configurando banco de dados SQLite...
if not exist database\database.sqlite (
    echo. > database\database.sqlite
)

echo [7/8] Executando migrations...
php artisan migrate
if %errorlevel% neq 0 (
    echo ERRO: Falha ao executar migrations.
    pause
    exit /b 1
)

echo [8/8] Configurando storage...
php artisan storage:link
if %errorlevel% neq 0 (
    echo AVISO: Falha ao criar link do storage, mas pode continuar.
)

echo.
echo ========================================
echo   INSTALACAO CONCLUIDA COM SUCESSO!
echo ========================================
echo.
echo Para executar o projeto:
echo.
echo Terminal 1 - Servidor Web:
echo   php artisan serve
echo.
echo Terminal 2 - Worker de Filas:
echo   php artisan queue:work
echo.
echo Acesse: http://localhost:8000/relatorios/assincronos
echo.
echo Pressione qualquer tecla para continuar...
pause >nul

