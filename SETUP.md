# Setup do Starter Laravel

## Requisitos
- PHP 8.3+
- PostgreSQL 14+
- Redis 6+
- Composer 2+

## Instalação

1. **Copiar arquivo de ambiente:**
   ```bash
   cp .env.example .env
   ```

2. **Gerar chave da aplicação:**
   ```bash
   php artisan key:generate
   ```

3. **Instalar dependências:**
   ```bash
   composer install
   npm install
   ```

4. **Configurar banco de dados:**
   - Criar database `starter_laravel` no PostgreSQL
   - Verificar credenciais no `.env`

5. **Executar migrations:**
   ```bash
   php artisan migrate
   ```

6. **Iniciar servidor:**
   ```bash
   php artisan serve
   ```

## Stack
- Laravel 11
- Filament 3.x
- PostgreSQL
- Redis (cache, session, queue)