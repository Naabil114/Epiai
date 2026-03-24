<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class BaseApiController extends Controller
{
    protected function success($data = null, $message = 'Success', $code = 200)
    {

        if ($data instanceof \Illuminate\Http\Resources\Json\ResourceCollection) {
            $collectionData = $data->resource;

            $pagination = [
                'current_page' => $collectionData->currentPage(),
                'per_page' => $collectionData->perPage(),
                'total_pages' => $collectionData->lastPage(),
                'total_records' => $collectionData->total(),
            ];

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $data->collection,
                'pagination' => $pagination,
            ], $code);
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    protected function error($message = 'Error', $code = 400, $errors = null)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $code);
    }
}