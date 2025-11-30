<?php 

namespace App\Service;

class TokenService {

    private string $token = 'no-token';

    public function getToken()  { return $this->token; }

    public function setToken(string $token) { $this->token = $token; }
}