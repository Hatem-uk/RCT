<?php
namespace App\Http\Services\Payment;



use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected $merchantKey;
    protected $password;

    public function __construct()
    {
        $this->merchantKey = config('services.edfaa-pay.merchant_key');
        $this->password = config('services.edfaa-pay.password');
    }

    // Function to generate the hash
    private function generateHash($orderId, $orderAmount, $orderCurrency, $orderDescription)
    {
        $toMd5 = strtoupper($orderId . $orderAmount . $orderCurrency . $orderDescription . $this->password);
        $md5Hash = md5($toMd5);
        return sha1($md5Hash);
    }

    // Function to initiate the payment request
    public function initiatePayment($params)
    {
        $client = new Client();

        $hash = $this->generateHash(
            $params['order_id'],
            $params['order_amount'],
            $params['order_currency'],
            $params['order_description']
        );



        // Prepare request options
        $options = [
            'form_params' => array_merge($params, ['action'=>'SALE','hash' => $hash, 'edfa_merchant_id' => $this->merchantKey])
        ];

        try {
            // Sending the request
            $response = $client->post('https://api.edfapay.com/payment/initiate', $options);

            Log::info("getBody:". $response->getBody());
            Log::info("options:". json_encode($options));
            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }
    public function statusPayment($params) {
        $client = new Client();

        $hash = $this->generateHash(
            $params['order_id'],
            $params['order_amount'],
            $params['order_currency'],
            $params['order_description']
        );

        // Prepare request options
        $options = [
            'form_params' => array_merge($params, [
                'action'=>'SALE',
                'hash' => $hash,
                 'edfa_merchant_id' => $this->merchantKey,
                 'merchant_id' => $this->merchantKey
                 ])
        ];

        try {
            // Sending the request
            $response = $client->post('https://api.edfapay.com/payment/status', $options);

            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
