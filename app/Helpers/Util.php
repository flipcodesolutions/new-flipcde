<?php

namespace App\Helpers;

class Util
{
    public static function assetVersion(string $path): string
    {
        $full = public_path($path);

        return file_exists($full) ? (string) filemtime($full) : '1';
    }

    public static function getSuccessResponse($message = null, $data)
    {
        return response()->json([
            'status' => true,
            'message' => $message ?: "Data fetched successfully",
            'data' => $data
        ], 200);
    }
    public static function getPostSuccessResponse($message = null, $data)
    {
        return response()->json([
            'status' => true,
            'message' => $message ?: "Data created successfully",
            'data' => $data
        ], 201);
    }
    public static function getErrorMessage($message)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
        ], 200);
    }
    public static function getDeleteMessage($message)
    {
        return response()->json([
            "status" => true,
            "message" => $message ?: "Data deleted sucessfully"
        ], 200);
    }
}
