# Asaas Payment Gateway para Bagisto 

Integração do gateway de pagamento Asaas com Bagisto usando REST API.

## 📋 Sobre

Este pacote fornece integração completa entre o Bagisto e o gateway de pagamento Asaas, permitindo processar pagamentos via PIX, Boleto, Cartão de Crédito e outras modalidades suportadas pelo Asaas.

## 🏗️ Arquitetura

O projeto é composto por dois pacotes complementares:

- **asaas** → Contém a lógica principal de pagamento (`Payment\Asaas`)
- **asaasapi** → Expõe endpoints REST API para comunicação externa

### Fluxo de Integração

```
Frontend/App → Bagisto REST API → AsaasAPI → Asaas Gateway
```

## 🚀 Instalação

### Pré-requisitos

- Bagisto 2.x
- Pacote `bagisto/rest-api`
- Conta no Asaas (Sandbox ou Produção)
- PHP 8.1+

### Instalação via Composer

```bash
composer require seuusuario/bagisto-asaas
composer require seuusuario/bagisto-asaas-api
```

### Publicar Configurações

```bash
php artisan vendor:publish --provider="Payment\Asaas\Providers\AsaasServiceProvider"
php artisan vendor:publish --provider="AsaasAPI\Providers\AsaasAPIServiceProvider"
```

### Executar Migrações

```bash
php artisan migrate
```

## ⚙️ Configuração

### 1. Variáveis de Ambiente

Adicione ao seu `.env`:

```env
ASAAS_ENVIRONMENT=sandbox  # ou production
ASAAS_API_KEY=your_api_key_here
ASAAS_WEBHOOK_TOKEN=your_webhook_token_here
```

### 2. Configurar Webhook no Asaas

No painel do Asaas, configure a URL do webhook:

```
https://seudominio.com/api/asaas/ipn
```

Eventos recomendados:
- `PAYMENT_CONFIRMED`
- `PAYMENT_REFUNDED` 
- `PAYMENT_RECEIVED`

## 📚 Como Usar

### 1️⃣ Criar Pedido

Use o endpoint padrão do Bagisto REST API:

```http
POST /api/checkout/save-order
Content-Type: application/json

{
  "payment": {
    "method": "asaas"
  },
  "billing_address": {
    "first_name": "João",
    "last_name": "Silva",
    "email": "joao@email.com",
    "address1": ["Rua Exemplo, 123"],
    "country": "BR",
    "state": "SP",
    "city": "São Paulo",
    "postcode": "01000-000",
    "phone": "11999999999"
  },
  "shipping_address": {
    "first_name": "João",
    "last_name": "Silva",
    "email": "joao@email.com",
    "address1": ["Rua Exemplo, 123"],
    "country": "BR",
    "state": "SP",
    "city": "São Paulo",
    "postcode": "01000-000",
    "phone": "11999999999"
  },
  "shipping_method": "free_free"
}
```

**Resposta:**
```json
{
  "data": {
    "id": 125,
    "status": "pending",
    "grand_total": 199.90
  }
}
```

### 2️⃣ Processar Pagamento

Com o `order_id` obtido, chame o endpoint do Asaas:

```http
POST /api/asaas/redirect
Content-Type: application/json

{
  "order_id": 125
}
```

**Resposta:**
```json
{
  "invoice_url": "https://sandbox.asaas.com/payments/123456789"
}
```

### 3️⃣ Redirecionamento

Redirecione o cliente para a `invoice_url` onde ele poderá:
- Pagar via PIX (instantâneo)
- Gerar boleto bancário
- Inserir dados do cartão de crédito
- Outras modalidades disponíveis

### 4️⃣ Webhook/IPN

O Asaas enviará notificações para:

```http
POST /api/asaas/ipn
```

O sistema atualizará automaticamente o status do pedido baseado nos eventos recebidos.

## 🛡️ Status dos Pedidos

| Status Asaas | Status Bagisto | Descrição |
|-------------|----------------|-----------|
| `PENDING` | `pending` | Aguardando pagamento |
| `CONFIRMED` | `processing` | Pagamento confirmado |
| `RECEIVED` | `completed` | Pagamento recebido |
| `REFUNDED` | `refunded` | Pagamento estornado |

## 🔧 Endpoints da API

### Processar Pagamento
```http
POST /api/asaas/redirect
```

### Webhook/IPN
```http
POST /api/asaas/ipn
```

### Consultar Status
```http
GET /api/asaas/payment/{paymentId}/status
```

## 🧪 Testando

### Ambiente Sandbox

No ambiente de testes, use:
- **API Key**: Obtida no painel Sandbox do Asaas
- **Environment**: `sandbox`

### PIX de Teste

Para testar PIX no sandbox, use valores específicos como:
- R$ 0,01 → Aprovação automática
- R$ 0,05 → Recusa automática

## 🤝 Contribuindo

1. Faça fork do projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## 📝 Changelog

### v1.0.0
- Integração inicial com Asaas
- Suporte para PIX, Boleto e Cartão
- Webhook/IPN implementado
- Endpoints REST API

## 📄 Licença

Este projeto está licenciado sob a Licença MIT - veja o arquivo [LICENSE.md](LICENSE.md) para detalhes.

## 🆘 Suporte

- **Documentação Asaas**: https://docs.asaas.com
- **Issues**: https://github.com/Guilherme-b-damasio/bagisto-asaas/issues
- **Email**: gbdjobs2@gmail.com

## 🙏 Créditos

- [Bagisto](https://bagisto.com) - E-commerce framework
- [Asaas](https://asaas.com) - Gateway de pagamento
- Comunidade Bagisto Brasil

---

⭐ Se este projeto foi útil para você, considere dar uma estrela no repositório!
