# 📦 Sistema de Pedidos - Laravel + React Native (Expo)

Este sistema permite **gerenciar pedidos** com operações de **listar, adicionar, editar e excluir**, usando um **backend em Laravel com SQLite** e um **frontend em React Native via Expo**, para rodar no celular.

---

## ✅ Tecnologias usadas

### Backend
- Laravel 10+
- PHP 8+
- SQLite (banco de dados)
- Fruitcake CORS (para comunicação com o app)
- Bootstrap/AdminLTE (interface web administrativa)

### Frontend (mobile)
- React Native via Expo
- Fetch API
- FlatList, StyleSheet, etc.

---

## ⚙️ Instalação

### 1. Clone o projeto

```bash
git clone https://github.com/willker-dev/softsul.git
cd projeto
```
### 2. Instale as dependências

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate

```
### 3. 📁 Banco de Dados SQLite

```bash
touch database/database.sqlite

No arquivo .env, configure assim:

DB_CONNECTION=sqlite
DB_DATABASE=/caminho/completo/para/database/database.sqlite

Rode as migrations:
php artisan migrate

Rodar migrações e seeds:
php artisan migrate --seed

```
### 4. 🚀 Subir o servidor Laravel

```bash
Use este comando para permitir acesso pela rede local (para o app mobile):
php artisan serve --host=0.0.0.0 --port=8000

👤 Acesso inicial
Caso o sistema crie um usuário admin por padrão no seeder, acesse com:

Usuário: admin@teste.com
Senha: willker123


```
### 5. 📱 Frontend React Native (Expo)

```bash

Vá para a pasta do app:
cd pedidos-app

Instale o Expo CLI:
npm install -g expo-cli

```
### 6. 🚀 Rodar o app mobile

```bash
Suba o app com:
npm start
(Escaneie o QR Code com o app Expo Go no celular (Android/iOS)

O app deve mostrar os pedidos cadastrados via API)
```
### ✅ Funcionalidades

    ✅ Cadastro de pedidos (cliente, datas, status)

    ✅ Listagem de pedidos com estilo em cards

    ✅ Edição e exclusão de pedidos

    ✅ Dashboard web com gráfico de status por mês

    ✅ Aplicativo mobile com consumo da API Laravel

```
```
###👤 Autor

Desenvolvido por Willker para o desafio da Softsul 🚀

```
```
### Caso prefira segue link do .rar do projeto = https://drive.google.com/file/d/1HGQ-2hr3ZpP_IPSRHiwXcw5XRWO_ue43/view?usp=sharing
