<?php
class Auth {
    // API key
    private $api_key = "your_secret_api_key_here";
    
    // Validate API key
    public function validateToken() {
        // Get headers
        $headers = getallheaders();
        
        // Check if Authorization header exists
        if(isset($headers['Authorization'])) {
            $authHeader = $headers['Authorization'];
            
            // Extract the token
            if(preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
                $token = $matches[1];
                
                // Validate token
                if($token === $this->api_key) {
                    return true;
                }
            }
        }
        
        return false;
    }
    
    // Get API key (for demonstration purposes)
    public function getApiKey() {
        return $this->api_key;
    }
}
?>