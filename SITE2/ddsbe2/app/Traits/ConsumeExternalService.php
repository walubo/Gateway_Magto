<?php

namespace App\Traits;

use GuzzleHttp\Client;

trait ConsumeExternalService
{
    /**
     * Send a request to any service
     * @return string
     */
    public function performRequest($method, $requestUrl, $formParams = [], $headers = [])
    {
        // This creates a new Guzzle client using the Base URI of the Site
        $client = new Client([
            'base_uri' => $this->baseUri,
        ]);

        // This sends the actual GET/POST/PUT/DELETE request
        $response = $client->request($method, $requestUrl, [
            'form_params' => $formParams, 
            'headers' => $headers
        ]);

        // This returns the result as a string (JSON)
        return $response->getBody()->getContents();
    }
}