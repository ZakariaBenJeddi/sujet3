<?php

namespace App\Http\Controllers;

abstract class HrController extends Controller
{
    public function callAction($method, $parameters)
    {
        $this->authorize('manage-hr');

        return $this->{$method}(...array_values($parameters));
    }
}
