# Мини-booking с холдом и ручным списанием (Laravel)

Этот репозиторий — заготовка пет‑проекта под «мини‑бронь/предзаказ», где платеж сначала **холдируется (authorization)**, а **capture** выполняется позже — после подтверждения услуги.

## Что здесь есть (быстрая навигация по коду)

- **Маршруты API**: [`routes/api.php`](routes/api.php)
- **Контроллеры**:
  - Заказы: [`app/Http/Controllers/OrdersController.php`](app/Http/Controllers/OrdersController.php)
  - Платежи: [`app/Http/Controllers/PaymentsController.php`](app/Http/Controllers/PaymentsController.php)
  - Webhooks: [`app/Http/Controllers/WebhooksController.php`](app/Http/Controllers/WebhooksController.php)
- **Модели**:
  - Заказ: [`app/Models/Order.php`](app/Models/Order.php)
  - Платеж: [`app/Models/Payment.php`](app/Models/Payment.php)
  - Лог webhooks: [`app/Models/PaymentEventLog.php`](app/Models/PaymentEventLog.php)
- **Stripe‑адаптер**: [`app/Services/StripeClient.php`](app/Services/StripeClient.php)
- **Миграции**:
  - Заказы: [`database/migrations/2024_01_01_000001_create_orders_table.php`](database/migrations/2024_01_01_000001_create_orders_table.php)
  - Платежи: [`database/migrations/2024_01_01_000002_create_payments_table.php`](database/migrations/2024_01_01_000002_create_payments_table.php)
  - Лог событий: [`database/migrations/2024_01_01_000003_create_payment_event_logs_table.php`](database/migrations/2024_01_01_000003_create_payment_event_logs_table.php)

## Ключевая идея

- **manual capture**: платеж создается с `capture_method=manual`, деньги холдируются, списание — позже.
- **3DS**: challenge происходит на фронтенде через Stripe.js.
- **истина — webhooks**: финальный статус берем из событий Stripe.

## Минимальная модель данных

### Order

- `id`
- `user_id`
- `amount`, `currency`
- `status`: `new | pending_payment | reserved | confirmed | canceled`

### Payment

- `id`
- `order_id`
- `provider` (stripe)
- `payment_intent_id`
- `status`: `created | requires_action | authorized | captured | canceled | failed`
- `amount_authorized`, `amount_captured`
- `last_provider_status`
- `idempotency_key`

### PaymentEventLog

- `event_id`
- `type`
- `payload_hash`
- `processed_at`

## API (минимум)

- `POST /orders` — создать заказ
- `POST /orders/{id}/payments` — создать PaymentIntent с `capture_method=manual`
- `GET /payments/{id}` — получить статус платежа
- `POST /payments/{id}/capture` — захватить средства
- `POST /payments/{id}/cancel` — отменить холд
- `POST /webhooks/stripe` — обработка событий

## Как 3DS вписывается

1. Бэкенд создает PaymentIntent и возвращает `client_secret`.
2. Фронт подтверждает платеж (Stripe.js), при необходимости — 3DS challenge.
3. Stripe присылает webhook, и мы фиксируем финальный статус.

## Демо‑сценарии

- Создать бронь.
- Оплатить (тестовая карта без 3DS).
- Оплатить (тестовая карта с 3DS).
- Подтвердить услугу → capture.
- Отменить бронь → cancel.
- Показать ленту webhooks.
