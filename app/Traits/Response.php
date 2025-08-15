<?php

namespace App\Traits;

use function PHPUnit\Framework\isEmpty;

trait Response
{
    public function recordsRes($record)
    {
        if ($record->isEmpty())
            return $this->default();

        return response()->json([
            'status' => true,
            'code' => 200,
            'count' => $record->count() ?? 0,
            'records' => $record
        ]);
    }

    public function recordRes($record)
    {
        if (empty($record))
            return $this->default();

        return response()->json([
            'status' => true,
            'code' => 200,
            'record' => $record
        ]);
    }

    public function successRes($msg = false, $data = array())
    {
        if (!$msg)
            return $this->default();

        $array = [
            'status' => true,
            'code' => 200,
            'msg' => $msg
        ];

        if (!empty($data))
            $array['record'] = $data;

        return response()->json($array);
    }


    public function failRes($msg = false)
    {
        if (!$msg)
            return $this->default();

        return response()->json([
            'status' => false,
            'code' => 403,
            'msg' => $msg
        ]);
    }


    public function validationRes($error)
    {

        if (empty($error))
            return $this->default();

        $msg = [];
        foreach ($error->getMessages() as $field => $messages) {
            foreach ($messages as $message) {
                $msg[] =  [$field => $message];
            }
        }

        return response()->json([
            'status' => false,
            'code' => 400,
            'validation' => $msg
        ]);
    }


    public function unauthorizedRes($msg = false)
    {

        if (!$msg)
            return $this->default();

        return response()->json([
            'status' => false,
            'code' => 401,
            'msg' => $msg
        ]);
    }

    public function notFoundRes()
    {

        return response()->json([
            'status' => false,
            'code' => 404,
            'msg' => 'Not Found.'
        ]);
    }

    public function default()
    {

        return response()->json([
            'status' => false,
            'code' => 428,
            'msg' => 'Parameter is missing.'
        ]);
    }
}
