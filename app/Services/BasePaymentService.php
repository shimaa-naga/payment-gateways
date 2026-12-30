<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class BasePaymentService
{
    /**
     * Create a new class instance.
     */
    protected  $base_url;
    protected array $header;

    /**
     * Send an HTTP request to the payment gateway and return a standardized JSON response.
     *
     * Automatically skips SSL certificate verification when running in the local environment.
     *
     * @param  string  $method  The HTTP request method (e.g., 'GET', 'POST', 'PUT').
     * @param  string  $url     The relative endpoint URI to append to the base URL.
     * @param  array|null  $data  The request payload data (optional).
     * @param  string  $type    The payload body format ('json' or 'form_params').
     * @return \Illuminate\Http\JsonResponse
     */

    protected function buildRequest($method, $url, $data = null,$type='json'): \Illuminate\Http\JsonResponse
    {

        try {
            /** work  at production
            $response = Http::withHeaders($this->header)->send($method, $this->base_url . $url, [
            $type => $data
            ]);**/
            //type ? json || form_params
            $response = Http::withHeaders($this->header);
            /*** check for local to use  withoutVerifying() to skip ssl certificate **/
            if (app()->isLocal()) {
                $response->withoutVerifying();
            }

            $response = $response->send($method, $this->base_url . $url, [
                $type => $data
            ]);

            return response()->json([
                'success' => $response->successful(),
                'status' => $response->status(),
                'data' => $response->json(),
            ], $response->status());
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'status' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
