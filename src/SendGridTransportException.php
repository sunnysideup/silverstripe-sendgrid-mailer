<?php

namespace UncleCheese\SendGridMailer;

use Exception;
use SendGrid\Response;
use Swift_TransportException;

class SendGridTransportException extends Swift_TransportException
{
    public function __construct(string $message, int $code = 0, ?Exception $previous = null, private readonly ?Response $response = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public function getResponse(): ?Response
    {
        return $this->response;
    }
}
