<?php

use Illuminate\Support\Facades\Crypt;

if (!function_exists('backWithError')) {
    function backWithError(\Throwable $th)
    {
        if (env('APP_DEBUG') == true)
            $message = $th->getMessage();
        else
            $message = __("core::message.error_occured");
        return back()->with("error", $message);
    }
}

if (!function_exists('encryptValue')) {
    function encryptValue($value, $fieldName)
    {
        $fieldName = str_replace('[]', '', $fieldName);
        $encryptedValue = Crypt::encryptString($value);
        $encryptedFields = session()->get('encrypted_fields') ?? [];
        if (!in_array($fieldName, $encryptedFields)) {
            $encryptedFields[] = $fieldName;
            session()->put('encrypted_fields', $encryptedFields);
        }

        return $encryptedValue;
    }
}
