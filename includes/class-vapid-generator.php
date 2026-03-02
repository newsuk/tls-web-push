<?php
/**
 * VAPID Key Generator
 * Generates VAPID keys directly in WordPress
 */

if (!defined('ABSPATH')) {
    exit;
}

class TLS_Web_Push_VAPID_Generator {
    
    /**
     * Generate VAPID key pair
     * Returns array with 'publicKey' and 'privateKey'
     */
    public static function generate_keys() {
        if (!function_exists('openssl_pkey_new')) {
            return new WP_Error('openssl_missing', 'OpenSSL extension is required');
        }
        
        // Generate EC key pair using prime256v1 curve (same as P-256)
        $key_config = array(
            "curve_name" => "prime256v1",
            "private_key_type" => OPENSSL_KEYTYPE_EC,
        );
        
        $key_resource = openssl_pkey_new($key_config);
        
        if (!$key_resource) {
            return new WP_Error('key_generation_failed', 'Failed to generate EC key');
        }
        
        // Export private key
        openssl_pkey_export($key_resource, $private_key_pem);
        
        // Get public key details
        $key_details = openssl_pkey_get_details($key_resource);
        
        if (!isset($key_details['ec'])) {
            return new WP_Error('ec_key_missing', 'EC key details not found');
        }
        
        // Extract the public key (uncompressed format: 0x04 + X + Y coordinates)
        $public_key_binary = $key_details['key'];
        
        // Base64url encode public key
        $public_key = self::base64url_encode($public_key_binary);
        
        // Extract private key from PEM
        $private_key = self::extract_private_key_from_pem($private_key_pem);
        
        return array(
            'publicKey' => $public_key,
            'privateKey' => $private_key
        );
    }
    
    /**
     * Base64url encode (RFC 4648)
     */
    private static function base64url_encode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    /**
     * Extract private key from PEM format
     */
    private static function extract_private_key_from_pem($pem) {
        // Remove PEM headers and newlines
        $pem = str_replace(array(
            "-----BEGIN EC PRIVATE KEY-----",
            "-----END EC PRIVATE KEY-----",
            "-----BEGIN PRIVATE KEY-----",
            "-----END PRIVATE KEY-----",
            "\n",
            "\r"
        ), '', $pem);
        
        // Decode base64
        $der = base64_decode($pem);
        
        // Parse DER to extract the private key bytes
        // This is a simplified extraction - for EC keys, the private key is typically at a specific offset
        // For a more robust solution, you'd use a full ASN.1 parser
        
        // For prime256v1, the private key is 32 bytes
        // Look for the OCTET STRING containing it
        $private_key_hex = bin2hex($der);
        
        // Find the 32-byte private key (64 hex characters)
        // It's usually after the curve OID
        preg_match('/042104([0-9a-f]{64})/i', $private_key_hex, $matches);
        
        if (!isset($matches[1])) {
            // Try alternative pattern
            preg_match('/0420([0-9a-f]{64})/i', $private_key_hex, $matches);
        }
        
        if (isset($matches[1])) {
            $private_key_binary = hex2bin($matches[1]);
            return self::base64url_encode($private_key_binary);
        }
        
        // Fallback: return the full PEM base64url encoded
        return self::base64url_encode($der);
    }
}
