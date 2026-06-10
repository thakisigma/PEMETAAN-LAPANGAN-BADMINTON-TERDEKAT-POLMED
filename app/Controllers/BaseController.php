<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\SupabaseClient;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    // HAPUS baris: protected IncomingRequest|CLIRequest $request;
    // karena sudah ada di parent class Controller CI4

    protected $validation;
    protected SupabaseClient $supabase;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->validation = \Config\Services::validation();
        $this->supabase   = new SupabaseClient();
    }
}