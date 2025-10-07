<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;


    protected function sortingFiles(array $fileArr, array $arr): string
    {

        $res = [];

        foreach ($fileArr as $file){

            if(is_numeric($file)){

                $res[]= $arr[$file];

            }else{
                $res[]= str_replace('/storage/','', $file);
            }


        }

        return json_encode($res);

    }


}
