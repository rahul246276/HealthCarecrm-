<?php

namespace App\Core;

class Controller
{
    protected Request $request;
    protected Response $response;

    public function setRequest(Request $request): void
    {
        $this->request = $request;
    }

    public function setResponse(Response $response): void
    {
        $this->response = $response;
    }

    protected function view(string $view, array $data = []): void
    {
        (new View())->render($view, $data);
    }

    protected function redirect(string $to): void
    {
        $this->response->redirect($to);
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'][$type][] = $message;
    }
}

