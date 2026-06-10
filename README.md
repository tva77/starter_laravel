# Starter Laravel + Filament

Sistema base construído com Laravel 11 e Filament PHP 3.x.

## Requisitos

- PHP >= 8.3
- PostgreSQL >= 14
- Redis >= 6
- Composer
- Node.js >= 18

## Instalação

1. Clone o repositório
   ```bash
   git clone <repo-url> starter_laravel
   cd starter_laravel
   ```

2. Instale dependências
   ```bash
   composer install
   ```

3. Configure o ambiente
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Configure o banco no .env
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=localhost
   DB_PORT=5432
   DB_DATABASE=starter_laravel
   DB_USERNAME=postgres
   DB_PASSWORD=secret
   ```

5. Execute migrations e seeders
   ```bash
   php artisan migrate --seed
   ```

6. Inicie o servidor
   ```bash
   php artisan serve
   ```

7. Matar o servidor 
```bash
   kill $(lsof -ti :8000) && echo "Killed processes on port 8000"
   ```

## Acesso

- **Admin Panel**: http://localhost:8000/admin
- **API Base URL**: http://localhost:8000/api
- **Login**: admin@starter.local / admin123

## Funcionalidades

- ✅ Autenticação completa (web + API com Sanctum)
- ✅ RBAC com Spatie Permission
- ✅ Multi-tenant com Filament Tenancy
- ✅ Admin Panel rico com Filament
- ✅ CRUDs: Usuários, Unidades, UFs, Cidades
- ✅ API REST documentada
- ✅ Logs de auditoria
- ✅ Internacionalização (pt-BR)
- ✅ 2FA pronto (via Fortify)

## API Endpoints

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST   | /api/auth/login | Login |
| POST   | /api/auth/logout | Logout |
| GET    | /api/user | Perfil do usuário |
| GET    | /api/ufs | Listar UFs |
| GET    | /api/ufs/{id} | Detalhes da UF |
| GET    | /api/cidades | Listar Cidades |
| GET    | /api/cidades/{id} | Detalhes da Cidade |

## Comandos Úteis

```bash
# Sincronizar permissões
php artisan permissions:sync

# Testes
php artisan test
```

## Licença

MIT
