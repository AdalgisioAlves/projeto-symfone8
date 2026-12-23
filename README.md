
## Requisitos

- **PHP** `>= 8.2` (com extensões `pdo_mysql`, `ctype`, `iconv`, `mbstring`)
- **Composer** `>= 2.x`
- **MySQL** `>= 8.0` (ou MariaDB `>= 10.11`)
- **Symfony CLI** (opcional, para servidor local com `symfony server:start`)

---

## Instalação

1. **Instale as dependências PHP:**
   ```bash
   composer install
   ```

2. **Configure a conexão com o banco de dados:**
   Ajuste a variável `DATABASE_URL` no arquivo `.env` (ou crie um `.env.local`):
   ```dotenv
   DATABASE_URL="mysql://root:@127.0.0.1:3306/appdb?serverVersion=9.1.0&charset=utf8mb4"
   ```

3. **Crie o banco, execute as migrações e carregue os dados fictícios (15 processos com 3 a 4 movimentações cada):**
   ```bash
   php bin/console doctrine:database:create --if-not-exists
   php bin/console doctrine:migrations:migrate --no-interaction   
   ```
4. **Pulando base de dados
    execute o arquivo dump-processos_bd-202612221856 presente na pasta Dockerfile para popular a base de dados
