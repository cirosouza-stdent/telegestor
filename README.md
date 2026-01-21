# Telegestor

Sistema Laravel 10 para gestão de canais e bots do Telegram com assinaturas pagas.

## Visão Geral

- Administração de canais e planos via painel web com Livewire.
- Processamento de webhooks do Telegram e gateways de pagamento em filas Redis.
- Integrações externas (Telegram, Stripe, PIX) marcadas com TODO para implementação posterior.

## Requisitos

- PHP 8.2+
- MySQL 8+
- Redis para filas (`QUEUE_CONNECTION=redis`)
- Composer e Node.js (para assets/Livewire)

## Configuração

1. Copie o arquivo `.env.example` para `.env` e ajuste as variáveis básicas.
2. Defina os placeholders de integrações:
	 - `TELEGRAM_BOT_TOKEN=seu_token_aqui`
	 - `STRIPE_KEY=sk_test_coloque_aqui`
	 - `PIX_KEY=sua_chave_pix`
3. Configure fila e cache para Redis:
	 - `QUEUE_CONNECTION=redis`
	 - `CACHE_STORE=redis`
4. Instale dependências e gere a chave da aplicação:
	 ```bash
	 composer install
	 php artisan key:generate
	 npm install
	 npm run build
	 ```

## Banco de Dados

```bash
php artisan migrate
php artisan db:seed
```

O seed principal cria:
- Papel `admin` e um usuário administrador (`admin@example.com` / senha `password`).
- Canal demonstrativo (`@demo_channel`) e plano mensal padrão.

## Filas

Inicie o worker apontando para Redis:
```bash
php artisan queue:work redis --queue=default
```

Jobs implementados:
- `ProcessTelegramWebhook`
- `SyncChannelMembers`

## Rotas Principais

### API
- `POST /api/telegram/webhook` – recebe atualizações do Telegram.
- `POST /api/subscriptions` – cria assinaturas e inicia pagamento.
- `GET /api/subscriptions/{subscription}` – consulta detalhes da assinatura.

### Admin (middleware `auth`)
- `GET /admin/dashboard` – visão geral com métricas de assinaturas e faturamento.
- `GET /admin/channels` – CRUD de canais.
- `GET /admin/plans` – CRUD de planos.

### Acesso ao painel
- Tela de login: http://localhost/login
- Após autenticação, você será redirecionado para o dashboard em http://localhost/admin/dashboard.
- Usuário padrão: `admin@example.com`
- Senha padrão: `password`
- Conceda a role `admin` para novos usuários utilizando os comandos do Spatie Permission (`php artisan tinker` > `$user->assignRole('admin');`).

## Exemplos de Teste

### Webhook do Telegram
```bash
curl -X POST "http://localhost/api/telegram/webhook" \
	-H "Content-Type: application/json" \
	-d '{
		"update_id": 123456,
		"message": {
			"chat": {"id": -100123456, "type": "channel"},
			"text": "Ping de teste"
		}
	}'
```

### Criação de Assinatura
```bash
curl -X POST "http://localhost/api/subscriptions" \
	-H "Content-Type: application/json" \
	-d '{
		"user_id": 1,
		"plan_id": 1,
		"payment_provider": "stripe"
	}'
```

## Testes

```bash
php artisan test
```

Os testes cobrem:
- `TelegramWebhookController`
- `SubscriptionController`
- Job `ProcessTelegramWebhook`
- Middleware de acesso administrativo (`AdminAccessTest` e testes do dashboard)
- Autenticação (tela de login e fluxo de credenciais)
- Livewire (componentes de canais, planos e painel analítico `DashboardStats`)

## Próximos Passos

- Implementar integrações reais com Telegram, Stripe e PIX nos pontos marcados como TODO.
- Conectar as ações de CRUD a serviços externos (sincronização de canais e cobrança) assim que disponíveis.
- Expandir controles de auditoria e relatórios para acompanhar métricas de assinaturas.
