<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF;
use App\Helper\MyFuncs;
use App\Helper\SelectBox;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StuAppApiController extends Controller
{
    protected $e_controller = "StuAppApiController";

    public function verify_school_code($code)
    {
        $school_code = $code;

        $f_school_code = MyFuncs::removeSpacialChr($school_code);
        if($f_school_code != $school_code){
            return response()->json(['success' => false, 'message' => 'Invalid Credentials'], 404);
        }
        $query = "SELECT `url` FROM `admin_school_information` WHERE `code` = '$school_code' LIMIT 1;";
        
        $rs_fetch = DB::select($query);

        if(count($rs_fetch) == 0){
            return response()->json(['success' => false, 'message' => 'Invalid Credentials'], 404);
        }

        return response()->json(['success' => true, 'sch_url' => $rs_fetch[0]->url]);
    }

}
