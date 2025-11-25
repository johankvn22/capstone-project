<?php

namespace App\Helper;

trait FrontendHelper
{
    public function clearSuccessMessage()
    {
        session()->forget('success');
    }
    public function clearErrorMessage()
    {
        session()->forget('error');
    }
}

?>