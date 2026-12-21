<?php
final class SecurityHeadersMiddleware {
 public function before():void {
  header('X-Content-Type-Options: nosniff');
  header('X-Frame-Options: DENY');
  header('Referrer-Policy: strict-origin-when-cross-origin');
  header('Cache-Control: no-store');
 }
}
