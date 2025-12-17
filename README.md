# 📦 Projeto Laravel - API cadastro de cliene

Este projeto foi desenvolvido utilizando o framework **Laravel**. Abaixo estão as instruções para rodar a aplicação localmente.

---

## 🔧 Requisitos

Antes de começar, certifique-se de ter instalado:

- PHP **8.x**
- Composer
- MySQL (ou outro banco compatível)
- Node.js + npm (caso utilize Vite / frontend)
- Git

---

## 📥 Instalando dependências

### Backend (Laravel)

```bash
composer install
```

### Frontend (se aplicável)

```bash
npm install
npm run dev
```

---

## ⚙️ Configuração do ambiente

Crie o arquivo `.env` a partir do exemplo:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

Configure o banco de dados no arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_do_banco
DB_USERNAME=usuario
DB_PASSWORD=senha
```

---

## 🗄️ Banco de dados

Crie o banco de dados manualmente e execute as migrations:

```bash
php artisan migrate
```

Caso o projeto utilize seeds:

```bash
php artisan migrate --seed
```

---

## ▶️ Rodando o projeto

Inicie o servidor local:

```bash
php artisan serve
```

A aplicação estará disponível em:

👉 **http://127.0.0.1:8000**

---

## 🧪 Testes (opcional)

```bash
php artisan test
```

---

## 🛠️ Comandos úteis

```bash
php artisan route:list
php artisan config:clear
php artisan cache:clear
php artisan optimize:clear
```

---

## 📄 Observações

- Certifique-se de que o banco de dados esteja criado antes de rodar as migrations.
- Caso utilize filas, configure `QUEUE_CONNECTION` no `.env`.

---

✨ Pronto! Agora o projeto está configurado e pronto para uso.

