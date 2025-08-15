<?php

namespace Webkul\AsaasApi\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Webkul\Sales\Repositories\OrderRepository;
use Webkul\Asaas\Payment\Asaas;

class AsaasController extends Controller
{
    public function __construct(
        protected OrderRepository $orderRepository,
        protected Asaas $asaasPayment
    ) {}

    /**
     * Process payment and return invoice URL
     */
    public function redirect(Request $request): JsonResponse
    {
        try {
            // Validar entrada
            $request->validate([
                'order_id' => 'required|integer|exists:orders,id'
            ]);

            $orderId = $request->input('order_id');
            $order = $this->orderRepository->findOrFail($orderId);

            // Verificar se o pedido pode ser processado
            if ($order->status !== 'pending') {
                return response()->json([
                    'error' => 'Order cannot be processed',
                    'message' => 'Order status must be pending'
                ], 400);
            }

            // Processar pagamento
            $invoiceUrl = $this->asaasPayment->processPayment($order);

            return response()->json([
                'success' => true,
                'invoice_url' => $invoiceUrl,
                'order_id' => $orderId
            ]);
        } catch (Exception $e) {
            Log::error('Asaas Payment Error: ' . $e->getMessage(), [
                'order_id' => $request->input('order_id'),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Payment processing failed',
                'message' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Handle Asaas webhook/IPN
     */
    public function ipn(Request $request): JsonResponse
    {
        try {
            $payload = $request->all();

            // Log do webhook recebido
            Log::info('Asaas Webhook Received', $payload);

            // Validar se tem os dados mínimos
            if (empty($payload['event']) || empty($payload['payment'])) {
                Log::warning('Invalid webhook payload', $payload);

                return response()->json([
                    'error' => 'Invalid payload'
                ], 400);
            }

            // Processar webhook
            $result = $this->asaasPayment->handleWebhook($payload);

            Log::info('Webhook processed successfully', [
                'event' => $payload['event'],
                'payment_id' => $payload['payment']['id'] ?? null,
                'result' => $result
            ]);

            return response()->json([
                'status' => 'ok',
                'processed' => true
            ]);
        } catch (Exception $e) {
            Log::error('Webhook processing error: ' . $e->getMessage(), [
                'payload' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            // Retornar 200 para evitar reenvio do Asaas
            return response()->json([
                'status' => 'error',
                'message' => 'Processing failed'
            ], 200);
        }
    }

    /**
     * Get payment status (bonus endpoint)
     */
    public function status(Request $request, $paymentId): JsonResponse
    {
        try {
            $status = $this->asaasPayment->getPaymentStatus($paymentId);

            return response()->json([
                'payment_id' => $paymentId,
                'status' => $status
            ]);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Status check failed',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
