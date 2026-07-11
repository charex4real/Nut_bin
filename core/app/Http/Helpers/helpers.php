<?php

use Carbon\Carbon;
use App\Lib\Captcha;
use App\Models\Plan;
use App\Models\User;
use App\Models\Order;
use App\Models\Pupgrade;
use App\Models\Matrix;
use App\Models\BvLog;
use App\Models\Sorder;
use App\Models\Product;
use App\Models\PvLog;
use App\Notify\Notify;
use App\Lib\ClientInfo;
use App\Lib\CurlRequest;
use App\Models\Stockist;
use App\Lib\FileManager;
use App\Models\Frontend;
use App\Constants\Status;
use App\Models\Extension;
use App\Models\UserExtra;
use Illuminate\Support\Str;
use App\Models\GeneralSetting;
use App\Models\Stockist_store;
use App\Models\Stockist_store_record;
use Laramin\Utility\VugiChugi;
use App\Lib\GoogleAuthenticator;
use App\Models\Transaction;
use App\Models\Stransaction;
use Illuminate\Support\Facades\Cache;

 
// return stockist

function checkIfStockistIsActive($user_id){

    $stockist = Stockist::where('user_id', $user_id)->where('is_active', 1)->first();

    if($stockist){
           return true;
    }
      return false;
}

function getStockistId($user_id){

    $stockist = Stockist::where('user_id', $user_id)->first();

        if($stockist){
           return $stockist->id;
        }
      return false;
}

function returnStockist_store($id){

    $stockist_store = Stockist_store::where('user_id', auth()->id())->where('product_id', $id)->first();

        if($stockist_store){
           return $stockist_store;
        }
      return false;
}
function getProctuctName($id){

    $product = Product::find($id);

    if($product){
           return $product->name;
    }
    return false;
}

function stockistPurchase_commission(User $user, $details, $amount, $percentage, $trx, $remark)
{   
    $amount_value = ($amount * ($percentage / 100));

    $user->balance            += $amount_value;
    $user->save();

    $transaction               = new Transaction();
    $transaction->user_id      = $user->id;
    $transaction->amount       = $amount_value;
    $transaction->charge       = 0;
    $transaction->trx_type     = '+';
    $transaction->details      = $details;
    $transaction->remark       = $remark;
    $transaction->trx          = $trx;
  
    $transaction->post_balance = $user->balance;
    $transaction->save();

}

function stockistActivation_commission(User $user, $store_type, $trx)
{   
    if ($store_type == 3) {
        $store= "Mega";
         $amount = (10000000 * 5) / 100;  

    }elseif($store_type == 2){
        $store= "Service center";
       $amount = (5000000 * 5) / 100;

    }else{
        $store= "Mini Store";
        $amount = (2500000 * 5) / 100;    
    }

    $details = " Stockist activation bonus received from activating ".$store;

    $user->balance            += $amount;
    $user->save();

    $transaction               = new Transaction();
    $transaction->user_id      = $user->id;
    $transaction->amount       = $amount;
    $transaction->charge       = 0;
    $transaction->trx_type     = '+';
    $transaction->details      = $details;
    $transaction->remark       = 'stockist_activation_commission';
    $transaction->trx          = $trx;
   
    $transaction->post_balance = $user->balance;
    $transaction->save();


    if ($user->ref_by) {
        $user_ref = User::find($user->ref_by);
        if ($user_ref) {
            $detailss = "Bonus gotten from your child activating  Stockist under: ".$store;
            $user_ref->balance            += $amount;
            $user_ref->save();

            $transaction               = new Transaction();
            $transaction->user_id      = $user_ref->id;
            $transaction->amount       = $amount;
            $transaction->charge       = 0;
            $transaction->trx_type     = '+';
            $transaction->details      = $detailss;
            $transaction->remark       = 'stockist_activation_commission';
            $transaction->trx          = $trx;
          
            $transaction->post_balance = $user_ref->balance;
            $transaction->save();
        }
    }

}



function returnStockist($id = null)
{   
    $stock = null;
    if ($id == null) {
        $stock = Stockist::all();
    }elseif($id){
        $stock = Stockist::where('user_id', $id)->first();
    }
    return $stock;
}

function returnStockistOrder($id = null)
{   

    $order = null;
    if ($id == null) {
        // code...
        $order = Sorder::all();
    }elseif($id){
        $order = Sorder::where('user_id', $id)->get();
    }
    return $order;
}

function systemDetails()
{
    $system['name']          = 'binaryecom';
    $system['version']       = '2.0';
    $system['build_version'] = '5.0.9';
    return $system;
}

function slug($string)
{
    return Str::slug($string);
}

function verificationCode($length)
{
    if ($length == 0) return 0;
    $min = pow(10, $length - 1);
    $max = (int) ($min - 1) . '9';
    return random_int($min, $max);
}

function getNumber($length = 8)
{
    $characters       = '1234567890';
    $charactersLength = strlen($characters);
    $randomString     = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}


function activeTemplate($asset = false)
{
    $template = session('template') ?? gs('active_template');
    if ($asset) return 'assets/templates/' . $template . '/';
    return 'templates.' . $template . '.';
}

function activeTemplateName()
{
    $template = session('template') ?? gs('active_template');
    return $template;
}

function siteLogo($type = null)
{
    $name = $type ? "/logo_$type.png" : '/logo.png';
    return getImage(getFilePath('logoIcon') . $name);
}

