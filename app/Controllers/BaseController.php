<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $helpers = ['url', 'form'];

    /**
     * @param CLIRequest|IncomingRequest $request
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Wajib login untuk semua halaman kecuali auth
        $uri = service('uri');
        $seg1 = $uri->getSegment(1) ?? '';
        $public = ['login', 'register'];

        if (! in_array($seg1, $public, true) && ! session()->get('user_id')) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu.');
            redirect()->to(base_url('login'))->send();
            exit;
        }
    }
}
