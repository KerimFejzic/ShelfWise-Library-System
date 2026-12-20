<?php
class ValidationException extends RuntimeException { public function __construct(string $message){parent::__construct($message,400);} }
class NotFoundException extends RuntimeException { public function __construct(string $message){parent::__construct($message,404);} }
class ExternalApiException extends RuntimeException { public function __construct(string $message){parent::__construct($message,502);} }
class UnauthorizedException extends RuntimeException { public function __construct(string $message='Authentication required.'){parent::__construct($message,401);} }
class ForbiddenException extends RuntimeException { public function __construct(string $message='You do not have permission to do this.'){parent::__construct($message,403);} }
