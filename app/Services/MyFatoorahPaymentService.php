<?php

namespace App\Services;

use App\Interfaces\PaymentGatewayInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MyFatoorahPaymentService extends BasePaymentService implements PaymentGatewayInterface
{
    /**
     * Create a new class instance.
     */
    protected $api_key;
    public function __construct()
    {
        $this->base_url = env("MYFATOORAH_BASE_URL");
        $this->api_key = env("MYFATOORAH_API_KEY");
        $this->header = [
            'accept' => 'application/json',
            "Content-Type" => "application/json",
            "Authorization" => "Bearer " . $this->api_key,
        ];
    }

    public function sendPayment(Request $request): array
    {
        $data = $request->all();
        $data['NotificationOption']="LNK";
        $data['Language']="en";
        $data['CallBackUrl']=$request->getSchemeAndHttpHost().'/api/payment/callback';
        $response = $this->buildRequest('POST', '/v2/SendPayment', $data);
        //handel payment response data and return it
        if($response->getData(true)['success']){
            return ['success' => true,'url' => $response->getData(true)['data']['Data']['InvoiceURL']];
        }
        return ['success' => false,'url'=>route('payment.failed')];
    }

    public function callBack(Request $request): bool
    {
        $paymentId= $request->input('paymentId');
        if (!$paymentId || !ctype_alnum($paymentId)) {
            return false;
        }
        $data=[
            'KeyType' => 'paymentId',
            'Key' => $paymentId,
        ];
        $response=$this->buildRequest('POST', '/v2/GetPaymentStatus', $data);
        $response_data=$response->getData(true);

        Storage::put('myfatoorah_response.json',json_encode([
            'myfatoorah_callback_response'=>$request->all(),
            'myfatoorah_response_status'=>$response_data
        ]));

        return ($response_data['data']['Data']['InvoiceStatus'] ?? null) === 'Paid';

    }

}
