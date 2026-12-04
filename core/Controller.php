<?php
class Controller
{
    public $session;
    public $load;

    public function __construct()
    {
        $this->session = new Session();
        $this->load = new class {
            public function view($viewName, $data = [])
            {
                if (!empty($data)) extract($data, EXTR_SKIP);
                include dirname(__DIR__) . '/view/' . $viewName . '.php';
            }
            public function model($modelName)
            {
                require_once dirname(__DIR__) . '/model/' . $modelName . '.php';
                $modelName = basename($modelName);
                return new $modelName();
            }

            public function post($key = null)
            {
                if ($key === null) {
                    return $_POST;
                }
                return $_POST[$key] ?? null;
            }

            public function get($key = null)
            {
                if ($key === null) {
                    return $_GET;
                }
                return $_GET[$key] ?? null;
            }
        };
    }

    // Pengendalian akses: halaman admin hanya untuk admin yang sudah login.
    protected function cek_login()
    {
        if (empty($this->session->userdata('emailuser'))) {
            $this->session->set_flashdata('pesan', 'Silahkan login terlebih dahulu.');
            redirect('Login_C/index');
        }
    }

    protected function nama_user()
    {
        return explode('@', (string) $this->session->userdata('emailuser'))[0];
    }
}