function siteFavicon()
{
    return getImage(getFilePath('logoIcon') . '/favicon.png');
}

function loadReCaptcha()
{
    return Captcha::reCaptcha();
}

function loadCustomCaptcha($width = '100%', $height = 46, $bgColor = '#003')
{
    return Captcha::customCaptcha($width, $height, $bgColor);
}

function verifyCaptcha()
{
    return Captcha::verify();
}

function loadExtension($key)
{
    $extension = Extension::where('act', $key)->where('status', Status::ENABLE)->first();
    return $extension ? $extension->generateScript(): '';
}

function getTrx($length = 12)
{
    $characters       = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ123456789';
    $charactersLength = strlen($characters);
    $randomString     = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function getAmount($amount, $length = 2)
{
    $amount = round($amount ?? 0, $length);
    return $amount + 0;
}

function showAmount($amount, $decimal = 2, $separate = true, $exceptZeros = false, $currencyFormat = true)
{
    $separator = '';
    if ($separate) {
        $separator = ',';
    }
    $printAmount = number_format($amount, $decimal, '.', $separator);
    if ($exceptZeros) {
        $exp = explode('.', $printAmount);
        if ($exp[1] * 1 == 0) {
            $printAmount = $exp[0];
        } else {
            $printAmount = rtrim($printAmount, '0');
        }
    }
    if ($currencyFormat) {
        if (gs('currency_format') == Status::CUR_BOTH) {
            return gs('cur_sym') . $printAmount;
            //return gs('cur_sym') . $printAmount . ' ' . __(gs('cur_text'));
        } elseif (gs('currency_format') == Status::CUR_TEXT) {
            return $printAmount . ' ' . __(gs('cur_text'));
        } else {
            return gs('cur_sym') . $printAmount;
        }
    }
    return $printAmount;
}


function removeElement($array, $value)
{
    return array_diff($array, (is_array($value) ? $value : array($value)));
}

function cryptoQR($wallet)
{
    return "https://api.qrserver.com/v1/create-qr-code/?data=$wallet&size=300x300&ecc=m";
}

function keyToTitle($text)
{
    return ucfirst(preg_replace("/[^A-Za-z0-9 ]/", ' ', $text));
}


function titleToKey($text)
{
    return strtolower(str_replace(' ', '_', $text));
}


function strLimit($title = null, $length = 10)
{
    return Str::limit($title, $length);
}


function getIpInfo()
{
    $ipInfo = ClientInfo::ipInfo();
    return $ipInfo;
}


function osBrowser()
{
    $osBrowser = ClientInfo::osBrowser();
    return $osBrowser;
}


function getTemplates()
{
    $param['purchasecode'] = env("PURCHASECODE");
    $param['website']      = @$_SERVER['HTTP_HOST'] . @$_SERVER['REQUEST_URI'] . ' - ' . env("APP_URL");
    $url                   = VugiChugi::gttmp() . systemDetails()['name'];
    $response              = CurlRequest::curlPostContent($url, $param);
    if ($response) {
        return $response;
    } else {
        return null;
    }
}


function getPageSections($arr = false)
{
    $jsonUrl  = resource_path('views/') . str_replace('.', '/', activeTemplate()) . 'sections.json';
    $sections = json_decode(file_get_contents($jsonUrl));
    if ($arr) {
        $sections = json_decode(file_get_contents($jsonUrl), true);
        ksort($sections);
    }
    return $sections;
}


function getImage($image, $size = null, $defaultUser = false)
{
    $clean = '';
    if (file_exists($image) && is_file($image)) {
        return asset($image) . $clean;
    }
    if ($defaultUser) {
        return asset('assets/images/default-user.png');
    }
    if ($size) {
        return route('placeholder.image', $size);
    }
    return asset('assets/images/default.png');
}


function notify($user, $templateName, $shortCodes = null, $sendVia = null, $createLog = true, $pushImage = null)
{
    $globalShortCodes = [
        'site_name'       => gs('site_name'),
        'site_currency'   => gs('cur_text'),
        'currency_symbol' => gs('cur_sym'),
    ];

    if (gettype($user) == 'array') {
        $user = (object) $user;
    }

    $shortCodes = array_merge($shortCodes ?? [], $globalShortCodes);

    $notify               = new Notify($sendVia);
    $notify->templateName = $templateName;
    $notify->shortCodes   = $shortCodes;
    $notify->user         = $user;
    $notify->createLog    = $createLog;
    $notify->pushImage    = $pushImage;
    $notify->userColumn   = isset($user->id) ? $user->getForeignKey() : 'user_id';
    $notify->send();
}

function getPaginate($paginate = null)
{
    if (!$paginate) {
        $paginate = gs('paginate_number');
    }
    return $paginate;
}

function paginateLinks($data)
{
    return $data->appends(request()->all())->links();
}


function menuActive($routeName, $type = null, $param = null)
{
    if     ($type == 3) $class = 'side-menu--open';
    elseif ($type == 2) $class = 'sidebar-submenu__open';
    else   $class              = 'active';

    if (is_array($routeName)) {
        foreach ($routeName as $key => $value) {
            if (request()->routeIs($value)) return $class;
        }
    } elseif (request()->routeIs($routeName)) {
        if ($param) {
            $routeParam = array_values(@request()->route()->parameters ?? []);
            if (strtolower(@$routeParam[0]) == strtolower($param)) return $class;
            else return;
        }
        return $class;
    }
}


function fileUploader($file, $location, $size = null, $old = null, $thumb = null, $filename = null)
{
    $fileManager           = new FileManager($file);
    $fileManager->path     = $location;
    $fileManager->size     = $size;
    $fileManager->old      = $old;
    $fileManager->thumb    = $thumb;
    $fileManager->filename = $filename;
    $fileManager->upload();
    return $fileManager->filename;
}

function fileManager()
{
    return new FileManager();
}

function getFilePath($key)
{
    return fileManager()->$key()->path;
}

function getFileSize($key)
{
    return fileManager()->$key()->size;
}

function getThumbSize($key)
{
    return fileManager()->$key()->thumb;
}

function getFileExt($key)
{
    return fileManager()->$key()->extensions;
}

function diffForHumans($date)
{
    $lang = session()->get('lang');
    Carbon::setlocale($lang);
    return Carbon::parse($date)->diffForHumans();
}


function showDateTime($date, $format = 'Y-m-d h:i A')
{
    if (!$date) {
        return '-';
    }
    $lang = session()->get('lang');
    Carbon::setlocale($lang ?? 'en');

    return Carbon::parse($date)->translatedFormat($format);
}


function getContent($dataKeys, $singleQuery = false, $limit = null, $orderById = false)
{

    $templateName = activeTemplateName();
    if ($singleQuery) {
        $content = Frontend::where('tempname', $templateName)->where('data_keys', $dataKeys)->orderBy('id', 'desc')->first();
    } else {
        $article = Frontend::where('tempname', $templateName);
        $article->when($limit != null, function ($q) use ($limit) {
            return $q->limit($limit);
        });
        if ($orderById) {
            $content = $article->where('data_keys', $dataKeys)->orderBy('id')->get();
        } else {
            $content = $article->where('data_keys', $dataKeys)->orderBy('id', 'desc')->get();
        }
    }
    return $content;
}

function verifyG2fa($user, $code, $secret = null)
{
    $authenticator = new GoogleAuthenticator();
    if (!$secret) {
        $secret = $user->tsc;
    }
    $oneCode  = $authenticator->getCode($secret);
    $userCode = $code;
    if ($oneCode == $userCode) {
        $user->tv = Status::YES;
        $user->save();
        return true;
    } else {
        return false;
    }
}


function urlPath($routeName, $routeParam = null)
{
    if ($routeParam == null) {
        $url = route($routeName);
    } else {
        $url = route($routeName, $routeParam);
    }
    $basePath = route('home');
    $path     = str_replace($basePath, '', $url);
    return $path;
}


function showMobileNumber($number)
{
    $length = strlen($number);
    return substr_replace($number, '***', 2, $length - 4);
}

function showEmailAddress($email)
{
    $endPosition = strpos($email, '@') - 1;
    return substr_replace($email, '***', 1, $endPosition);
}


function getRealIP()
{
    $ip = $_SERVER["REMOTE_ADDR"];
      //Deep detect ip
    if (filter_var(@$_SERVER['HTTP_FORWARDED'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED'];
    }
    if (filter_var(@$_SERVER['HTTP_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED_FOR'];
    }
    if (filter_var(@$_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    if (filter_var(@$_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    if (filter_var(@$_SERVER['HTTP_X_REAL_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_REAL_IP'];
    }
    if (filter_var(@$_SERVER['HTTP_CF_CONNECTING_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    if ($ip == '::1') {
        $ip = '127.0.0.1';
    }

    return $ip;
}


function appendQuery($key, $value)
{
    return request()->fullUrlWithQuery([$key => $value]);
}

function dateSort($a, $b)
{
    return strtotime($a) - strtotime($b);
}

function dateSorting($arr)
{
    usort($arr, "dateSort");
    return $arr;
}

function gs($key = null)
{
    $general = Cache::get('GeneralSetting');
    if (!$general) {
        $general = GeneralSetting::first();
        Cache::put('GeneralSetting', $general);
    }
    if ($key) return @$general->$key;
    return $general;
}
function isImage($string)
{
    $allowedExtensions = array('jpg', 'jpeg', 'png', 'gif');
    $fileExtension     = pathinfo($string, PATHINFO_EXTENSION);
    if (in_array($fileExtension, $allowedExtensions)) {
        return true;
    } else {
        return false;
    }
}

function isHtml($string)
{
    if (preg_match('/<.*?>/', $string)) {
        return true;
    } else {
        return false;
    }
}


function convertToReadableSize($size)
{
    preg_match('/^(\d+)([KMG])$/', $size, $matches);
    $size = (int)$matches[1];
    $unit = $matches[2];

    if ($unit == 'G') {
        return $size . 'GB';
    }

    if ($unit == 'M') {
        return $size . 'MB';
    }

    if ($unit == 'K') {
        return $size . 'KB';
    }

    return $size . $unit;
}


function frontendImage($sectionName, $image, $size = null, $seo = false)
{
    if ($seo) {
        return getImage('assets/images/frontend/' . $sectionName . '/seo/' . $image, $size);
    }
    return getImage('assets/images/frontend/' . $sectionName . '/' . $image, $size);
}


function shortDescription($string, $length = 120)
{
    return Illuminate\Support\Str::limit($string, $length);
}

function updateBV($id, $bv, $details)
{
    while ($id != "" || $id != "0") {
        // check if user exist else break from the while loop
        if (isUserExists($id)) {
            $posId = getPositionId($id);
            if ($posId == "0") {
                break;
            }
            $posUser = User::find($posId);
            if ($posUser->plan_id) { 
                $position       = getPositionLocation($id); 
                $extra          = UserExtra::where('user_id', $posId)->first();
                $bvLog          = new BvLog();
                $bvLog->user_id = $posId;

                if ($position == 1) {
                    $extra->bv_left  += $bv;
                    $bvLog->position  = '1';
                } else {
                    $extra->bv_right += $bv;
                    $bvLog->position  = '2';
                }
                $extra->save();
                $bvLog->amount   = $bv;
                $bvLog->trx_type = '+';
                $bvLog->details  = $details;
                $bvLog->save();
            }
            $id = $posId;
        } else {
            break;
        }
    }
}
function updatePV(User $user, Plan $plan, $details){
    $user_id = $user->id;
    $pv = $plan->pv;
    while ($user_id != "" || $user_id != "0") {
        // check if user exist else break from the while loop
        if (isUserExists($user_id)) {
            // PosID serve as parent.
            $posId = getPositionId($user_id);
            if ($posId == "0") {
                break;
            }

            $posUser = User::find($posId);
            if ($posUser->plan_id) { 

                // check if the user position is left or right. where use this function cause we cannot asertain which user is this.
                $position       = getPositionLocation($user_id); 
                $extra          = UserExtra::where('user_id', $posId)->first();

                $pvLog          = new PvLog();
                $pvLog->user_id = $posId;

                if ($position == 1) {
                    $extra->pv_left  += $pv;
                    $pvLog->position  = '1';
                } else {
                    $extra->pv_right += $pv;
                    $pvLog->position  = '2';
                }
                $extra->save();
                $pvLog->amount   = $pv;
                $pvLog->trx_type = '+';
                $pvLog->details  = $details;
                $pvLog->save();
            }
            $user_id = $posId;
        } else {
            break;
        }
    }
}
 
function isUserExists($id)
{
    $user = User::find($id);
    if ($user) {
        return true;
    } else {
        return false;
    }
}

function getPositionId($id)
{
    $user = User::find($id);

    if ($user) {
        return $user->pos_id;
    } else {
        return 0;
    }
}

function getPositionLocation($id)
{
    $user = User::find($id);
    if ($user) {
        return $user->position;
    } else {
        return 0;
    }
}
 
function getPosition($parentid, $position)
{ 
    $childid = getTreeChildId($parentid, $position);

    if ($childid != "-1") {
        $id = $childid;
    } else {
        $id = $parentid;
    }
    while ($id != "" || $id != "0") {
        if (isUserExists($id)) {
            $nextchildid = getTreeChildId($id, $position);
            if ($nextchildid == "-1") {
                break;
            } else {
                $id = $nextchildid;
            }
        } else break;
    }

    $res['pos_id']   = $id;
    $res['position'] = $position;
    return $res;
}

function getTreeChildId($parentid, $position)
{
    $cou = User::where('pos_id', $parentid)->where('position', $position)->count();
    $cid = User::where('pos_id', $parentid)->where('position', $position)->first();
    if ($cou == 1) {
        return $cid->id;
    } else {
        return -1;
    }
}

function mlmPositions()
{
    return array(
        '1' => 'Left',
        '2' => 'Right',
    );
}

function updateFreeCount($id)
{
    while ($id != "" || $id != "0") {
        if (isUserExists($id)) {
            $posid = getPositionId($id);
            if ($posid == "0") {
                break;
            }
            $position = getPositionLocation($id);

            $extra = UserExtra::where('user_id', $posid)->first();

            if ($position == 1) {
                $extra->free_left += 1;
            } else {
                $extra->free_right += 1;
            }
            $extra->save();

            $id = $posid;
        } else {
            break;
        }
    }
}



function getUserMatrixPosition1($id, $position){   

    if($position == 'left'){

        $user_left_id = Matrix::where('user_id', $id)->first();

        if($user_left_id)
           return User::where('id', $user_left_id->left)->first();
        return null;
    }

    $user_right_id = Matrix::where('user_id', $id)->first();

    if($user_right_id)
        return User::where('id', $user_right_id->right)->first();
    return null;
}


function showMatrixTree($id){

    $res      = array_fill_keys(array('b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o'), null);
    $res['a'] = User::find($id);

    $res['b'] = getUserMatrixPosition1($id, 'left');
 
    if ($res['b']) {
        $res['d'] = getUserMatrixPosition1($res['b']->id, 'left');
        $res['e'] = getUserMatrixPosition1($res['b']->id, 'right');
    }
    if ($res['d']) {
        $res['h'] = getUserMatrixPosition1($res['d']->id, 'left');
        $res['i'] = getUserMatrixPosition1($res['d']->id, 'right');
    }
    if ($res['e']) {
        $res['j'] = getUserMatrixPosition1($res['e']->id, 'left');
        $res['k'] = getUserMatrixPosition1($res['e']->id, 'right');
    }
    $res['c'] = getUserMatrixPosition1($id, 'right');
    if ($res['c']) {
        $res['f'] = getUserMatrixPosition1($res['c']->id, 'left');
        $res['g'] = getUserMatrixPosition1($res['c']->id, 'right');
    }
    if ($res['f']) {
        $res['l'] = getUserMatrixPosition1($res['f']->id, 'left');
        $res['m'] = getUserMatrixPosition1($res['f']->id, 'right');
    }
    if ($res['g']) {
        $res['n'] = getUserMatrixPosition1($res['g']->id, 'left');
        $res['o'] = getUserMatrixPosition1($res['g']->id, 'right');
    }
    return $res;
}

 
function showTreePage($id)
{
    $res      = array_fill_keys(array('b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o'), null);
    $res['a'] = User::find($id); 
    //position. left : 1 , and right: 2
  
    $res['b'] = getPositionUser($id, 1);

    if ($res['b']) {
        $res['d'] = getPositionUser($res['b']->id, 1);
        $res['e'] = getPositionUser($res['b']->id, 2);
    }
    if ($res['d']) {
        $res['h'] = getPositionUser($res['d']->id, 1);
        $res['i'] = getPositionUser($res['d']->id, 2);
    }
    if ($res['e']) {
        $res['j'] = getPositionUser($res['e']->id, 1);
        $res['k'] = getPositionUser($res['e']->id, 2);
    }
    $res['c'] = getPositionUser($id, 2);
    //dd($res['c']);
    if ($res['c']) {
        $res['f'] = getPositionUser($res['c']->id, 1);
        $res['g'] = getPositionUser($res['c']->id, 2);
    }
    if ($res['f']) {
        $res['l'] = getPositionUser($res['f']->id, 1);
        $res['m'] = getPositionUser($res['f']->id, 2);
    }
    if ($res['g']) {
        $res['n'] = getPositionUser($res['g']->id, 1);
        $res['o'] = getPositionUser($res['g']->id, 2);
    }
    return $res;
}

function getPositionUser($id, $position)
{
    return User::where('pos_id', $id)->where('position', $position)->first();
}

function showSingleUserinTree($user)
{ 
    $res = ''; 
    if ($user) {
        if ($user->plan_id == 0) {
            $userType = "free-user";
            $stShow   = "Free";
            $planName = '';
        } else {
            $userType = "paid-user";
            $stShow   = "Project:";
            $planName = $user->plan->name;
            //dd($planName);
        }
        $img   = getImage('assets/images/user/profile/' . $user->image, '120x120', true); 
        $refby = getUserById($user->ref_by)->username ?? '';
       //dd($refby);
        if (auth()->guard('admin')->user()) {
            $hisTree = route('admin.users.other.tree', $user->username);
        } else {
            $hisTree = route('user.other.tree', $user->username);
        }

        $extraData  = " data-name=\"$user->fullname\"";
        $extraData .= " data-id=\"$user->id\"";
        $extraData .= " data-left=\"" . @$user->userMatrix->left . "\"";
        $extraData .= " data-right=\"" . @$user->userMatrix->right . "\"";
        $extraData .= " data-treeurl=\"$hisTree\"";
        $extraData .= " data-status=\"$stShow\"";
        $extraData .= " data-plan=\"$planName\"";
        $extraData .= " data-image=\"$img\"";
        $extraData .= " data-refby=\"$refby\""; 

        $extraData .= " data-lpv=\"" . @$user->userMatrix->pv_left . "\"";
        $extraData .= " data-rpv=\"" . @$user->userMatrix->pv_right . "\"";
        $extraData .= " data-lpvp=\"" . @$user->userMatrix->pv_left_pairing . "\"";
        $extraData .= " data-rpvp=\"" . @$user->userMatrix->pv_right_pairing . "\"";

        $res       .= "<div class=\"user showDetails\" type=\"button\" $extraData>";
        $res       .= "<img src=\"$img\" alt=\"*\"  class=\"$userType\">";
        $res       .= "<span class=\"user-name\">$user->username <br><span class=\"planmobile\">$planName</span></span>";
       
    } else {
        $img = getImage('assets/images/user/profile/', '120x120', true);

        $res .= "<div class=\"user\" type=\"button\">";
        $res .= "<img src=\"$img\" alt=\"*\"  class=\"no-user\">";
        $res .= "<p class=\"user-name\">No user</p>";
    }

    $res .= " </div>";
    $res .= " <span class=\"line\"></span>";

    return $res;
}

/*
function showSingleUserinTree($user)
{ 
    $res = '';
    if ($user) {
        if ($user->plan_id == 0) {
            $userType = "free-user";
            $stShow   = "Free";
            $planName = '';
        } else {
            $userType = "paid-user";
            $stShow   = "Project:";
            $planName = $user->plan->name;
            //dd($planName);
        }
        $img   = getImage('assets/images/user/profile/' . $user->image, '120x120', true); 
        $refby = getUserById($user->ref_by)->username ?? '';
       //dd($refby);
        if (auth()->guard('admin')->user()) {
            $hisTree = route('admin.users.other.tree', $user->username);
        } else {
            $hisTree = route('user.other.tree', $user->username);
        }

        $extraData  = " data-name=\"$user->fullname\"";
        $extraData .= " data-treeurl=\"$hisTree\"";
        $extraData .= " data-status=\"$stShow\"";
        $extraData .= " data-plan=\"$planName\"";
        $extraData .= " data-image=\"$img\"";
        $extraData .= " data-refby=\"$refby\""; 

        $extraData .= " data-lpv=\"" . @$user->userMatrix->pv_left . "\"";
        $extraData .= " data-rpv=\"" . @$user->userMatrix->pv_right . "\"";
        $extraData .= " data-lpvp=\"" . @$user->userMatrix->pv_left_pairing . "\"";
        $extraData .= " data-rpvp=\"" . @$user->userMatrix->pv_right_pairing . "\"";

        $res       .= "<div class=\"user showDetails\" type=\"button\" $extraData>";
        $res       .= "<img src=\"$img\" alt=\"*\"  class=\"$userType\">";
        $res       .= "<span class=\"user-name\">$user->username <br><span class=\"planmobile\">$planName</span></span>";
       
    } else {
        $img = getImage('assets/images/user/profile/', '120x120', true);

        $res .= "<div class=\"user\" type=\"button\">";
        $res .= "<img src=\"$img\" alt=\"*\"  class=\"no-user\">";
        $res .= "<p class=\"user-name\">No user</p>";
    }

    $res .= " </div>";
    $res .= " <span class=\"line\"></span>";

    return $res;
}
*/

function showSingleUserinTree1($user)
{
    $res = '';
    if ($user) {
        if ($user->plan_id == 0) {
            $userType = "free-user";
            $stShow   = "Free";
            $planName = '';
        } else {
            $userType = "paid-user";
            $stShow   = "Paid";
            $planName = $user->plan->name;
        }
        $img   = getImage('assets/images/user/profile/' . $user->image, '120x120', true);
        $refby = getUserById($user->ref_id)->fullname ?? '';
        if (auth()->guard('admin')->user()) {
            $hisTree = route('admin.users.other.tree', $user->username);
        } else {
            $hisTree = route('user.other.tree', $user->username);
        }

        $extraData  = " data-name=\"$user->fullname\"";
        $extraData .= " data-treeurl=\"$hisTree\"";
        $extraData .= " data-status=\"$stShow\"";
        $extraData .= " data-plan=\"$planName\"";
        $extraData .= " data-image=\"$img\"";
        $extraData .= " data-refby=\"$refby\"";
        $extraData .= " data-lpaid=\"" . @$user->userExtra->paid_left . "\"";
        $extraData .= " data-rpaid=\"" . @$user->userExtra->paid_right . "\"";
        $extraData .= " data-lfree=\"" . @$user->userExtra->free_left . "\"";
        $extraData .= " data-rfree=\"" . @$user->userExtra->free_right . "\"";
        $extraData .= " data-lbv=\"" . getAmount(@$user->userExtra->bv_left) . "\"";
        $extraData .= " data-rbv=\"" . getAmount(@$user->userExtra->bv_right) . "\"";
        $res       .= "<div class=\"user showDetails\" type=\"button\" $extraData>";
        $res       .= "<img src=\"$img\" alt=\"*\"  class=\"$userType\">";
        $res       .= "<p class=\"user-name\">$user->username</p>";
    } else {
        $img = getImage('assets/images/user/profile/', '120x120', true);

        $res .= "<div class=\"user\" type=\"button\">";
        $res .= "<img src=\"$img\" alt=\"*\"  class=\"no-user\">";
        $res .= "<p class=\"user-name\">No user</p>";
    }

    $res .= " </div>";
    $res .= " <span class=\"line\"></span>";

    return $res;
}

function getUserById($id)
{
    return User::find($id);
}



function updatePaidCount($id)
{
    while ($id != "" || $id != "0") {
        if (isUserExists($id)) {
            $posid = getPositionId($id);
            if ($posid == "0") {
                break;
            }
            $position = getPositionLocation($id);
            $extra    = UserExtra::where('user_id', $posid)->first();
 
            if ($position == 1) {
                //$extra->free_left -= 1;
                $extra->paid_left += 1;
            } else {
                //$extra->free_right -= 1;
                $extra->paid_right += 1;
            }
            $extra->save();
            $id = $posid;
        } else {
            break;
        }
    }
}


function treeComission($id, $amount, $details){

    while ($id != "" || $id != "0") {
        if (isUserExists($id)) {
            $posid = getPositionId($id);
            if ($posid == "0") {
                break;
            }

            $posUser = User::find($posid);
            if ($posUser->plan_id != 0) {

                $posUser->balance          += $amount;
                $posUser->total_binary_com += $amount;
                $posUser->save();

                $transaction               = new Transaction();
                $transaction->amount       = $posUser->id;
                $transaction->user_id      = $amount;
                $transaction->charge       = 0;
                $transaction->trx_type     = '+';
                $transaction->details      = $details;
                $transaction->remark       = 'binary_commission';
                $transaction->trx          = getTrx();
                $transaction->post_balance = $posUser->balance;
                $transaction->save();
            }
            $id = $posid;
        } else {
            break;
        }
    }
}
function cashBackTransaction(User $user, $trxx, $amount)
{
        //dd($amount);
        $trx               = new Transaction();
        $trx->user_id      = $user->id;
        $trx->amount       = $amount;
        $trx->trx_type     = '+';
        $trx->details      = 'Cash back money gotten after registraion to be use to purchase product';
        $trx->remark       = 'Registration_Cash_back';
        $trx->trx          = $trxx;
        $trx->post_balance = $amount;
        $trx->save();
}
/* this function check if the user has used all the money gotten in product_wallet (prduct cash back) through signup or project upgrade. this is the ensure the user purchase at the product->price and not product->cost_price.
*/
function setProductCashBackToOne(User $user){
    
    if ($user->pcheck == 0) {
                // code...
        $ord = Order::where('user_id', $user->id)->where('status', 1)->sum('total_amount');
        if($ord){
            if ($ord >= $user->plan->cash_back) {
                        //dd($ord);
                $user->pcheck = 1;
                $user->save();
            }
        }
    }

}

/* this is to set the upgrade table on  price_check every time a user made a purchase
    this is only done when a user received product_wallet on sign_up or project upgrade

*/
function setUpgrade(User $user, $cash){
    
    $pupgrade = Pupgrade::where('user_id', $user->id)->where('complete', 0)->latest()->first();

    if ($pupgrade) {
        // code...

        $pupgrade->price_check += $cash;
        $pupgrade->save();

        if ($pupgrade->price_check >= $pupgrade->amount) {
            $pupgrade->complete = 1;
            $pupgrade->save();
        }
    }

}

/* This function help check to ensure the user has exhaust 
    is product cash back give during sign-up or during project upgrade 
*/
function productCashBackCheck(User $user)
{   
    

    $pupgrade = Pupgrade::where('user_id', $user->id)->where('complete', 0)->latest()->first();
    
    //dd($pupgrade);
    if ($pupgrade) {
        if ($pupgrade->price_check >= $pupgrade->amount) {
            $pupgrade->complete = 1;
            $pupgrade->save();
        }
        if ($pupgrade->complete == 1 && $user->pcheck == 1){

            return true;
        }
        return false;
    }

    if ($user->pcheck == 1)
       return true;
    

   return false;
}

function cashBackOnUpgrade($user_id, $new_cash_back, $plan_id )
{
     // run the upgrade check here 
    $pupgrade = Pupgrade::where('user_id', $user_id)->where('complete', 0)->latest()->first();

        if ($pupgrade) {

            $pupgrade->amount += $new_cash_back;
                //$pupgrade->user_id = $user->id;
                // setting this to zero so the check before the product can be set to update appropriately
            
            $pupgrade->complete = 0;
            $pupgrade->plan_id = $plan_id;
            $pupgrade->save();
        }else{
            $pupgrade = new Pupgrade();
            $pupgrade->user_id = $user_id;
           
            $pupgrade->amount = $new_cash_back;
            $pupgrade->price_check = 0;
            $pupgrade->plan_id = $plan_id;
            $pupgrade->complete = 0;
            $pupgrade->save();

        }

}




function planTransaction(User $user, Plan $plan, $trxx, $details, $trx_type, $remark)
{
    $visa =$user->visa;
    if(!$user->visa)
        $visa = 0;

    //dd($user->balance);
        $trx               = new Transaction();
        $trx->user_id      = $user->id;
        $trx->amount       = $plan->price;
        $trx->trx_type     = $trx_type;
        $trx->details      = $details;
        $trx->remark       = $remark;
        $trx->trx          = $trxx;
        $trx->post_balance = $visa;
        $trx->save();

        notify($user, 'PROJECT_PURCHASED', [
            'plan'         => $plan->name,
            'amount'       => showAmount($plan->price, currencyFormat: false),
            'trx'          => $trxx,
            'post_balance' => showAmount($user->balance, currencyFormat: false),
        ]);
}

function planUpgrade(User $user, Plan $plan, $trxx, $amount)
{
    //dd($user->balance);
        $trx               = new Transaction();
        $trx->user_id      = $user->id;
        $trx->amount       = $amount;
        $trx->trx_type     = '+';
        $trx->details      = 'Upgrade to ' . $plan->name.' projects';
        $trx->remark       = 'project_upgrade';
        $trx->trx          = $trxx;
        $trx->post_balance = $user->visa;
        $trx->save();

        notify($user, 'PROJECT_PURCHASED', [
            'plan'         => $plan->name,
            'amount'       => showAmount($plan->price, currencyFormat: false),
            'trx'          => $trxx,
            'post_balance' => showAmount($user->visa, currencyFormat: false),
        ]);
}

function productPurchase(User $user, $trxx, $amount)
{
    //dd($user->balance);
        $trx               = new Transaction();
        $trx->user_id      = $user->id;
        $trx->amount       = $amount;
        $trx->trx_type     = '+';
        $trx->details      = 'Shopping transaction';
        $trx->remark       = 'shopping';
        $trx->trx          = $trxx;
        $trx->post_balance = $user->product_wallet;
        $trx->save();

        notify($user, 'PROJECT_PURCHASED', [
            'shopping'         => 'Products purchase',
            'amount'       => showAmount($amount, currencyFormat: false),
            'trx'          => $trxx,
            'post_balance' => showAmount($user->product_wallet, currencyFormat: false),
        ]);
}

 
function stockistTransaction(Stockist $stock, User $user, $trxx, $amount)
{
    //dd($user->balance);
        $trx               = new Stransaction();
        $trx->user_id      = $user->id;
        $trx->amount       = $amount;
        $trx->trx_type     = '+';
        $trx->details      = 'Stockist Redemption';
        $trx->remark       = 'stockist_redemption';
        $trx->trx          = $trxx;
        $trx->post_balance = $stock->wallet;
        $trx->save();

        notify($user, 'PROJECT_PURCHASED', [
            'shopping'         => 'Products purchase',
            'amount'       => showAmount($amount, currencyFormat: false),
            'trx'          => $trxx,
            'post_balance' => showAmount($stock->wallet, currencyFormat: false),
        ]);
}


// check user current parent on the matrix table and return the id
function parentInMatrix($user_id){
    $tt = Matrix::where('user_id', $user_id)->first();

        if($tt){
            $user = User::find($tt->parent_id);
            if ($user) {
                return $user;
            }
           return false;
        }
      return false;
}




function stockistRebateTransaction($amount, $trxx)
{       $user              = auth()->user();

        $trx               = new Transaction();
        $trx->user_id      = $user->id;
        $trx->amount       = $amount;
        $trx->trx_type     = '+';
        $trx->details      = 'Stockist Rebate bonus';
        $trx->remark       = 'Stockist_rebate';
        $trx->trx          = $trxx;
        $trx->post_balance = $user->stockist_rebate;
        $trx->save();
}


// ── Royalty bonus ─────────────────────────────────────────────────────────────

/**
 * Write a Transaction row for a royalty credit so it appears alongside
 * all other bonus types in the user's transaction history.
 * The actual wallet credit ($user->royalty_wallet) is handled by RoyaltyService
 * before this function is called.
 */
function royaltyBonusTransaction(User $user, float $amount, string $trx, int $redemptionId): void
{
    $transaction               = new Transaction();
    $transaction->user_id      = $user->id;
    $transaction->amount       = $amount;
    $transaction->charge       = 0;
    $transaction->trx_type     = '+';
    $transaction->details      = "Royalty bonus — redemption #{$redemptionId}";
    $transaction->remark       = 'royalty_bonus';
    $transaction->trx          = $trx;
    $transaction->post_balance = $user->royalty_wallet;
    $transaction->save();
}

// ── Indirect referral commission ──────────────────────────────────────────────

function inderect_ref_com_trans(User $user, $amount, $details, $trx){
    // inderect referaal commision transaction

    $transaction               = new Transaction();
    $transaction->user_id      = $user->id;
    $transaction->amount       = $amount;
    $transaction->charge       = 0;
    $transaction->trx_type     = '+';
    $transaction->details      = $details;
    $transaction->remark       = 'indirect_referral_commission';
    $transaction->trx          = $trx;
    $transaction->post_balance = $user->direct;
    $transaction->save();
}


function pairingBonus(User $user, $amount, $details, $trx){
    //Bonus gotten when the pairing matched

    $transaction               = new Transaction();
    $transaction->user_id      = $user->id;
    $transaction->amount       = $amount;
    $transaction->charge       = 0;
    $transaction->trx_type     = '+';
    $transaction->details      = $details;
    $transaction->remark       = 'pairing_commission';
    $transaction->trx          = $trx;
    $transaction->post_balance = $user->pairing_bonus;
    $transaction->save();
}

 
function unilevelBonusTransaction($user_id, $user_unilevel_bonus, $amount, $details, $trx){
    //Bonus gotten when the user re-purchase a product

    $transaction               = new Transaction();
    $transaction->user_id      = $user_id;
    $transaction->amount       = $amount;
    $transaction->charge       = 0;
    $transaction->trx_type     = '+';
    $transaction->details      = $details;
    $transaction->remark       = 'unilevel_bonus';
    $transaction->trx          = $trx;
    $transaction->post_balance = $user_unilevel_bonus;
    $transaction->save();
}

function referralComission(User $user, $details)
{
    $refer = User::find($user->ref_by);
    if ($refer) {
        $plan = Plan::find($refer->plan_id);
        if ($plan) {
            $amount                = $plan->ref_com;
            $refer->balance       += $amount;
            //$refer->total_ref_com += $amount;
            $refer->save();

            $transaction               = new Transaction();
            $transaction->user_id      = $refer->id;
            $transaction->amount       = $amount;
            $transaction->charge       = 0;
            $transaction->trx_type     = '+';
            $transaction->details      = $details;
            $transaction->remark       = 'referral_commission';
            $transaction->trx          = getTrx();
            $transaction->post_balance = $refer->balance;
            $transaction->save();

            notify($refer, 'REFERRAL_COMMISSION', [
                'trx'          => $transaction->trx,
                'amount'       => showAmount($amount, currencyFormat: false),
                'username'     => $user->username,
                'post_balance' => showAmount($refer->balance, currencyFormat: false),
            ]);
        }
    }
}


function showMatrixTree1($id)
{
    $res      = array_fill_keys(array('b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o'), null);
    $res['a'] = User::find($id);

    $res['b'] = getUserMatrixPosition1($id, 'left');
 
    if ($res['b']) {
        $res['d'] = getUserMatrixPosition1($res['b']->id, 'left');
        $res['e'] = getUserMatrixPosition1($res['b']->id, 'right');
    }
    if ($res['d']) {
        $res['h'] = getUserMatrixPosition1($res['d']->id, 'left');
        $res['i'] = getUserMatrixPosition1($res['d']->id, 'right');
    }
    if ($res['e']) {
        $res['j'] = getUserMatrixPosition1($res['e']->id, 'left');
        $res['k'] = getUserMatrixPosition1($res['e']->id, 'right');
    }
    $res['c'] = getUserMatrixPosition1($id, 'right');
    if ($res['c']) {
        $res['f'] = getUserMatrixPosition1($res['c']->id, 'left');
        $res['g'] = getUserMatrixPosition1($res['c']->id, 'right');
    }
    if ($res['f']) {
        $res['l'] = getUserMatrixPosition1($res['f']->id, 'left');
        $res['m'] = getUserMatrixPosition1($res['f']->id, 'right');
    }
    if ($res['g']) {
        $res['n'] = getUserMatrixPosition1($res['g']->id, 'left');
        $res['o'] = getUserMatrixPosition1($res['g']->id, 'right');
    }
    return $res;
}

function createBVLog($user_id, $lr, $amount, $details)
{
    $bvlog           = new BvLog();
    $bvlog->user_id  = $user_id;
    $bvlog->position = $lr;
    $bvlog->amount   = $amount;
    $bvlog->trx_type = '-';
    $bvlog->details  = $details;
    $bvlog->save();
}
