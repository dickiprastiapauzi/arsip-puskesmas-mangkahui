<?php
class Controller
{
    public function model($model)
    {
        require "../app/models/$model.php";
        return new $model;
    }


    protected function view($view, $data = [])
    {
        extract($data);

        // PATH ABSOLUT (AMAN)
        $content = dirname(__DIR__) . '/app/views/' . $view . '.php';

        require dirname(__DIR__) . '/app/views/layout/app.php';
    }


    protected function base_url($url = '')
    {
        return "http://localhost/puskesmas_arsip/public/" . $url;
    }

    // protected function base_url($url = '')
    // {
    //     return "http://" . $_SERVER['HTTP_HOST'] . "/puskesmas_arsip/public/" . $url;
    // }
}
