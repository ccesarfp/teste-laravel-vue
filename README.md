# ERP Estoque - Sistema de Gestão

Sistema completo para gestão de estoque com controle de compras, vendas e relatórios.

## Como Rodar

### Pré-requisitos
- Docker e Docker Compose
- Node.js e npm (para desenvolvimento frontend)

### Iniciar o Projeto

```bash
# Clonar o repositório
git clone https://github.com/ccesarfp/teste-laravel-vue.git
cd projeto

# Iniciar backend e banco de dados
docker-compose up -d

# Configurar backend
docker-compose exec backend bash
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
exit

# Instalar dependências do frontend
docker-compose exec frontend bash
npm install

# Iniciar frontend em modo desenvolvimento
npm run dev

# Ou para produção
npm run build
npm run preview
```

### Acessar o Sistema
- Frontend: http://localhost:3000
- Backend API: http://localhost:8000
- Banco de Dados: localhost:3306 (MySQL)

## 📁 Estrutura do Projeto

```
projeto/
├── backend/                 # API Laravel
│   ├── app/
│   │   ├── Http/Controllers/ # Controladores da API
│   │   ├── Models/          # Models do Eloquent
│   │   └── Http/Requests/   # Validações
│   ├── database/
│   │   ├── migrations/      # Migrations do banco
│   │   └── seeders/         # Dados iniciais
│   ├── routes/api.php       # Rotas da API
│   └── docker-compose.yml   # Config Docker backend
├── frontend/               # Vue.js 3 + Vuetify
│   ├── src/
│   │   ├── components/     # Componentes reutilizáveis
│   │   ├── views/          # Páginas principais
│   │   ├── services/       # API clients
│   │   └── App.vue         # Componente raiz
│   ├── package.json        # Dependências frontend
│   └── vite.config.js      # Config Vite
└── docker-compose.yml      # Orquestração completa
```
