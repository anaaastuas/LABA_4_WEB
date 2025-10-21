<?php
class ApiClient {
    public function request() {
        // Возвращаем готовые тестовые данные
        return [
            ['name' => 'Web Project', 'html_url' => 'https://github.com/test1'],
            ['name' => 'Data Library', 'html_url' => 'https://github.com/test2'],
            ['name' => 'Mobile App', 'html_url' => 'https://github.com/test3']
        ];
    }
}
?>