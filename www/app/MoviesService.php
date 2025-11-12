<?php

namespace App;

use App\Helpers\ClientFactory;
use Exception;

class MoviesService
{
    private $client;

    public function __construct()
    {
        $this->client = ClientFactory::make('http://elasticsearch:9200/');
    }

    public function testConnection()
    {
        try {
            $response = $this->client->get('/');
            return "✅ Подключение к Elasticsearch успешно!";
        } catch (Exception $e) {
            return "❌ Ошибка подключения: " . $e->getMessage();
        }
    }

    public function demoFunction()
    {
        return "🎬 Система управления фильмами готова!\n";
    }
}