<?php
namespace Src\Controllers; use Src\Helpers\Response;
class VersionController {public static function show()
    {
        $data = [
            'version' => 'v1.0.0',
            'status' => 'stable',
            'message' => 'API is running smoothly 🚀'
        ];
        Response::json($data);
    }
}
