<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Client\Payment\PaymentClient; // Importar o cliente de Pagamento
use MercadoPago\Exceptions\MPApiException;
use Exception;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * Prepara a preferência de pagamento e redireciona para o Mercado Pago.
     */
    public function createPreference(Request $request, Plan $plan)
    {
        try {
            // Configura o Access Token
            MercadoPagoConfig::setAccessToken(env('MP_ACCESS_TOKEN'));

            $client = new PreferenceClient();

            // Calcula o preço total
            $totalPrice = $plan->price_monthly * $plan->duration_in_months;

            // Cria a preferência de pagamento
            $preference = $client->create([
                "items"=> array(
                    array(
                        "title" => $plan->name,
                        "description" => $plan->description . " (Assinatura de " . $plan->duration_in_months . " meses)",
                        "quantity" => 1,
                        "currency_id" => "BRL",
                        "unit_price" => (float) $totalPrice
                    )
                ),
                "payer" => [
                    'name' => Auth::user()->name,
                    'email' => Auth::user()->email,
                ],
                "back_urls" => [
                    'success' => route('payment.success'),
                    'failure' => route('payment.failure'),
                    'pending' => route('payment.pending')
                ],
                // Adiciona um campo para sabermos qual plano e qual utilizador estão a comprar
                "external_reference" => json_encode([
                    'user_id' => Auth::id(),
                    'plan_id' => $plan->id_plan
                ]),
            ]);

            // Redireciona para o checkout
            return redirect()->to($preference->init_point);

        } catch (MPApiException $e) {
            $errorMessage = 'Erro detalhado da API do Mercado Pago: ' . $e->getMessage();
            $responseBody = $e->getApiResponse()->getContent();
            if ($responseBody) {
                $errorDetails = json_decode(json_encode($responseBody), true);
                $errorMessage .= ' | Detalhes: ' . json_encode($errorDetails, JSON_PRETTY_PRINT);
            }
            return redirect()->route('plans.index')->with('erro', $errorMessage);

        } catch (Exception $e) {
            return redirect()->route('plans.index')->with('erro', 'Ocorreu um erro inesperado. Detalhe: ' . $e->getMessage());
        }
    }

    /**
     * Lida com o retorno de sucesso do Mercado Pago com verificação ativa.
     */
    public function success(Request $request)
    {
        try {
            // 1. Configura o Access Token novamente para fazer a consulta
            MercadoPagoConfig::setAccessToken(env('MP_ACCESS_TOKEN'));

            // 2. Usa o ID do pagamento retornado pelo Mercado Pago para obter os detalhes
            $paymentId = $request->get('payment_id');
            $client = new PaymentClient();
            $payment = $client->get($paymentId);

            // 3. Verifica se o pagamento foi aprovado e se a nossa referência externa existe
            if ($payment && $payment->status == 'approved' && $payment->external_reference) {
                $data = json_decode($payment->external_reference, true);

                $user = User::find($data['user_id']);
                $plan = Plan::find($data['plan_id']);

                if ($user && $plan) {
                    // Procura a subscrição existente (trial ou expirada) ou cria uma nova
                    $subscription = $user->subscriptions()->firstOrNew(['id_user' => $user->id]);

                    // Atualiza a subscrição com os dados do plano pago
                    // A linha "$subscription->name = $plan->name;" foi removida para corrigir o erro.
                    $subscription->id_plan = $plan->id_plan;
                    $subscription->status = 'active';
                    // Garante que a data de início seja definida se a subscrição for nova
                    if ($subscription->isDirty() || !$subscription->starts_at) {
                        $subscription->starts_at = Carbon::now();
                    }
                    $subscription->expires_at = Carbon::now()->addMonths($plan->duration_in_months);
                    $subscription->save();

                    return redirect()->route('dashboard')->with('sucesso', 'Pagamento aprovado! A sua assinatura ' . $plan->name . ' está ativa.');
                }
            }

            // Se algo falhar na verificação, redireciona com um erro
            return redirect()->route('plans.index')->with('erro', 'O pagamento foi processado, mas não conseguimos confirmar os detalhes da sua assinatura. Por favor, contacte o suporte.');

        } catch (Exception $e) {
            // Em caso de erro na consulta, redireciona com uma mensagem
            return redirect()->route('plans.index')->with('erro', 'Ocorreu um erro ao verificar o seu pagamento. Por favor, contacte o suporte. Detalhe: ' . $e->getMessage());
        }
    }

    /**
     * Lida com o retorno de falha do Mercado Pago.
     */
    public function failure(Request $request)
    {
        return redirect()->route('plans.index')->with('erro', 'Ocorreu uma falha no pagamento. Por favor, tente novamente.');
    }

     /**
     * Lida com o retorno de pagamento pendente (ex: boleto).
     */
    public function pending(Request $request)
    {
        return redirect()->route('dashboard')->with('aviso', 'O seu pagamento está pendente. Avisaremos assim que for aprovado.');
    }
}

